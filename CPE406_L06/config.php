<?php
$DB_HOST = "127.0.0.1";
$DB_NAME = "CPE406_L06";    
$DB_USER = "cpe406";         
$DB_PASS = "cpe406";              

date_default_timezone_set("Asia/Bangkok");

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
                   $DB_USER, $DB_PASS,
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
