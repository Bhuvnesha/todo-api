<?php
include "../cors.php";
include "../config.php";

$id = $_GET['id'] ?? 0;

$query = $conn->prepare("SELECT * FROM todos WHERE id = ?");
$query->execute([$id]);

echo json_encode($query->fetch(PDO::FETCH_ASSOC));
