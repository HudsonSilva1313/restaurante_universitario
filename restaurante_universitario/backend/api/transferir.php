<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$data = json_decode(file_get_contents('php://input'), true);

// Verificar se $data foi corretamente decodificada
if (!$data || !is_array($data)) {
    echo json_encode(["error" => "Dados inválidos ou JSON malformado"]);
    exit;
}

$valor = isset($data['valor']) && is_numeric($data['valor']) ? floatval($data['valor']) : 0;
$destino = isset($data['destino']) ? $data['destino'] : '';

if ($valor <= 0) {
    echo json_encode(["error" => "Valor inválido"]);
    exit;
}

if (empty($destino)) {
    echo json_encode(["error" => "Destino inválido"]);
    exit;
}

echo json_encode([
    "success" => "Transferência de R$ " . number_format($valor, 2, ',', '.') . " para $destino realizada com sucesso!",
    "valor_transferido" => $valor
]);
?>