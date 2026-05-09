<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);
$id        = (int)($body['id'] ?? 0);
$categoria = $body['categoria'] ?? '';

$tabelas = [
    'Impressoras' => 'os_impressoras',
    'Notebook'    => 'os_notebook',
    'Computador'  => 'os_computador',
];

if (!$id || !isset($tabelas[$categoria])) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']);
    exit;
}

try {
    $pdo    = conectar();
    $tabela = $tabelas[$categoria];

    // Busca as fotos para deletar os arquivos físicos
    $stmt = $pdo->prepare("SELECT foto_url FROM $tabela WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        echo json_encode(['sucesso' => false, 'mensagem' => 'OS não encontrada.']);
        exit;
    }

    // Deleta arquivos de foto se existirem
    $fotos = json_decode($row['foto_url'] ?? '[]', true) ?: [];
    foreach ($fotos as $foto) {
        $caminho = __DIR__ . '/../' . ltrim($foto, './');
        if (file_exists($caminho)) @unlink($caminho);
    }

    // Deleta o registro
    $stmt = $pdo->prepare("DELETE FROM $tabela WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['sucesso' => true, 'mensagem' => 'OS deletada com sucesso.']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao deletar OS.']);
}
