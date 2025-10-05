<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

$data = json_decode(file_get_contents("php://input"), true);

$temp  = $data['temp'] ?? null;
$humid = $data['humid'] ?? null;
$light = $data['light'] ?? null;

if ($temp === null || $humid === null || $light === null) {
    echo json_encode(["ok"=>false, "error"=>"Missing data"]);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO read_sensors (temp, humid, light) VALUES (?, ?, ?)");
$stmt->execute([$temp, $humid, $light]);

echo json_encode(["ok"=>true, "id"=>$pdo->lastInsertId()]);
