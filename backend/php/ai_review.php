<?php
require_once("env.php");
loadEnv("../.env");
//$code = "let x=6";
//getAIReview($code, "example.js");
function getAIReview($code, $filename) {
  $apiKey = getenv("OPENAI_API_KEY");

  if (!$apiKey) {
    return [["severity" => "error", "file" => $filename, "issue" => "Missing API key", "suggestion" => "Add your key in .env"]];
  }

  $prompt = "You are a helpful code reviewer. Review this code and return JSON only in the format:
  [{\"severity\":\"low|medium|high\",
  \"file\":\"$filename\",
  \"issue\":\"problem\",
  \"suggestion\":\"how to fix it\"}]
  Code:\n\n$code";

  $ch = curl_init("https://api.openai.com/v1/chat/completions");
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
  ]);
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "model" => "gpt-4o-mini",
    "messages" => [
      ["role" => "system", "content" => "You are a JSON-only code reviewer."],
      ["role" => "user", "content" => $prompt]
    ]
  ]));

  $response = curl_exec($ch);
  curl_close($ch);


  $data = json_decode($response, true);
$text = $data['choices'][0]['message']['content'] ?? '';

$start = strpos($text, '[');
$end = strrpos($text, ']');
if ($start !== false && $end !== false) {
  $text = substr($text, $start, $end - $start + 1);
}

$json = json_decode($text, true);

if (!$json) {
  return [[
    "severity" => "error",
    "file" => $filename,
    "issue" => "Invalid JSON from AI",
    "suggestion" => "Try again"
  ]];
}

return $json;
}
?>
