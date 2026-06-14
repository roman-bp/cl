<?php
header("Content-Type: application/json; charset=utf-8");
ini_set('display_errors', '0');

function out($arr, $code = 200) {
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

$CFG = require __DIR__ . "/config.php";

$host = $CFG["db"]["host"];
$user = $CFG["db"]["user"];
$pass = $CFG["db"]["pass"];
$db   = $CFG["db"]["name"];

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) out(["ok"=>false, "error"=>"DB connect failed"], 500);

$conn->set_charset($CFG["db"]["charset"] ?? "utf8mb4");

$sql = "
SELECT
  j.id,
  j.class,
  j.address,
  j.contact_name,
  j.phone,
  j.notes
FROM jobs j
ORDER BY j.id DESC
";

$res = $conn->query($sql);
if (!$res) out(["ok"=>false, "error"=>"Query failed"], 500);

$outArr = [];

while ($j = $res->fetch_assoc()) {
  $jid = intval($j["id"]);

  $docs = [];
  $dr = $conn->query("SELECT id, file_path FROM job_files WHERE job_id=".$jid." ORDER BY id DESC");
  if ($dr) {
    while ($d = $dr->fetch_assoc()) {
      $docs[] = ["id" => intval($d["id"]), "path" => $d["file_path"]];
    }
  }

  $j["documents"] = $docs;
  $outArr[] = $j;
}

echo json_encode($outArr, JSON_UNESCAPED_UNICODE);
