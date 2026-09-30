<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");


$limite = isset($_GET["limite"]) ? (int)$_GET["limite"] : 60;
$quantidade = isset($_GET["quantidade"]) ? (int)$_GET["quantidade"] : 6;

if ($limite < $quantidade) {
    $limite = $quantidade;
}

$numeros = array();

for ($i = 0; $i < $quantidade; $i++) {
    $numeros[] = rand(1, $limite);
}

echo json_encode(array("numeros" => $numeros));
exit;
?>