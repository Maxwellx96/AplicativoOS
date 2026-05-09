<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.']);
    exit;
}

$categoria   = trim($_POST['categoria'] ?? '');
$tecnico     = trim($_POST['tecnico'] ?? '');
$marca       = trim($_POST['marca'] ?? '');
$modelo      = trim($_POST['modelo'] ?? '');
$defeitos    = json_decode($_POST['defeitos'] ?? '[]', true);
$observacoes = trim($_POST['observacoes'] ?? '');

if (!$categoria || !$tecnico || !$marca || !$modelo || empty($defeitos)) {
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
        $caminho      = UPLOAD_DIR . $nome_arquivo;

        if (move_uploaded_file($_FILES['fotos']['tmp_name'][$i], $caminho)) {
            $foto_urls[] = UPLOAD_URL . $nome_arquivo;
        }
    }
}

$foto_url = json_encode($foto_urls);

try {
    $pdo = conectar();

    $sql = 'INSERT INTO ordens_servico 
            (categoria, tecnico, marca, modelo, defeitos, observacoes, foto_url)
            VALUES (:categoria, :tecnico, :marca, :modelo, :defeitos, :observacoes, :foto_url)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':categoria'   => $categoria,
        ':tecnico'     => $tecnico,
        ':marca'       => $marca,
        ':modelo'      => $modelo,
        ':defeitos'    => implode(', ', $defeitos),
        ':observacoes' => $observacoes,
        ':foto_url'    => $foto_url,
    ]);

    echo json_encode([
        'sucesso'  => true,
        'mensagem' => 'OS registrada com sucesso.',
        'id'       => $pdo->lastInsertId(),
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}