<?php
require_once("config/db.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $tipo = $_POST['tipo'];


    $stmt = $pdo->prepare("INSERT INTO imoveis (nome, endereco, tipo) VALUES (:nome, :endereco, :tipo)");
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':endereco', $endereco);
    $stmt->bindParam(':tipo', $tipo);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erro ao cadastrar imóvel.";
    }
}
