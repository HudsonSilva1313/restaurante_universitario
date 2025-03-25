<?php
session_start();
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!empty($data->matricula) && !empty($data->cpf)) {
        $query = "SELECT id, nome, saldo FROM usuarios WHERE matricula = :matricula AND cpf = :cpf";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(":matricula", $data->matricula);
        $stmt->bindParam(":cpf", $data->cpf);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() == 1) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $_SESSION['usuario_id'] = $row['id'];
                $_SESSION['usuario_nome'] = $row['nome'];
                
                echo json_encode([
                    "success" => "Autenticado com sucesso",
                    "usuario" => [
                        "nome" => $row['nome'],
                        "saldo" => $row['saldo']
                    ]
                ]);
            } else {
                http_response_code(401);
                echo json_encode(["error" => "Matrícula ou CPF inválidos"]);
            }
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Erro ao autenticar"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Dados incompletos"]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    session_destroy();
    echo json_encode(["success" => "Sessão encerrada"]);
} else {
    http_response_code(405);
    echo json_encode(["error" => "Método não permitido"]);
}
?>