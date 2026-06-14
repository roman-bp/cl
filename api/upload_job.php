<?php
header("Content-Type: application/json; charset=utf-8");
ini_set('display_errors', '0');

function out($arr, $code = 200) {
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

$CFG = require __DIR__ . "/config.php";

$conn = new mysqli(
  $CFG["db"]["host"],
  $CFG["db"]["user"],
  $CFG["db"]["pass"],
  $CFG["db"]["name"]
);

if ($conn->connect_error) out(["ok"=>false,"error"=>"DB connect failed"],500);
$conn->set_charset($CFG["db"]["charset"]);

$job_id = intval($_POST["job_id"] ?? 0);
if ($job_id <= 0) out(["ok"=>false,"error"=>"bad job_id"],400);

if (!isset($_FILES["file"]) || !is_uploaded_file($_FILES["file"]["tmp_name"])) {
  out(["ok"=>false,"error"=>"no file"],400);
}

$storageDir = dirname(__DIR__) . "/storage";
if (!is_dir($storageDir)) mkdir($storageDir, 0755, true);

$origName = $_FILES["file"]["name"];
$ext = pathinfo($origName, PATHINFO_EXTENSION);
$safeName = uniqid() . ($ext ? ".".$ext : "");

$destPath = $storageDir . "/" . $safeName;

if (!move_uploaded_file($_FILES["file"]["tmp_name"], $destPath)) {
  out(["ok"=>false,"error"=>"upload failed"],500);
}

$publicPath = "/storage/" . $safeName;

$stmt = $conn->prepare("INSERT INTO job_files (job_id, file_path) VALUES (?, ?)");
$stmt->bind_param("is", $job_id, $publicPath);
$stmt->execute();

out(["ok"=>true, "path"=>$publicPath]);
