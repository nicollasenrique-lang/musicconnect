<?php
// Database connection - update credentials as needed (local XAMPP defaults)
$host = '127.0.0.1';
$db   = 'music_connect';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    // In local dev show error
    echo 'Erro ao conectar ao banco: ' . $e->getMessage();
    exit;
}
