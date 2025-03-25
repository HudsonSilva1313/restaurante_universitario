<?php
// Inicia a sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/**
 * Verifica se o usuário está autenticado
 * @throws Exception Se a sessão não estiver ativa ou se o usuário não estiver autenticado
 */
function verificarAutenticacao() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        throw new Exception("Sessão não iniciada");
    }
    
    if (empty($_SESSION['usuario_id'])) {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Acesso não autorizado. Faça login para continuar."
        ]);
        exit;
    }
}

/**
 * Obtém o ID do usuário logado com verificação de sessão
 * @return int|null Retorna o ID do usuário ou null se não estiver logado
 * @throws RuntimeException Se a sessão não estiver ativa
 */
function getUsuarioId() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        throw new RuntimeException('Sessão não iniciada');
    }
    
    return isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : null;
}

/**
 * Formata uma data para o padrão brasileiro
 * @param string $data Data no formato SQL ou timestamp
 * @return string Data formatada
 */
function formatarData($data) {
    return date('d/m/Y H:i:s', strtotime($data));
}

/**
 * Valida um CPF
 * @param string $cpf Número do CPF
 * @return bool True se válido, False se inválido
 */
function validarCPF($cpf) {
    // Remove caracteres não numéricos
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    // Verifica se tem 11 dígitos ou se todos são iguais
    if (strlen($cpf) !== 11 || preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }
    
    // Validação dos dígitos verificadores
    for ($t = 9; $t < 11; $t++) {
        $d = 0;
        for ($c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ((int)$cpf[$c] !== $d) {
            return false;
        }
    }
    
    return true;
}
?>
