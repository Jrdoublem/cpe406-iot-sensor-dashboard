<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

$stmt = $pdo->query("SELECT id, created_at, temp, humid, light 
                     FROM read_sensors 
                     ORDER BY id DESC 
                     LIMIT 50");

$data = $stmt->fetchAll();
$data = array_reverse($data); // เรียงจากเก่าไปใหม่

echo json_encode(["ok"=>true, "data"=>$data]);
