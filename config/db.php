<?php

$host = "127.0.0.1";
$port = "3306";
$dbname = "veillehub";
$username = "root";
$password = "root";
try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
         [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // erreur SQL = exception 
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
    );
    // echo "Database connected successfully!";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());

}