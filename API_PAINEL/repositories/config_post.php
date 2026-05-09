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

$dados = json_decode(file_get_contents('php://input'), true);
$acao      = $dados['acao'] ?? '';
$categoria = $dados['categoria'] ?? '';

try {
    $pdo = conectar();

    switch ($acao) {

        case 'add_marca':
            $nome = trim($dados['nome'] ?? '');
            if (!$nome || !$categoria) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
            $stmt = $pdo->prepare('INSERT INTO config_marcas (categoria, nome) VALUES (?, ?)');
            $stmt->execute([$categoria, $nome]);
            echo json_encode(['sucesso' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'del_marca':
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM config_marcas WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true]);
            break;

        case 'add_modelo':
            $nome     = trim($dados['nome'] ?? '');
            $marca_id = (int)($dados['marca_id'] ?? 0);
            if (!$nome || !$marca_id) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
            $stmt = $pdo->prepare('INSERT INTO config_modelos (marca_id, nome) VALUES (?, ?)');
            $stmt->execute([$marca_id, $nome]);
            echo json_encode(['sucesso' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'del_modelo':
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM config_modelos WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true]);
            break;

        case 'add_defeito':
            $nome = trim($dados['nome'] ?? '');
            if (!$nome || !$categoria) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
            $stmt = $pdo->prepare('INSERT INTO config_defeitos (categoria, nome) VALUES (?, ?)');
            $stmt->execute([$categoria, $nome]);
            echo json_encode(['sucesso' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'del_defeito':
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM config_defeitos WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true]);
            break;

        case 'add_verificacao':
            $nome = trim($dados['nome'] ?? '');
            if (!$nome || !$categoria) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
            $stmt = $pdo->prepare('INSERT INTO config_verificacao (categoria, nome) VALUES (?, ?)');
            $stmt->execute([$categoria, $nome]);
            echo json_encode(['sucesso' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'del_verificacao':
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM config_verificacao WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true]);
            break;

        case 'add_acessorio':
            $nome = trim($dados['nome'] ?? '');
            if (!$nome || !$categoria) { echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']); exit; }
            $stmt = $pdo->prepare('INSERT INTO config_acessorios (categoria, nome) VALUES (?, ?)');
            $stmt->execute([$categoria, $nome]);
            echo json_encode(['sucesso' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'del_acessorio':
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM config_acessorios WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Ação inválida.']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}