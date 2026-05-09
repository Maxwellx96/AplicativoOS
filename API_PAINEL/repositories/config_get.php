<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/config.php';

$categoria = trim($_GET['categoria'] ?? '');

if (!$categoria) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Categoria não informada.']);
    exit;
}

try {
    $pdo = conectar();

    // Marcas e modelos
    $stmt = $pdo->prepare('SELECT id, nome FROM config_marcas WHERE categoria = ? ORDER BY nome');
    $stmt->execute([$categoria]);
    $marcas_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $marcas = [];
    $modelos = [];

    foreach ($marcas_raw as $marca) {
        $marcas[] = ['id' => $marca['id'], 'nome' => $marca['nome']];
        $stmt2 = $pdo->prepare('SELECT id, nome FROM config_modelos WHERE marca_id = ? ORDER BY nome');
        $stmt2->execute([$marca['id']]);
        $modelos[$marca['nome']] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    }

    // Defeitos
    $stmt = $pdo->prepare('SELECT id, nome FROM config_defeitos WHERE categoria = ? ORDER BY nome');
    $stmt->execute([$categoria]);
    $defeitos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Verificação Padrão
    $stmt = $pdo->prepare('SELECT id, nome FROM config_verificacao WHERE categoria = ? ORDER BY nome');
    $stmt->execute([$categoria]);
    $verificacao = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Acessórios
    $stmt = $pdo->prepare('SELECT id, nome FROM config_acessorios WHERE categoria = ? ORDER BY nome');
    $stmt->execute([$categoria]);
    $acessorios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'sucesso'           => true,
        'marcas'            => $marcas,
        'modelos'           => $modelos,
        'defeitos'          => $defeitos,
        'verificacao'       => $verificacao,
        'acessorios'        => $acessorios,
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}