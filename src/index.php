<?php

$nome = "Mundo";
$numero = 10;
$sexo = 'MSA';


$array = ["serafim", "miguel", "maria", "joão"];

echo "Olá, $array[1]!<br>";

echo "Olá, $sexo!<br>";

for ($i = 0; $i < 5; $i++) {
    echo " $i - $nome!<br>";
}

echo "--------------------------------<br>";

foreach($array as $item) {
    echo " $item!<br>";
}  

/* Array associativos */
echo "--------------------------------<br>";

$associativo = ["nome" => "Serafim", "idade" => 25, "cidade" => "São Paulo"];   
echo "Nome: " . $associativo["nome"] . "<br>";
echo "Idade: " . $associativo["idade"] . "<br>";
echo "Cidade: " . $associativo["cidade"] . "<br>"; 


$meus = ["nome" => "Serafim", "Sobre Nome" => "Gonga"];
echo "Nome: " . $meus["nome"] . "<br>";
echo "--------------------------------<br>";

foreach($meus as $item)
{
	echo "$item<br>";
}

function somar($a, $b)
{
	return $a + $b;
}


echo somar(23 , 1);

echo "--------------------------------<br>";

echo $_GET["id"];

