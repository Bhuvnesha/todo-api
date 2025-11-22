<?php
include "../cors.php";
include "../config.php";

$data = json_decode(file_get_contents("php://input"));

if (!$data->id) {
    echo json_encode(["error" => "ID is required"]);
    exit;
}

$query = $conn->prepare("UPDATE todos SET title=?, description=?, is_completed=? WHERE id=?");
$query->execute([
    $data->title,
    $data->description,
    $data->is_completed,
    $data->id
]);

echo json_encode(["message" => "Todo updated"]);
