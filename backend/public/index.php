<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../src/config/Database.php";

$db = new Database();
$conn = $db->connect();

echo json_encode([
    "status" => "ok",
    "message" => "Conectado ao MySQL com sucesso"
]);
