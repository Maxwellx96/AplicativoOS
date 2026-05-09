<?php
require_once '../config/config.php';

$id  = (int)($_GET['id'] ?? 0);
$cat = $_GET['cat'] ?? '';

$tabelas = [
    'Impressoras' => 'os_impressoras',
    'Notebook'    => 'os_notebook',
    'Computador'  => 'os_computador',
];

if (!$id || !isset($tabelas[$cat])) {
    header('Location: index.php');
    exit;
}

try {
    $pdo    = conectar();
    $tabela = $tabelas[$cat];
    $stmt   = $pdo->prepare("SELECT * FROM $tabela WHERE id = ?");
    $stmt->execute([$id]);
    $os = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$os) { header('Location: index.php'); exit; }
} catch (PDOException $e) {
    die('Erro ao buscar OS.');
}

$fotos = json_decode($os['foto_url'] ?? '[]', true) ?: [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalhes OS #<?= $os['id'] ?></title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<header>
  <h1>📋 Detalhes da OS</h1>
  <span style="font-size:13px;opacity:0.8"><?= htmlspecialchars($cat) ?></span>
</header>

<div class="container">
  <a href="index.php" class="btn-voltar">← Voltar</a>

  <!-- Identificação -->
  <div class="card">
    <div class="card-header">Identificação</div>
    <div class="card-body">
      <div class="campo-detalhe"><label>Técnico</label><p><?= htmlspecialchars($os['tecnico']) ?></p></div>
      <div class="campo-detalhe"><label>Marca</label><p><?= htmlspecialchars($os['marca']) ?></p></div>
      <div class="campo-detalhe"><label>Modelo</label><p><?= htmlspecialchars($os['modelo']) ?></p></div>
      <div class="campo-detalhe"><label>Serial Number</label><p><?= htmlspecialchars($os['serial_number']) ?></p></div>
      <?php if (!empty($os['nr_mmar'])): ?>
        <div class="campo-detalhe"><label>Nº MMAR</label><p><?= htmlspecialchars($os['nr_mmar']) ?></p></div>
      <?php endif; ?>
      <div class="campo-detalhe"><label>Data</label><p><?= date('d/m/Y H:i', strtotime($os['criado_em'])) ?></p></div>
      <div class="campo-detalhe"><label>Status</label>
        <p><span class="badge badge-<?= $os['status'] ?>"><?= $os['status'] === 'finalizada' ? 'Finalizada' : 'Aberta' ?></span></p>
      </div>
      <?php if ($os['numero_os']): ?>
        <div class="campo-detalhe"><label>Nº OS</label><p><?= htmlspecialchars($os['numero_os']) ?></p></div>
      <?php endif; ?>
      <?php if ($os['senha']): ?>
        <div class="campo-detalhe"><label>Senha</label><p><?= htmlspecialchars($os['senha']) ?></p></div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($cat === 'Impressoras'): ?>
    <div class="card">
      <div class="card-header">Defeitos</div>
      <div class="card-body full"><div class="campo-detalhe"><p><?= htmlspecialchars($os['defeitos'] ?: '—') ?></p></div></div>
    </div>
    <?php if (!empty($os['verificacao_padrao'])): ?>
    <div class="card">
      <div class="card-header">Verificação Padrão</div>
      <div class="card-body full"><div class="campo-detalhe"><p><?= htmlspecialchars($os['verificacao_padrao']) ?></p></div></div>
    </div>
    <?php endif; ?>
    <?php if (!empty($os['acessorios'])): ?>
    <div class="card">
      <div class="card-header">Acessórios</div>
      <div class="card-body full">
        <div class="campo-detalhe"><p><?= htmlspecialchars($os['acessorios']) ?></p></div>
        <?php if (!empty($os['cartuchos_desc'])): ?>
          <div class="campo-detalhe"><label>Cartuchos</label><p><?= htmlspecialchars($os['cartuchos_desc']) ?></p></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  <?php endif; ?>

  <?php if ($cat === 'Notebook'): ?>
  <div class="card">
    <div class="card-header">Estado do Equipamento</div>
    <div class="card-body">
      <div class="campo-detalhe"><label>Equipamento Liga?</label>
        <p><?= htmlspecialchars($os['equip_liga'] ?: '—') ?></p>
        <?php if (!empty($os['impossivel_testar_motivo'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['impossivel_testar_motivo']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Estado da Carcaça</label><p><?= htmlspecialchars($os['estado_carcaca'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Estado do Teclado</label>
        <p><?= htmlspecialchars($os['estado_teclado'] ?: '—') ?></p>
        <?php if (!empty($os['falta_tecla_desc'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['falta_tecla_desc']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Estado do Touchpad</label><p><?= htmlspecialchars($os['estado_touchpad'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Estado do LCD</label><p><?= htmlspecialchars($os['estado_lcd'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Botão Power</label><p><?= htmlspecialchars($os['estado_botao_power'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Borracha de Proteção</label>
        <p><?= htmlspecialchars($os['borracha_protecao'] ?: '—') ?></p>
        <?php if (!empty($os['borracha_protecao_desc'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['borracha_protecao_desc']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Bateria</label><p><?= htmlspecialchars($os['bateria'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Parafusos</label>
        <p><?= htmlspecialchars($os['parafusos'] ?: '—') ?></p>
        <?php if (!empty($os['parafusos_desc'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['parafusos_desc']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Borracha de Apoio</label>
        <p><?= htmlspecialchars($os['borracha_apoio'] ?: '—') ?></p>
        <?php if (!empty($os['borracha_apoio_desc'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['borracha_apoio_desc']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Conector Jack</label><p><?= htmlspecialchars($os['connector_jack'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Conectores USB/Ethernet</label><p><?= htmlspecialchars($os['conectores_usb'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>CD/DVD</label><p><?= htmlspecialchars($os['cd_dvd'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Moldura da Hasta</label>
        <p><?= htmlspecialchars($os['moldura_hasta'] ?: '—') ?></p>
        <?php if (!empty($os['moldura_hasta_desc'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['moldura_hasta_desc']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Carcaça (Tampa)</label><p><?= htmlspecialchars($os['estado_carcaca_tampa'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Dobradiça</label><p><?= htmlspecialchars($os['estado_dobradica'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Carregador</label><p><?= htmlspecialchars($os['carregador'] ?: '—') ?></p></div>
      <?php if ($os['carregador'] === 'Sim'): ?>
        <div class="campo-detalhe"><label>Cabo de Força</label><p><?= htmlspecialchars($os['cabo_forca'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Fonte</label><p><?= htmlspecialchars($os['fonte'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Conector</label><p><?= htmlspecialchars($os['conector'] ?: '—') ?></p></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="card">
    <div class="card-header">Formatação</div>
    <div class="card-body">
      <div class="campo-detalhe"><label>Formatação</label><p><?= htmlspecialchars($os['formatacao'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Atualização de Drivers</label><p><?= $os['atualizacao_drivers'] ? 'Sim' : 'Não' ?></p></div>
      <div class="campo-detalhe"><label>Ativação Office/Windows</label><p><?= $os['ativacao_office'] ? 'Sim' : 'Não' ?></p></div>
      <div class="campo-detalhe"><label>Reparo na Carcaça</label><p><?= $os['reparo_carcaca'] ? 'Sim — cliente ciente' : 'Não' ?></p></div>
    </div>
  </div>
<?php endif; ?>

<?php if ($cat === 'Computador'): ?>
  <div class="card">
    <div class="card-header">Estado do Equipamento</div>
    <div class="card-body">
      <div class="campo-detalhe"><label>Equipamento Liga?</label><p><?= htmlspecialchars($os['equip_liga'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Chave Seletora</label><p><?= htmlspecialchars($os['chave_seletora'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Fonte Funciona?</label>
        <p><?= htmlspecialchars($os['fonte_funciona'] ?: '—') ?></p>
        <?php if (!empty($os['fonte_impossivel_motivo'])): ?>
          <p style="font-size:13px;color:#6b7280;margin-top:4px">↳ <?= htmlspecialchars($os['fonte_impossivel_motivo']) ?></p>
        <?php endif; ?>
      </div>
      <div class="campo-detalhe"><label>Apresenta Imagem?</label><p><?= htmlspecialchars($os['apresenta_imagem'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Cabo de Força</label><p><?= htmlspecialchars($os['cabo_forca'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Carcaça Gabinete</label><p><?= htmlspecialchars($os['carcaca_gabinete'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Tampa Lateral</label><p><?= htmlspecialchars($os['tampa_lateral'] ?: '—') ?></p></div>
    </div>
  </div>
  <div class="card">
    <div class="card-header">Formatação</div>
    <div class="card-body">
      <div class="campo-detalhe"><label>Formatação</label><p><?= htmlspecialchars($os['formatacao'] ?: '—') ?></p></div>
      <div class="campo-detalhe"><label>Atualização de Drivers</label><p><?= $os['atualizacao_drivers'] ? 'Sim' : 'Não' ?></p></div>
      <div class="campo-detalhe"><label>Ativação Office/Windows</label><p><?= $os['ativacao_office'] ? 'Sim' : 'Não' ?></p></div>
    </div>
  </div>
<?php endif; ?>

  <?php if ($cat === 'Computador'): ?>
    <div class="card">
      <div class="card-header">Estado do Equipamento</div>
      <div class="card-body">
        <div class="campo-detalhe"><label>Equipamento Liga?</label><p><?= htmlspecialchars($os['equip_liga'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Chave Seletora</label><p><?= htmlspecialchars($os['chave_seletora'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Fonte Funciona?</label><p><?= htmlspecialchars($os['fonte_funciona'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Apresenta Imagem?</label><p><?= htmlspecialchars($os['apresenta_imagem'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Cabo de Força</label><p><?= htmlspecialchars($os['cabo_forca'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Carcaça Gabinete</label><p><?= htmlspecialchars($os['carcaca_gabinete'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Tampa Lateral</label><p><?= htmlspecialchars($os['tampa_lateral'] ?: '—') ?></p></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Formatação</div>
      <div class="card-body">
        <div class="campo-detalhe"><label>Formatação</label><p><?= htmlspecialchars($os['formatacao'] ?: '—') ?></p></div>
        <div class="campo-detalhe"><label>Atualização de Drivers</label><p><?= $os['atualizacao_drivers'] ? 'Sim' : 'Não' ?></p></div>
        <div class="campo-detalhe"><label>Ativação Office/Windows</label><p><?= $os['ativacao_office'] ? 'Sim' : 'Não' ?></p></div>
      </div>
    </div>
  <?php endif; ?>

  <?php if (!empty($os['observacoes'])): ?>
  <div class="card">
    <div class="card-header">Observações</div>
    <div class="card-body full"><div class="campo-detalhe"><p><?= nl2br(htmlspecialchars($os['observacoes'])) ?></p></div></div>
  </div>
  <?php endif; ?>

<?php if (!empty($fotos)): ?>
<div class="card">
  <div class="card-header">Fotos</div>
  <div class="fotos-grid">
    <?php foreach ($fotos as $url): ?>
      <img
        src="<?= htmlspecialchars($url) ?>"
        alt="Foto OS"
        onclick="abrirFoto('<?= htmlspecialchars($url) ?>')"
      >
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Modal Foto -->
<div class="modal-foto-overlay" id="modalFoto">
  <span class="modal-foto-fechar" onclick="fecharFoto()">✕</span>
  <img id="modalFotoImg" src="" alt="Foto OS">
</div>

<script>
function abrirFoto(url) {
  document.getElementById('modalFotoImg').src = url;
  document.getElementById('modalFoto').classList.add('aberto');
}
function fecharFoto() {
  document.getElementById('modalFoto').classList.remove('aberto');
  document.getElementById('modalFotoImg').src = '';
}
document.getElementById('modalFoto').addEventListener('click', function(e) {
  if (e.target === this) fecharFoto();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') fecharFoto(); });
</script>

</div>
</body>
</html>