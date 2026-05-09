<?php
require_once '../config/config.php';

$token = trim($_GET['token'] ?? '');

if (!$token) {
    http_response_code(404);
    header("Location: ../painel/");
    die('OS não encontrada.');
}

$tabelas = [
    'Impressoras' => 'os_impressoras',
    'Notebook'    => 'os_notebook',
    'Computador'  => 'os_computador',
];

$os  = null;
$cat = null;

try {
    $pdo = conectar();
    foreach ($tabelas as $categoria => $tabela) {
        $stmt = $pdo->prepare("SELECT * FROM $tabela WHERE token = ?");
        $stmt->execute([$token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) { $os = $row; $cat = $categoria; break; }
    }
} catch (PDOException $e) {
    die('Erro ao buscar OS.');
}

if (!$os) {
    http_response_code(404);
    header("Location: ../painel/");
    die('OS não encontrada.');
}

$fotos = json_decode($os['foto_url'] ?? '[]', true) ?: [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ordem de Serviço — Inforlicit</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      color: #1a1a2e;
      min-height: 100vh;
    }

    .page {
      max-width: 780px;
      margin: 40px auto;
      padding: 0 20px 60px;
    }

    /* Cabeçalho */
    .cabecalho {
      background: #fff;
      border-radius: 16px;
      padding: 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07);
      margin-bottom: 24px;
      border-top: 5px solid #1e3a5f;
    }

    .cabecalho-logo img { height: 48px; }
    .cabecalho-logo p {
      font-size: 11px;
      color: #9ca3af;
      margin-top: 6px;
    }

    .cabecalho-empresa { text-align: right; }
    .cabecalho-empresa h2 { font-size: 16px; color: #1e3a5f; font-weight: 700; }
    .cabecalho-empresa p  { font-size: 13px; color: #6b7280; margin-top: 4px; }

    /* Título OS */
    .os-titulo {
      background: #1e3a5f;
      color: #fff;
      border-radius: 12px;
      padding: 20px 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .os-titulo h1 { font-size: 20px; font-weight: 700; }
    .os-titulo p  { font-size: 13px; opacity: 0.75; margin-top: 4px; }

    .os-status {
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 600;
    }

    .status-aberta    { background: #fef3c7; color: #92400e; }
    .status-finalizada { background: #d1fae5; color: #065f46; }

    /* Seções */
    .secao {
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 1px 6px rgba(0,0,0,0.06);
      margin-bottom: 16px;
    }

    .secao-titulo {
      background: #f8fafc;
      border-bottom: 1px solid #e5e7eb;
      padding: 12px 20px;
      font-size: 12px;
      font-weight: 700;
      color: #1e3a5f;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .secao-corpo {
      padding: 20px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .secao-corpo.full { grid-template-columns: 1fr; }
    .secao-corpo.tres { grid-template-columns: 1fr 1fr 1fr; }

    .campo label {
      font-size: 10px;
      color: #9ca3af;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      display: block;
      margin-bottom: 4px;
    }

    .campo p {
      font-size: 14px;
      color: #111827;
      font-weight: 500;
    }

    .campo .sub {
      font-size: 12px;
      color: #6b7280;
      margin-top: 3px;
    }

    /* Badge status campo */
    .campo-ok    { color: #059669 !important; }
    .campo-ruim  { color: #dc2626 !important; }
    .campo-medio { color: #d97706 !important; }

    /* Fotos */
    .fotos-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      padding: 20px;
    }

    .fotos-grid img {
      width: 130px;
      height: 130px;
      object-fit: cover;
      border-radius: 10px;
      border: 1px solid #e5e7eb;
      cursor: pointer;
      transition: transform 0.15s;
    }

    .fotos-grid img:hover { transform: scale(1.04); }

    /* Rodapé */
    .rodape {
      text-align: center;
      margin-top: 32px;
      font-size: 12px;
      color: #9ca3af;
    }

    /* Modal foto */
    .modal-foto {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.88);
      z-index: 999;
      align-items: center;
      justify-content: center;
    }

    .modal-foto.aberto { display: flex; }
    .modal-foto img { max-width: 92vw; max-height: 90vh; border-radius: 8px; }

    .modal-foto-fechar {
      position: fixed;
      top: 20px;
      right: 28px;
      color: #fff;
      font-size: 34px;
      cursor: pointer;
      line-height: 1;
    }

    @media (max-width: 600px) {
      .cabecalho { flex-direction: column; gap: 16px; text-align: center; }
      .cabecalho-empresa { text-align: center; }
      .os-titulo { flex-direction: column; gap: 12px; text-align: center; }
      .secao-corpo { grid-template-columns: 1fr; }
      .secao-corpo.tres { grid-template-columns: 1fr 1fr; }
    }
  </style>
</head>
<body>

<div class="page">

  <!-- Cabeçalho -->
  <div class="cabecalho">
    <div class="cabecalho-logo">
      <img src="<?= LINK_LOGO ?>" alt="Inforlicit">
      <p>Assistência Técnica</p>
    </div>
    <div class="cabecalho-empresa">
      <h2><?= EMPRESA_NOME; ?></h2>
      <p>📍 <?= EMPRESA_ENDERECO ?></p>
      <p>📞 <?= EMPRESA_CONTATO ?></p>
    </div>
  </div>

  <!-- Título -->
  <div class="os-titulo">
    <div>
      <h1>Ordem de Serviço — <?= htmlspecialchars($cat) ?></h1>
      <p>Emitida em <?= date('d/m/Y \à\s H:i', strtotime($os['criado_em'])) ?>
        <?php if ($os['numero_os']): ?>
          &nbsp;·&nbsp; Nº <?= htmlspecialchars($os['numero_os']) ?>
        <?php endif; ?>
      </p>
    </div>
    <span class="os-status status-<?= $os['status'] ?>">
      <?= $os['status'] === 'finalizada' ? '✅ Finalizada' : '🔧 Em andamento' ?>
    </span>
  </div>

  <!-- Identificação -->
  <div class="secao">
    <div class="secao-titulo">Identificação do Equipamento</div>
    <div class="secao-corpo tres">
      <div class="campo"><label>Técnico</label><p><?= htmlspecialchars($os['tecnico']) ?></p></div>
      <div class="campo"><label>Marca</label><p><?= htmlspecialchars($os['marca']) ?></p></div>
      <div class="campo"><label>Modelo</label><p><?= htmlspecialchars($os['modelo']) ?></p></div>
      <div class="campo"><label>Serial Number</label><p><?= htmlspecialchars($os['serial_number'] ?: '—') ?></p></div>
      <?php if (!empty($os['nr_mmar'])): ?>
        <div class="campo"><label>Nº MMAR</label><p><?= htmlspecialchars($os['nr_mmar']) ?></p></div>
      <?php endif; ?>
      <?php if (!empty($os['senha'])): ?>
        <div class="campo"><label>Senha</label><p><?= htmlspecialchars($os['senha']) ?></p></div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($cat === 'Impressoras'): ?>

    <?php if (!empty($os['defeitos'])): ?>
    <div class="secao">
      <div class="secao-titulo">Defeitos Relatados</div>
      <div class="secao-corpo full">
        <div class="campo"><p><?= htmlspecialchars($os['defeitos']) ?></p></div>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($os['verificacao_padrao'])): ?>
    <div class="secao">
      <div class="secao-titulo">Verificação Padrão</div>
      <div class="secao-corpo full">
        <div class="campo"><p><?= htmlspecialchars($os['verificacao_padrao']) ?></p></div>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($os['acessorios'])): ?>
    <div class="secao">
      <div class="secao-titulo">Acessórios</div>
      <div class="secao-corpo full">
        <div class="campo">
          <p><?= htmlspecialchars($os['acessorios']) ?></p>
          <?php if (!empty($os['cartuchos_desc'])): ?>
            <p class="sub">Cartuchos: <?= htmlspecialchars($os['cartuchos_desc']) ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

  <?php endif; ?>

  <?php if ($cat === 'Notebook'): ?>

    <div class="secao">
      <div class="secao-titulo">Estado do Equipamento</div>
      <div class="secao-corpo">
        <div class="campo">
          <label>Equipamento Liga?</label>
          <p><?= htmlspecialchars($os['equip_liga'] ?: '—') ?></p>
          <?php if (!empty($os['impossivel_testar_motivo'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['impossivel_testar_motivo']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo"><label>Carcaça</label><p><?= htmlspecialchars($os['estado_carcaca'] ?: '—') ?></p></div>
        <div class="campo">
          <label>Teclado</label>
          <p><?= htmlspecialchars($os['estado_teclado'] ?: '—') ?></p>
          <?php if (!empty($os['falta_tecla_desc'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['falta_tecla_desc']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo"><label>Touchpad</label><p><?= htmlspecialchars($os['estado_touchpad'] ?: '—') ?></p></div>
        <div class="campo"><label>LCD</label><p><?= htmlspecialchars($os['estado_lcd'] ?: '—') ?></p></div>
        <div class="campo"><label>Botão Power</label><p><?= htmlspecialchars($os['estado_botao_power'] ?: '—') ?></p></div>
        <div class="campo">
          <label>Borracha de Proteção</label>
          <p><?= htmlspecialchars($os['borracha_protecao'] ?: '—') ?></p>
          <?php if (!empty($os['borracha_protecao_desc'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['borracha_protecao_desc']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo"><label>Bateria</label><p><?= htmlspecialchars($os['bateria'] ?: '—') ?></p></div>
        <div class="campo">
          <label>Parafusos</label>
          <p><?= htmlspecialchars($os['parafusos'] ?: '—') ?></p>
          <?php if (!empty($os['parafusos_desc'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['parafusos_desc']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo">
          <label>Borracha de Apoio</label>
          <p><?= htmlspecialchars($os['borracha_apoio'] ?: '—') ?></p>
          <?php if (!empty($os['borracha_apoio_desc'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['borracha_apoio_desc']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo"><label>Conector Jack</label><p><?= htmlspecialchars($os['connector_jack'] ?: '—') ?></p></div>
        <div class="campo"><label>Conectores USB/Ethernet</label><p><?= htmlspecialchars($os['conectores_usb'] ?: '—') ?></p></div>
        <div class="campo"><label>CD/DVD</label><p><?= htmlspecialchars($os['cd_dvd'] ?: '—') ?></p></div>
        <div class="campo">
          <label>Moldura da Hasta</label>
          <p><?= htmlspecialchars($os['moldura_hasta'] ?: '—') ?></p>
          <?php if (!empty($os['moldura_hasta_desc'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['moldura_hasta_desc']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo"><label>Carcaça (Tampa)</label><p><?= htmlspecialchars($os['estado_carcaca_tampa'] ?: '—') ?></p></div>
        <div class="campo"><label>Dobradiça</label><p><?= htmlspecialchars($os['estado_dobradica'] ?: '—') ?></p></div>
        <div class="campo"><label>Carregador</label><p><?= htmlspecialchars($os['carregador'] ?: '—') ?></p></div>
        <?php if ($os['carregador'] === 'Sim'): ?>
          <div class="campo"><label>Cabo de Força</label><p><?= htmlspecialchars($os['cabo_forca'] ?: '—') ?></p></div>
          <div class="campo"><label>Fonte</label><p><?= htmlspecialchars($os['fonte'] ?: '—') ?></p></div>
          <div class="campo"><label>Conector</label><p><?= htmlspecialchars($os['conector'] ?: '—') ?></p></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="secao">
      <div class="secao-titulo">Serviços</div>
      <div class="secao-corpo tres">
        <div class="campo"><label>Formatação</label><p><?= htmlspecialchars($os['formatacao'] ?: '—') ?></p></div>
        <div class="campo"><label>Atualização de Drivers</label><p><?= $os['atualizacao_drivers'] ? 'Sim' : 'Não' ?></p></div>
        <div class="campo"><label>Ativação Office/Windows</label><p><?= $os['ativacao_office'] ? 'Sim' : 'Não' ?></p></div>
      </div>
    </div>

    <?php if ($os['reparo_carcaca']): ?>
    <div class="secao">
      <div class="secao-titulo">Autorização</div>
      <div class="secao-corpo full">
        <div class="campo">
          <p>✅ Cliente autoriza abertura da máquina e está ciente do risco de agravar avaria na carcaça.</p>
        </div>
      </div>
    </div>
    <?php endif; ?>

  <?php endif; ?>

  <?php if ($cat === 'Computador'): ?>

    <div class="secao">
      <div class="secao-titulo">Estado do Equipamento</div>
      <div class="secao-corpo">
        <div class="campo"><label>Equipamento Liga?</label><p><?= htmlspecialchars($os['equip_liga'] ?: '—') ?></p></div>
        <div class="campo"><label>Chave Seletora</label><p><?= htmlspecialchars($os['chave_seletora'] ?: '—') ?></p></div>
        <div class="campo">
          <label>Fonte Funciona?</label>
          <p><?= htmlspecialchars($os['fonte_funciona'] ?: '—') ?></p>
          <?php if (!empty($os['fonte_impossivel_motivo'])): ?>
            <p class="sub">↳ <?= htmlspecialchars($os['fonte_impossivel_motivo']) ?></p>
          <?php endif; ?>
        </div>
        <div class="campo"><label>Apresenta Imagem?</label><p><?= htmlspecialchars($os['apresenta_imagem'] ?: '—') ?></p></div>
        <div class="campo"><label>Cabo de Força</label><p><?= htmlspecialchars($os['cabo_forca'] ?: '—') ?></p></div>
        <div class="campo"><label>Carcaça Gabinete</label><p><?= htmlspecialchars($os['carcaca_gabinete'] ?: '—') ?></p></div>
        <div class="campo"><label>Tampa Lateral</label><p><?= htmlspecialchars($os['tampa_lateral'] ?: '—') ?></p></div>
      </div>
    </div>

    <div class="secao">
      <div class="secao-titulo">Serviços</div>
      <div class="secao-corpo tres">
        <div class="campo"><label>Formatação</label><p><?= htmlspecialchars($os['formatacao'] ?: '—') ?></p></div>
        <div class="campo"><label>Atualização de Drivers</label><p><?= $os['atualizacao_drivers'] ? 'Sim' : 'Não' ?></p></div>
        <div class="campo"><label>Ativação Office/Windows</label><p><?= $os['ativacao_office'] ? 'Sim' : 'Não' ?></p></div>
      </div>
    </div>

  <?php endif; ?>

  <?php if (!empty($os['observacoes'])): ?>
  <div class="secao">
    <div class="secao-titulo">Observações</div>
    <div class="secao-corpo full">
      <div class="campo"><p><?= nl2br(htmlspecialchars($os['observacoes'])) ?></p></div>
    </div>
  </div>
  <?php endif; ?>

  <?php if (!empty($fotos)): ?>
  <div class="secao">
    <div class="secao-titulo">Fotos do Equipamento</div>
    <div class="fotos-grid">
      <?php foreach ($fotos as $url): ?>
        <img src="<?= htmlspecialchars($url) ?>" alt="Foto" onclick="abrirFoto('<?= htmlspecialchars($url) ?>')">
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="rodape">
    <p>Inforlicit Assistência Técnica &nbsp;·&nbsp; Este documento é gerado automaticamente.</p>
    <p style="margin-top:6px">OS gerada em <?= date('d/m/Y \à\s H:i', strtotime($os['criado_em'])) ?></p>
  </div>

</div>

<!-- Modal Foto -->
<div class="modal-foto" id="modalFoto">
  <span class="modal-foto-fechar" onclick="fecharFoto()">✕</span>
  <img id="modalFotoImg" src="" alt="Foto">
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

</body>
</html>