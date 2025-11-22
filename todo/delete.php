<?php
include "../cors.php";
include "../config.php";

$data = json_decode(file_get_contents("php://input"));
$id = $data->id ?? null;

if (!$id) {
    echo json_encode(["error" => "ID is required"]);
    exit;
}

$query = $conn->prepare("DELETE FROM todos WHERE id = ?");
$query->execute([$id]);

echo json_encode(["message" => "Todo deleted"]);
