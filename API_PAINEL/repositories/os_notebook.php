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

$campos = [
    'tecnico', 'marca', 'modelo', 'serial_number', 'nr_mmar', 'senha',
    'equip_liga', 'impossivel_testar_motivo', 'estado_carcaca', 'estado_teclado',
    'falta_tecla_desc', 'estado_touchpad', 'estado_lcd', 'estado_botao_power',
    'borracha_protecao', 'borracha_protecao_desc', 'bateria', 'parafusos',
    'parafusos_desc', 'borracha_apoio', 'borracha_apoio_desc', 'connector_jack',
    'conectores_usb', 'cd_dvd', 'moldura_hasta', 'moldura_hasta_desc',
    'estado_carcaca_tampa', 'estado_dobradica', 'carregador', 'cabo_forca',
    'fonte', 'conector', 'formatacao', 'observacoes',
];

$dados = [];
foreach ($campos as $campo) {
    $dados[$campo] = trim($_POST[$campo] ?? '');
}

$dados['atualizacao_drivers'] = $_POST['atualizacao_drivers'] === 'true' ? 1 : 0;
$dados['ativacao_office']     = $_POST['ativacao_office'] === 'true' ? 1 : 0;
$dados['reparo_carcaca']      = $_POST['reparo_carcaca'] === 'true' ? 1 : 0;

if (!$dados['tecnico'] || !$dados['marca'] || !$dados['modelo'] || !$dados['serial_number']) {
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
    $sql = 'INSERT INTO os_notebook 
            (tecnico, marca, modelo, serial_number, nr_mmar, senha, equip_liga,
            impossivel_testar_motivo, estado_carcaca, estado_teclado, falta_tecla_desc,
            estado_touchpad, estado_lcd, estado_botao_power, borracha_protecao,
            borracha_protecao_desc, bateria, parafusos, parafusos_desc, borracha_apoio,
            borracha_apoio_desc, connector_jack, conectores_usb, cd_dvd, moldura_hasta,
            moldura_hasta_desc, estado_carcaca_tampa, estado_dobradica, carregador,
            cabo_forca, fonte, conector, formatacao, atualizacao_drivers, ativacao_office,
            reparo_carcaca, observacoes, foto_url, token)
            VALUES 
            (:tecnico, :marca, :modelo, :serial_number, :nr_mmar, :senha, :equip_liga,
            :impossivel_testar_motivo, :estado_carcaca, :estado_teclado, :falta_tecla_desc,
            :estado_touchpad, :estado_lcd, :estado_botao_power, :borracha_protecao,
            :borracha_protecao_desc, :bateria, :parafusos, :parafusos_desc, :borracha_apoio,
            :borracha_apoio_desc, :connector_jack, :conectores_usb, :cd_dvd, :moldura_hasta,
            :moldura_hasta_desc, :estado_carcaca_tampa, :estado_dobradica, :carregador,
            :cabo_forca, :fonte, :conector, :formatacao, :atualizacao_drivers, :ativacao_office,
            :reparo_carcaca, :observacoes, :foto_url, :token)';

    $params = [];
    foreach ($dados as $chave => $valor) {
        $params[":$chave"] = $valor;
    }
    $params[':token'] = $token;
    $params[':foto_url'] = json_encode($foto_urls);

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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