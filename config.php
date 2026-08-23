<?php
$host = 'your_host';
$db   = 'your_database';
$user = 'your_username'; 
$pass = 'your_password';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
}
?>