<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');
require_once 'config/config.php';

date_default_timezone_set('America/Fortaleza');

$categoria  = $_GET['categoria'] ?? 'todas';
$ultimo_imp = (int)($_GET['ultimo_imp'] ?? 0);
$ultimo_not = (int)($_GET['ultimo_not'] ?? 0);
$ultimo_com = (int)($_GET['ultimo_com'] ?? 0);

try {
    $pdo = conectar();

    $tabelas = [
        'Impressoras' => ['tabela' => 'os_impressoras', 'ultimo' => $ultimo_imp],
        'Notebook'    => ['tabela' => 'os_notebook',    'ultimo' => $ultimo_not],
        'Computador'  => ['tabela' => 'os_computador',  'ultimo' => $ultimo_com],
    ];

    $novas        = [];
    $todas        = []; // todas as OS visíveis (para checar mudanças de status)
    $total_geral  = 0;
    $tem_novidade = false;

    $novos_ids = [
        'ultimo_imp' => $ultimo_imp,
        'ultimo_not' => $ultimo_not,
        'ultimo_com' => $ultimo_com,
    ];

    $chaves_id = [
        'Impressoras' => 'ultimo_imp',
        'Notebook'    => 'ultimo_not',
        'Computador'  => 'ultimo_com',
    ];

    foreach ($tabelas as $cat => $info) {
        if ($categoria !== 'todas' && $categoria !== $cat) continue;

        $tabela = $info['tabela'];
        $ultimo = $info['ultimo'];

        $total = (int)$pdo->query("SELECT COUNT(*) FROM $tabela")->fetchColumn();
        $total_geral += $total;

        $max_id = (int)$pdo->query("SELECT COALESCE(MAX(id), 0) FROM $tabela")->fetchColumn();
        $novos_ids[$chaves_id[$cat]] = $max_id;

        // Novas OS (por ID)
        if ($max_id > $ultimo) {
            $tem_novidade = true;
            $stmt = $pdo->prepare(
                "SELECT id, tecnico, marca, modelo, status, numero_os, token, criado_em, '$cat' as categoria
                 FROM $tabela WHERE id > ? ORDER BY criado_em DESC"
            );
            $stmt->execute([$ultimo]);
            $novas = array_merge($novas, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }

        // Todas as OS existentes (para o cliente comparar status)
        $stmt = $pdo->query(
            "SELECT id, status, numero_os, '$cat' as categoria FROM $tabela"
        );
        $todas = array_merge($todas, $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    usort($novas, fn($a, $b) => strtotime($b['criado_em']) - strtotime($a['criado_em']));

    echo json_encode([
        'sucesso'      => true,
        'tem_novidade' => $tem_novidade,
        'total'        => $total_geral,
        'ultimo_imp'   => $novos_ids['ultimo_imp'],
        'ultimo_not'   => $novos_ids['ultimo_not'],
        'ultimo_com'   => $novos_ids['ultimo_com'],
        'os'           => $novas,
        'todas'        => $todas,
    ]);

} catch (PDOException $e) {
    echo json_encode(['sucesso' => false]);
}