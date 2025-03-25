<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Simulação de banco de dados em memória (substitua por um banco real)
$saldo = 0.00;

// Verificar se a requisição é POST e se os dados são válidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if ($data && isset($data['valor']) && is_numeric($data['valor'])) {
        $saldo += floatval($data['valor']);
    } else {
        echo json_encode(["error" => "Valor inválido"]);
        exit;
    }
}

echo json_encode(["saldo_atualizado" => number_format($saldo, 2, ',', '.')]);
?>
