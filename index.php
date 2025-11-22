<?php

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$path = explode("/", trim($_SERVER['REQUEST_URI'], "/"));

$resource = $path[1] ?? null; // e.g. /api/todo/read
$action   = $path[2] ?? null;

if ($resource === "todo") {
    switch ($action) {
        case "create":  include "todo/create.php";  break;
        case "read":    include "todo/read.php";    break;
        case "show":    include "todo/show.php";    break;
        case "update":  include "todo/update.php";  break;
        case "delete":  include "todo/delete.php";  break;

        default:
            echo json_encode(["message" => "Invalid endpoint"]);
    }
} else {
    echo json_encode(["message" => "API running"]);
}
