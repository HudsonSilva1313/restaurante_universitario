<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Simulação de banco de dados (substitua por um banco real)
$saldo_file = 'saldo.txt';

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Validações básicas
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Formato JSON inválido");
    }
    if (!is_array($data)) {
        throw new Exception("Dados JSON inválidos");
    }

    // Validação de 'valor' usando isset() e FILTER_VALIDATE_FLOAT
    $valor = isset($data['valor']) && is_numeric($data['valor']) 
        ? floatval($data['valor']) 
        : false;

        $metodo = isset($data['metodo']) ? $data['metodo'] : '';


    if ($valor === false || $valor <= 0) {
        throw new Exception("Valor inválido");
    }

    // Lê o saldo atual
    $saldo_atual = file_exists($saldo_file) ? (float)file_get_contents($saldo_file) : 0;

    // Atualiza o saldo
    $novo_saldo = $saldo_atual + $valor;
    file_put_contents($saldo_file, $novo_saldo);

    // Resposta
    echo json_encode([
        "success" => ($metodo === 'pix')
            ? "PIX de R$ " . number_format($valor, 2, ',', '.') . " recebido!"
            : "Pagamento com cartão de R$ " . number_format($valor, 2, ',', '.') . " aprovado!",
        "novo_saldo" => $novo_saldo
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
