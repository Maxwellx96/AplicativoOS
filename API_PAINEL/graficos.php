<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');
require_once 'config/config.php';

date_default_timezone_set('America/Fortaleza');

$mes = $_GET['mes'] ?? date('Y-m');

// Valida formato YYYY-MM
if (!preg_match('/^\d{4}-\d{2}$/', $mes)) {
    $mes = date('Y-m');
}

$inicio = $mes . '-01 00:00:00';
$fim    = date('Y-m-t 23:59:59', strtotime($inicio));

try {
    $pdo = conectar();

    $tabelas = [
        'Impressoras' => 'os_impressoras',
        'Notebook'    => 'os_notebook',
        'Computador'  => 'os_computador',
    ];

    // ── 1. Ranking de técnicos (total geral) ─────────────
    $tecnicos = [];
    foreach ($tabelas as $cat => $tabela) {
        $stmt = $pdo->prepare(
            "SELECT tecnico, COUNT(*) as total FROM $tabela
             WHERE criado_em BETWEEN ? AND ?
             GROUP BY tecnico"
        );
        $stmt->execute([$inicio, $fim]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $nome = trim($row['tecnico']);
            if (!isset($tecnicos[$nome])) {
                $tecnicos[$nome] = ['total' => 0, 'Impressoras' => 0, 'Notebook' => 0, 'Computador' => 0];
            }
            $tecnicos[$nome]['total']  += (int)$row['total'];
            $tecnicos[$nome][$cat]     += (int)$row['total'];
        }
    }

    // Ordena por total desc
    uasort($tecnicos, fn($a, $b) => $b['total'] - $a['total']);

    // ── 2. Quantidade por dia por categoria ──────────────
    $dias_no_mes = (int)date('t', strtotime($inicio));
    $por_dia = [];
    for ($d = 1; $d <= $dias_no_mes; $d++) {
        $por_dia[$d] = ['Impressoras' => 0, 'Notebook' => 0, 'Computador' => 0];
    }

    foreach ($tabelas as $cat => $tabela) {
        $stmt = $pdo->prepare(
            "SELECT DAY(criado_em) as dia, COUNT(*) as total FROM $tabela
             WHERE criado_em BETWEEN ? AND ?
             GROUP BY DAY(criado_em)"
        );
        $stmt->execute([$inicio, $fim]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $por_dia[(int)$row['dia']][$cat] = (int)$row['total'];
        }
    }

    // ── 3. Quantidade por hora por categoria ─────────────
    $por_hora = [];
    for ($h = 0; $h <= 23; $h++) {
        $por_hora[$h] = ['Impressoras' => 0, 'Notebook' => 0, 'Computador' => 0];
    }

    foreach ($tabelas as $cat => $tabela) {
        $stmt = $pdo->prepare(
            "SELECT HOUR(criado_em) as hora, COUNT(*) as total FROM $tabela
             WHERE criado_em BETWEEN ? AND ?
             GROUP BY HOUR(criado_em)"
        );
        $stmt->execute([$inicio, $fim]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $por_hora[(int)$row['hora']][$cat] = (int)$row['total'];
        }
    }

    // ── 4. Total do mês por categoria ────────────────────
    $totais_cat = [];
    foreach ($tabelas as $cat => $tabela) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM $tabela WHERE criado_em BETWEEN ? AND ?");
        $stmt->execute([$inicio, $fim]);
        $totais_cat[$cat] = (int)$stmt->fetchColumn();
    }

    echo json_encode([
        'sucesso'    => true,
        'mes'        => $mes,
        'tecnicos'   => $tecnicos,
        'por_dia'    => $por_dia,
        'por_hora'   => $por_hora,
        'dias'       => $dias_no_mes,
        'totais_cat' => $totais_cat,
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao buscar dados.']);
}