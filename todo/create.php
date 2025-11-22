<?php
include "../cors.php";
include "../config.php";

$data = json_decode(file_get_contents("php://input"));

if (!$data->title) {
    echo json_encode(["error" => "Title is required"]);
    exit;
}

$query = $conn->prepare("INSERT INTO todos(title, description) VALUES(?, ?)");
$query->execute([$data->title, $data->description ?? null]);

echo json_encode(["message" => "Todo created successfully"]);
