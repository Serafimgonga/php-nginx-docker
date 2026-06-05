<?php

require_once("config/db.php");



$stmt = $pdo->prepare("SELECT * FROM imoveis");
$stmt->execute();

?>

<head>
    <title>Lista de Imóveis</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>


<a href="cadastrar.php">Add Imóvel</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Endereço</th>
        <th>Tipo</th>
    </tr>
    <?php

    while ($row = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "<a href='editar.php?id=" . $row['id'] . 
        "'>Editar</a> <a href='excluir.php?id=" . $row['id'] . "'>Excluir</a></td>";
        echo "<td>" . $row['nome'] . "</td>";
        echo "<td>" . $row['endereco'] . "</td>";
        echo "<td>" . $row['tipo'] . "</td>";
        echo "</tr>";
    }
    ?>
</table>