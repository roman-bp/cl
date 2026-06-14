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

$file_id = intval($_POST["file_id"] ?? 0);
if ($file_id <= 0) out(["ok"=>false,"error"=>"bad file_id"],400);

// беремо шлях
$st = $conn->prepare("SELECT file_path FROM job_files WHERE id=?");
if (!$st) out(["ok"=>false,"error"=>"prepare failed"],500);
$st->bind_param("i", $file_id);
$st->execute();
$res = $st->get_result();
$row = $res ? $res->fetch_assoc() : null;
$st->close();

if (!$row) out(["ok"=>false,"error"=>"not found"],404);

$path = $row["file_path"];
$abs = dirname(__DIR__) . "/" . $path;

// видаляємо файл з диску (якщо є)
if ($path && file_exists($abs)) @unlink($abs);

// видаляємо запис
$st2 = $conn->prepare("DELETE FROM job_files WHERE id=?");
if (!$st2) out(["ok"=>false,"error"=>"prepare failed"],500);
$st2->bind_param("i", $file_id);
if (!$st2->execute()) out(["ok"=>false,"error"=>"delete failed"],500);
$st2->close();

out(["ok"=>true]);
