
<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] !== "mbelo") {
    http_response_code(401);

    echo json_encode([
        "erro" => "Usuário não autenticado"
    ]);

    exit;
}

$banco_em_memoria = [
    1 => [
        "descricao" => "Marreta Para Quebrar Concreto",
        "preco" => 123.45
    ],
    // Imagine centenas de produtos aqui!
];

$codigo = filter_input(
    INPUT_GET,
    "codigo",
    FILTER_VALIDATE_INT
);

if ($codigo === false || $codigo === null || $codigo < 1) {
    http_response_code(404);
    echo json_encode(["erro" => "Produto não existe"]);
    exit;
}

if (!isset($banco_em_memoria[$codigo])) {
    http_response_code(404);
    echo json_encode(["erro" => "Produto não existe"]);
    exit;
}

echo json_encode($banco_em_memoria[$codigo]);
