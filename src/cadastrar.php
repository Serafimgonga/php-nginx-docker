<?php
require_once("config/db.php");
?>

<head>
    <title>Cadastro de Imóvel</title>

    <style>
        form {
            max-width: 400px;
            margin: auto;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 10px 20px;
        }
    </style>
</head>


<a href="index.php">Voltar para a lista de imóveis</a>
<form method="POST" action="processar_cadastro.php">
    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required>

    <label for="endereco">Endereço:</label>
    <input type="text" id="endereco" name="endereco" required>

    <label for="tipo">Tipo:</label>
    <select id="tipo" name="tipo" required>
        <option value="">Selecione o tipo</option>
        <option value="Apartamento">Apartamento</option>
        <option value="Casa">Casa</option>
        <option value="Sala">Sala</option>
    </select>

    <input type="submit" value="Cadastrar"  >
<h1>Cadastro de Imóvel</h1>