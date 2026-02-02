<?php
$host = "dbhost.cs.man.ac.uk";
$db = 'a30604mh';
$user = 'a30604mh';
$pass = '73ozv7e/1jTrGDskIW3ERVitfMEcf3Wp2wXf9NW3yM0';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}
?>