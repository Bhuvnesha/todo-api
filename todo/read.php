<?php
include "../cors.php";
include "../config.php";

$query = $conn->query("SELECT * FROM todos ORDER BY id DESC");
$result = $query->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($result);
