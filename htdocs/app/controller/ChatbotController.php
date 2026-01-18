<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/model/database.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$message = strtolower($data["message"] ?? "");

$db = new DatabaseManager("FAQ");
$result = $db->raw(
    "SELECT answer FROM FAQ WHERE LOWER(question) LIKE ? LIMIT 1",
    ["%$message%"]
);

if ($row = $result->fetch_assoc()) {
    echo json_encode(["answer" => $row["answer"]]);
    exit;
}

echo json_encode([
    "answer" => "Je ne suis pas sûr de comprendre 🤔  
Vous pouvez consulter la FAQ ou contacter directement le vendeur."
]);