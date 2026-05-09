<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/config.php';

try {
    $pdo = conectar();

    $categorias = [
        'Impressoras' => 'os_impressoras',
        'Notebook'    => 'os_notebook',
        'Computador'  => 'os_computador',
    ];

    $resultado = [];

    foreach ($categorias as $nome => $tabela) {
        $abertas    = (int)$pdo->query("SELECT COUNT(*) FROM $tabela WHERE status = 'aberta'")->fetchColumn();
        $finalizadas = (int)$pdo->query("SELECT COUNT(*) FROM $tabela WHERE status = 'finalizada'")->fetchColumn();
        $resultado[$nome] = [
            'abertas'     => $abertas,
            'finalizadas' => $finalizadas,
            'total'       => $abertas + $finalizadas,
        ];
    }

    echo json_encode(['sucesso' => true, 'stats' => $resultado]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao buscar estatísticas.']);
}
