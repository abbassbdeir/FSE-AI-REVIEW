<?php
header("Content-Type: application/json");
require_once("ai_review.php");


$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!isset($data["code"])) {
  echo json_encode(["error" => "Missing 'code' field."]);
  exit;
}

$code = $data["code"];
$filename = isset($data["file"]) ? $data["file"] : "inputedcode.txt";

$response = getAIReview($code, $filename);

echo json_encode($response);
?>
