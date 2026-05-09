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

$tecnico      = trim($_POST['tecnico'] ?? '');
$marca        = trim($_POST['marca'] ?? '');
$modelo       = trim($_POST['modelo'] ?? '');
$serial       = trim($_POST['serial_number'] ?? '');
$defeitos     = json_decode($_POST['defeitos'] ?? '[]', true);
$verificacao  = json_decode($_POST['verificacao_padrao'] ?? '[]', true);
$acessorios   = json_decode($_POST['acessorios'] ?? '[]', true);
$cartuchos    = trim($_POST['cartuchos_desc'] ?? '');
$observacoes  = trim($_POST['observacoes'] ?? '');

if (!$tecnico || !$marca || !$modelo || !$serial) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Campos obrigatórios ausentes.']);
    exit;
}

$foto_urls = [];
if (!empty($_FILES['fotos'])) {
    $total = count($_FILES['fotos']['name']);
    for ($i = 0; $i < $total; $i++) {
        if ($_FILES['fotos']['error'][$i] !== UPLOAD_ERR_OK) continue;
        $nome_arquivo = uniqid('os_', true) . '.jpg';
        $caminho = "../uploads/" . $nome_arquivo;
        if (move_uploaded_file($_FILES['fotos']['tmp_name'][$i], $caminho)) {
            $foto_urls[] = "../uploads/" . $nome_arquivo;
        }
    }
}

$token = bin2hex(random_bytes(32));

try {
    $pdo = conectar();
    $sql = 'INSERT INTO os_impressoras 
            (tecnico, marca, modelo, serial_number, defeitos, verificacao_padrao, acessorios, cartuchos_desc, observacoes, foto_url, criado_em, token)
            VALUES (:tecnico, :marca, :modelo, :serial, :defeitos, :verificacao, :acessorios, :cartuchos, :observacoes, :foto_url, NOW(), :token)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tecnico'     => $tecnico,
        ':marca'       => $marca,
        ':modelo'      => $modelo,
        ':serial'      => $serial,
        ':defeitos'    => implode(', ', $defeitos),
        ':verificacao' => implode(', ', $verificacao),
        ':acessorios'  => implode(', ', $acessorios),
        ':cartuchos'   => $cartuchos,
        ':observacoes' => $observacoes,
        ':foto_url'    => json_encode($foto_urls),
        ':token'       => $token,
    ]);
    echo json_encode([
    'sucesso'  => true,
    'mensagem' => 'OS registrada com sucesso.',
    'id'       => $pdo->lastInsertId(),
    'link'     => 'localhost/AplicativoOS/API_PAINEL/painel/cliente.php?token=' . $token,
]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}