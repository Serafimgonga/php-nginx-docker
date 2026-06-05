<?php

$host    = getenv('MYSQL_HOST')     ?: 'mysql';
$dbname  = getenv('MYSQL_DATABASE') ?: 'flowmanager';
$user    = getenv('MYSQL_USER')     ?: 'dev';
$pass    = getenv('MYSQL_PASSWORD') ?: '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    //echo "Ligação bem sucedida!\n";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>