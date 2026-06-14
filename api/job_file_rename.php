<?php
header("Content-Type: application/json; charset=utf-8");
ini_set('display_errors', '0');

function out($arr, $code = 200) {
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

$host="127.0.0.1"; $user="rudycc"; $pass="GHJnjrjk24"; $db="rudycc_1";
$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) out(["ok"=>false,"error"=>"DB connect failed"],500);
$conn->set_charset("utf8mb4");

$file_id  = intval($_POST["file_id"] ?? 0);
$new_name = trim($_POST["new_name"] ?? "");

if ($file_id <= 0) out(["ok"=>false,"error"=>"bad file_id"],400);
if ($new_name === "") out(["ok"=>false,"error"=>"new_name required"],400);

// чистимо назву (без шляхів і дивних символів)
$new_name = preg_replace('/[^\p{L}\p{N}\-_ ]/u', '_', $new_name);
$new_name = trim($new_name);
if ($new_name === "") out(["ok"=>false,"error"=>"bad new_name"],400);

// беремо старий шлях
$st = $conn->prepare("SELECT file_path FROM job_files WHERE id=?");
if (!$st) out(["ok"=>false,"error"=>"prepare failed"],500);
$st->bind_param("i", $file_id);
$st->execute();
$res = $st->get_result();
$row = $res ? $res->fetch_assoc() : null;
$st->close();

if (!$row) out(["ok"=>false,"error"=>"not found"],404);

$oldPath = $row["file_path"];                 // storage/xxx.ext
$oldAbs  = dirname(__DIR__) . "/" . $oldPath;

$ext = pathinfo($oldPath, PATHINFO_EXTENSION);
$ext = $ext ? ".".$ext : "";

// новий файл в тій же storage
$baseDir = "storage/";
$newFile = $new_name . $ext;
$newFile = preg_replace('/\s+/u', '_', $newFile);

$newPath = $baseDir . $newFile;
$newAbs  = dirname(__DIR__) . "/" . $newPath;

// якщо вже існує — додамо суфікс
if (file_exists($newAbs)) {
  $newPath = $baseDir . $new_name . "_" . time() . $ext;
  $newAbs  = dirname(__DIR__) . "/" . $newPath;
}

if (!file_exists($oldAbs)) out(["ok"=>false,"error"=>"file missing on disk"],500);
if (!@rename($oldAbs, $newAbs)) out(["ok"=>false,"error"=>"rename failed"],500);

// оновлюємо шлях у БД
$st2 = $conn->prepare("UPDATE job_files SET file_path=? WHERE id=?");
if (!$st2) out(["ok"=>false,"error"=>"prepare failed"],500);
$st2->bind_param("si", $newPath, $file_id);
if (!$st2->execute()) out(["ok"=>false,"error"=>"update failed"],500);
$st2->close();

out(["ok"=>true, "path"=>$newPath]);
