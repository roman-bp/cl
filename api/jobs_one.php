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

if ($conn->connect_error) out(["ok"=>false,"error"=>"DB connect failed"], 500);
$conn->set_charset($CFG["db"]["charset"] ?? "utf8mb4");

$id = intval($_GET["id"] ?? 0);
if ($id <= 0) out(["ok"=>false,"error"=>"bad id"], 400);

// обʼєкт
$st = $conn->prepare("SELECT id, class, address, contact_name, phone, notes FROM jobs WHERE id=?");
if (!$st) out(["ok"=>false,"error"=>"prepare failed"], 500);
$st->bind_param("i", $id);
$st->execute();
$res = $st->get_result();
$job = $res ? $res->fetch_assoc() : null;
$st->close();

if (!$job) out(["ok"=>false,"error"=>"not found"], 404);

// файли
$docs = [];
$dr = $conn->query("SELECT id, file_path FROM job_files WHERE job_id=".$id." ORDER BY id DESC");
if ($dr) {
  while ($d = $dr->fetch_assoc()) {
    $docs[] = ["id" => intval($d["id"]), "path" => $d["file_path"]];
  }
}
$job["documents"] = $docs;

out(["ok"=>true, "job"=>$job]);
