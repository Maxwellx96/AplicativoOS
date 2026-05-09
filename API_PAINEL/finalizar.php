<?php
header('Content-Type: application/json');
require_once 'config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.']);
    exit;
}

$dados     = json_decode(file_get_contents('php://input'), true);
$id        = (int)($dados['id'] ?? 0);
$categoria = $dados['categoria'] ?? '';
$numero_os = trim($dados['numero_os'] ?? '');

if (!$id || !$categoria || !$numero_os) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']);
    exit;
}

$tabelas = [
    'Impressoras' => 'os_impressoras',
    'Notebook'    => 'os_notebook',
    'Computador'  => 'os_computador',
];

if (!isset($tabelas[$categoria])) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Categoria inválida.']);
    exit;
}

try {
    $pdo   = conectar();
    $tabela = $tabelas[$categoria];
    $stmt  = $pdo->prepare("UPDATE $tabela SET status = 'finalizada', numero_os = ?, finalizado_em = NOW() WHERE id = ?");
    $stmt->execute([$numero_os, $id]);
    echo json_encode(['sucesso' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}