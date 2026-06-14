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

$id = intval($_POST["id"] ?? 0);
if ($id <= 0) out(["ok"=>false,"error"=>"bad id"],400);

// 1) зібрати всі файли
$paths = [];
$dr = $conn->query("SELECT file_path FROM job_files WHERE job_id=".$id);
if ($dr) {
  while ($d = $dr->fetch_assoc()) {
    if (!empty($d["file_path"])) $paths[] = $d["file_path"];
  }
}

// 2) видалити обʼєкт (CASCADE прибере записи з job_files)
$st = $conn->prepare("DELETE FROM jobs WHERE id=?");
if (!$st) out(["ok"=>false,"error"=>"prepare failed"],500);
$st->bind_param("i",$id);
if (!$st->execute()) out(["ok"=>false,"error"=>"delete failed"],500);
$st->close();

// 3) видалити файли з диску
foreach ($paths as $p) {
  $abs = dirname(__DIR__) . "/" . $p;
  if (file_exists($abs)) @unlink($abs);
}

out(["ok"=>true]);
