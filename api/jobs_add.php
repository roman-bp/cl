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

$class        = trim($_POST["class"] ?? "");
$address      = trim($_POST["address"] ?? "");
$contact_name = trim($_POST["contact_name"] ?? "");
$phone        = trim($_POST["phone"] ?? "");
$notes        = trim($_POST["notes"] ?? "");

if ($class === "" || $address === "") {
  out(["ok"=>false,"error"=>"class/address required"], 400);
}

$st = $conn->prepare("INSERT INTO jobs (class, address, contact_name, phone, notes) VALUES (?, ?, ?, ?, ?)");
if (!$st) out(["ok"=>false,"error"=>"prepare failed"], 500);

$st->bind_param("sssss", $class, $address, $contact_name, $phone, $notes);

if (!$st->execute()) {
  $st->close();
  out(["ok"=>false,"error"=>"insert failed"], 500);
}

$job_id = $st->insert_id;
$st->close();

out(["ok"=>true, "job_id"=>$job_id]);
