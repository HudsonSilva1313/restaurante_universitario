<?php
session_start();
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/functions.php';

verificarAutenticacao();
$usuario_id = getUsuarioId();

$database = new Database();
$db = $database->getConnection();

$query = "SELECT data, descricao, valor FROM transacoes 
          WHERE usuario_id = :usuario_id 
          ORDER BY data DESC 
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->bindParam(":usuario_id", $usuario_id);

if ($stmt->execute()) {
    $transacoes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $transacoes[] = [
            "data" => formatarData($row['data']),
            "descricao" => $row['descricao'],
            "valor" => (float)$row['valor']
        ];
    }
    echo json_encode($transacoes);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao consultar histórico"]);
}
?>