<?php
require_once '../config/config.php';

date_default_timezone_set('America/Fortaleza');

$categoria  = $_GET['categoria'] ?? 'todas';
$pagina     = max(1, (int)($_GET['pagina'] ?? 1));
$por_pagina = 20;
$offset     = ($pagina - 1) * $por_pagina;

function buscarOS($pdo, $tabela, $categoria_nome, $filtro, $limit, $offset) {
    if ($filtro !== 'todas' && $filtro !== $categoria_nome) return ['rows' => [], 'total' => 0];
    $rows  = $pdo->query("SELECT id, tecnico, marca, modelo, status, numero_os, criado_em, token, '$categoria_nome' as categoria FROM $tabela ORDER BY criado_em DESC LIMIT $limit OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC);
    $total = (int)$pdo->query("SELECT COUNT(*) FROM $tabela")->fetchColumn();
    return ['rows' => $rows, 'total' => $total];
}

try {
    $pdo = conectar();
    $imp = buscarOS($pdo, 'os_impressoras', 'Impressoras', $categoria, $por_pagina, $offset);
    $not = buscarOS($pdo, 'os_notebook',    'Notebook',    $categoria, $por_pagina, $offset);
    $com = buscarOS($pdo, 'os_computador',  'Computador',  $categoria, $por_pagina, $offset);

    $todas = array_merge($imp['rows'], $not['rows'], $com['rows']);
    usort($todas, fn($a, $b) => strtotime($b['criado_em']) - strtotime($a['criado_em']));
    $todas = array_slice($todas, 0, $por_pagina);

    $total = match($categoria) {
        'Impressoras' => $imp['total'],
        'Notebook'    => $not['total'],
        'Computador'  => $com['total'],
        default       => $imp['total'] + $not['total'] + $com['total'],
    };

    $total_abertas    = 0;
    $total_finalizadas = 0;
    foreach ($todas as $os) {
        if ($os['status'] === 'aberta')     $total_abertas++;
        if ($os['status'] === 'finalizada') $total_finalizadas++;
    }

    $total_paginas = max(1, ceil($total / $por_pagina));
} catch (PDOException $e) {
    die('Erro ao conectar ao banco.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel OS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="../assets/style_deletar.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <style>
    /* ── Abas de navegação ── */
    .nav-abas {
      display: flex;
      gap: 4px;
      margin-bottom: 24px;
      border-bottom: 2px solid var(--border);
      padding-bottom: 0;
    }

    .nav-aba {
      padding: 10px 22px;
      font-size: 13px;
      font-weight: 600;
      color: var(--text-2);
      cursor: pointer;
      border: none;
      background: none;
      border-bottom: 2px solid transparent;
      margin-bottom: -2px;
      transition: color 0.15s, border-color 0.15s;
      font-family: var(--font);
      letter-spacing: 0.01em;
    }

    .nav-aba:hover { color: var(--text-1); }
    .nav-aba.ativo { color: var(--navy); border-bottom-color: var(--navy); }

    .aba-conteudo { display: none; }
    .aba-conteudo.ativo { display: block; }

    /* ── Gráficos ── */
    .graficos-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 12px;
    }

    .graficos-titulo {
      font-size: 15px;
      font-weight: 600;
      color: var(--text-1);
    }

    .graficos-titulo span {
      font-size: 12px;
      color: var(--text-3);
      font-weight: 400;
      margin-left: 8px;
    }

    .seletor-mes {
      padding: 8px 14px;
      border: 1px solid var(--border-md);
      border-radius: var(--r-md);
      font-size: 13px;
      font-family: var(--font);
      background: var(--surface);
      color: var(--text-1);
      cursor: pointer;
      outline: none;
      box-shadow: var(--shadow-sm);
    }

    .seletor-mes:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }

    .graficos-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .grafico-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--r-xl);
      padding: 20px;
      box-shadow: var(--shadow-sm);
    }

    .grafico-card.full { grid-column: 1 / -1; }

    .grafico-titulo {
      font-size: 12px;
      font-weight: 700;
      color: var(--text-2);
      text-transform: uppercase;
      letter-spacing: 0.07em;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .grafico-titulo::before {
      content: '';
      width: 3px;
      height: 14px;
      border-radius: 2px;
      background: var(--accent);
      flex-shrink: 0;
    }

    /* Ranking de técnicos */
    .ranking-lista {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .ranking-item {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .ranking-pos {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: var(--page-bg);
      border: 1px solid var(--border);
      font-size: 10px;
      font-weight: 700;
      color: var(--text-3);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .ranking-pos.top1 { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .ranking-pos.top2 { background: #f1f5f9; color: #475569; border-color: #cbd5e1; }
    .ranking-pos.top3 { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

    .ranking-nome {
      font-size: 13px;
      font-weight: 500;
      color: var(--text-1);
      min-width: 100px;
      flex: 1;
    }

    .ranking-barra-wrap {
      flex: 2;
      height: 8px;
      background: var(--page-bg);
      border-radius: 4px;
      overflow: hidden;
    }

    .ranking-barra {
      height: 100%;
      border-radius: 4px;
      background: linear-gradient(90deg, #0d5c63, #22c55e);
      transition: width 0.6s ease;
    }

    .ranking-total {
      font-size: 13px;
      font-weight: 700;
      color: var(--text-1);
      font-family: var(--mono);
      min-width: 28px;
      text-align: right;
    }

    .ranking-cats {
      display: flex;
      gap: 4px;
      flex-shrink: 0;
    }

    .ranking-cat-badge {
      font-size: 9px;
      font-weight: 600;
      padding: 2px 6px;
      border-radius: 10px;
    }

    .grafico-loading {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 200px;
      color: var(--text-3);
      font-size: 13px;
      gap: 8px;
    }

    .spinner {
      width: 16px;
      height: 16px;
      border: 2px solid var(--border);
      border-top-color: var(--accent);
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 768px) {
      .graficos-grid { grid-template-columns: 1fr; }
      .grafico-card.full { grid-column: 1; }
    }
  </style>
</head>
<body>

<header>
  <h1>Painel de Ordens de Serviço</h1>
  <div class="header-right">
    <div class="indicador-live">
      <div class="dot-live"></div>
      Atualização em tempo real
    </div>
    <span class="header-date"><?= date('d/m/Y') ?></span>
  </div>
</header>

<div class="notificacao" id="notificacao">
  <strong>Nova OS recebida</strong>
  <span id="notificacaoTexto"></span>
</div>

<div class="container">

  <!-- Stats Bar -->
  <div class="stats-bar">
    <div class="stat-item --blue">
      <div class="stat-label">Total de OS</div>
      <div class="stat-value" id="statTotal"><?= $total ?></div>
      <div class="stat-sub">geral</div>
    </div>
    <div class="stat-item --amber">
      <div class="stat-label">Em aberto</div>
      <div class="stat-value" id="statAbertas"><?= $total_abertas ?></div>
      <div class="stat-sub">aguardando</div>
    </div>
    <div class="stat-item --green">
      <div class="stat-label">Finalizadas</div>
      <div class="stat-value" id="statFin"><?= $total_finalizadas ?></div>
      <div class="stat-sub">concluídas</div>
    </div>
    <div class="stat-item">
      <div class="stat-label">Página</div>
      <div class="stat-value"><?= $pagina ?>/<?= $total_paginas ?></div>
      <div class="stat-sub">de <?= $total_paginas ?> páginas</div>
    </div>
  </div>

  <!-- Abas -->
  <div class="nav-abas">
    <button class="nav-aba ativo" onclick="trocarAba('painel', this)">📋 Painel</button>
    <button class="nav-aba" onclick="trocarAba('graficos', this)">📊 Gráficos</button>
  </div>

  <!-- ── ABA PAINEL ── -->
  <div class="aba-conteudo ativo" id="aba-painel">

    <div class="toolbar">
      <form method="GET" id="formFiltro" style="display:contents">
        <select name="categoria" onchange="this.form.submit()">
          <option value="todas"       <?= $categoria === 'todas'       ? 'selected' : '' ?>>Todas as categorias</option>
          <option value="Impressoras" <?= $categoria === 'Impressoras' ? 'selected' : '' ?>>Impressoras</option>
          <option value="Notebook"    <?= $categoria === 'Notebook'    ? 'selected' : '' ?>>Notebook</option>
          <option value="Computador"  <?= $categoria === 'Computador'  ? 'selected' : '' ?>>Computador</option>
        </select>
      </form>
      <select id="filtroStatus" onchange="filtrarStatus(this.value)">
        <option value="todos">Todos os status</option>
        <option value="aberta" selected>Somente abertas</option>
        <option value="finalizada">Somente finalizadas</option>
      </select>
      <span class="total-badge" id="totalBadge"><?= $total ?> OS encontradas</span>
    </div>

    <div class="cards-grid" id="cardsGrid">
      <?php if (empty($todas)): ?>
        <div class="vazio">Nenhuma OS encontrada para este filtro.</div>
      <?php endif; ?>
      <?php foreach ($todas as $os): ?>
        <div class="card-os <?= $os['status'] === 'finalizada' ? 'finalizada' : '' ?>" data-id="<?= $os['id'] ?>" data-categoria="<?= $os['categoria'] ?>">
          <button class="btn-card-deletar" onclick="abrirModalDeletar(<?= $os['id'] ?>, '<?= $os['categoria'] ?>')" title="Deletar OS">✕</button>
          <div class="card-os-header">
            <span class="card-categoria cat-<?= $os['categoria'] ?>"><?= $os['categoria'] ?></span>
            <span class="badge badge-<?= $os['status'] ?>"><?= $os['status'] === 'finalizada' ? 'Finalizada' : 'Aberta' ?></span>
          </div>
          <div class="card-os-body">
            <div class="card-linha">
              <div class="card-campo"><label>Técnico</label><p><?= htmlspecialchars($os['tecnico']) ?></p></div>
              <div class="card-campo"><label>Marca</label><p><?= htmlspecialchars($os['marca']) ?></p></div>
            </div>
            <div class="card-linha" style="grid-template-columns:1fr">
              <div class="card-campo"><label>Modelo</label><p><?= htmlspecialchars($os['modelo']) ?></p></div>
            </div>
            <?php if ($os['numero_os']): ?>
              <div class="card-numero-os">🔖 OS:<?= htmlspecialchars($os['numero_os']) ?></div>
            <?php endif; ?>
            <div class="card-data">🕐 <?= date('d/m/Y H:i', strtotime($os['criado_em'])) ?></div>
          </div>
          <div class="card-os-footer">
            <a href="detalhes.php?id=<?= $os['id'] ?>&cat=<?= $os['categoria'] ?>" class="btn-ver">Ver detalhes</a>
            <?php if ($os['status'] === 'aberta'): ?>
              <button class="btn-finalizar" onclick="abrirModal(<?= $os['id'] ?>, '<?= $os['categoria'] ?>')">Finalizar</button>
            <?php endif; ?>
            <?php if (!empty($os['token'])): ?>
              <button class="btn-link" onclick="copiarLink('https://brown-beaver-120199.hostingersite.com/API_PAINEL/painel/cliente.php?token=<?= $os['token'] ?>')" title="Copiar link do cliente">🔗</button>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($total_paginas > 1): ?>
    <div class="paginacao">
      <?php for ($p = 1; $p <= $total_paginas; $p++): ?>
        <a href="?categoria=<?= $categoria ?>&pagina=<?= $p ?>" class="<?= $p === $pagina ? 'ativo' : '' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
    <?php endif; ?>

  </div><!-- /aba-painel -->

  <!-- ── ABA GRÁFICOS ── -->
  <div class="aba-conteudo" id="aba-graficos">

    <div class="graficos-header">
      <div class="graficos-titulo">
        Análise de OS
        <span id="labelMesSelecionado"></span>
      </div>
      <input type="month" id="seletorMes" class="seletor-mes" value="<?= date('Y-m') ?>">
    </div>

    <div class="graficos-grid">

      <!-- Totais do mês por categoria -->
      <div class="grafico-card full">
        <div class="grafico-titulo">Total do Mês por Categoria</div>
        <div id="totaisCat" style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
          <div class="grafico-loading"><div class="spinner"></div></div>
        </div>
      </div>
      <div class="grafico-card full">
        <div class="grafico-titulo">Ranking de Técnicos</div>
        <div id="rankingLista" class="ranking-lista">
          <div class="grafico-loading"><div class="spinner"></div> Carregando...</div>
        </div>
      </div>

      <!-- Gráfico por dia -->
      <div class="grafico-card full">
        <div class="grafico-titulo">Entradas por Dia</div>
        <canvas id="graficoDia" height="90"></canvas>
      </div>

      <!-- Gráfico por hora — Impressoras -->
      <div class="grafico-card">
        <div class="grafico-titulo">Pico por Hora — Impressoras</div>
        <canvas id="graficoHoraImp" height="160"></canvas>
      </div>

      <!-- Gráfico por hora — Notebook -->
      <div class="grafico-card">
        <div class="grafico-titulo">Pico por Hora — Notebook</div>
        <canvas id="graficoHoraNot" height="160"></canvas>
      </div>

      <!-- Gráfico por hora — Computador -->
      <div class="grafico-card">
        <div class="grafico-titulo">Pico por Hora — Computador</div>
        <canvas id="graficoHoraCom" height="160"></canvas>
      </div>

    </div>
  </div><!-- /aba-graficos -->

</div>

<!-- Modal Finalizar -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <div class="modal-icon">✓</div>
    <h2>Finalizar Ordem de Serviço</h2>
    <p class="modal-desc">Informe o número da OS para registrar a conclusão do atendimento.</p>
    <div class="modal-field">
      <label>Número da OS</label>
      <input type="text" id="inputNumeroOS" placeholder="Ex: OS-2024-001" autocomplete="off" />
    </div>
    <div class="modal-botoes">
      <button class="btn-cancelar" onclick="fecharModal()">Cancelar</button>
      <button class="btn-confirmar" onclick="confirmarFinalizar()">Confirmar finalização</button>
    </div>
  </div>
</div>

<!-- Modal Deletar -->
<div class="modal-overlay" id="modalDeletarOverlay">
  <div class="modal">
    <div class="modal-icon" style="background:#fef2f2;color:#ef4444">🗑</div>
    <h2 style="color:#ef4444">Deletar OS</h2>
    <p class="modal-desc">Esta ação é irreversível. A OS e todas as fotos associadas serão permanentemente removidas.</p>
    <div class="modal-botoes" style="padding-top:0;border-top:none;margin-top:4px">
      <button class="btn-cancelar" onclick="fecharModalDeletar()">Cancelar</button>
      <button class="btn-deletar-confirmar" onclick="confirmarDeletar()">Sim, deletar</button>
    </div>
  </div>
</div>

<!-- Modal Foto -->
<div class="modal-foto-overlay" id="modalFoto">
  <span class="modal-foto-fechar" onclick="fecharFoto()">✕</span>
  <img id="modalFotoImg" src="" alt="Foto OS">
</div>

<script>
const categoriaAtual = '<?= $categoria ?>';

// ── Abas ─────────────────────────────────────────
function trocarAba(id, btn) {
  document.querySelectorAll('.aba-conteudo').forEach(a => a.classList.remove('ativo'));
  document.querySelectorAll('.nav-aba').forEach(b => b.classList.remove('ativo'));
  document.getElementById('aba-' + id).classList.add('ativo');
  btn.classList.add('ativo');
  if (id === 'graficos') carregarGraficos();
}

// ── Modal Finalizar ───────────────────────────────
let osIdAtual = null, osCatAtual = null;

function abrirModal(id, cat) {
  osIdAtual = id; osCatAtual = cat;
  document.getElementById('inputNumeroOS').value = '';
  document.getElementById('modalOverlay').classList.add('aberto');
  setTimeout(() => document.getElementById('inputNumeroOS').focus(), 80);
}

function fecharModal() {
  document.getElementById('modalOverlay').classList.remove('aberto');
  osIdAtual = null; osCatAtual = null;
}

async function confirmarFinalizar() {
  const numeroOS = document.getElementById('inputNumeroOS').value.trim();
  if (!numeroOS) { alert('Digite o número da OS antes de confirmar.'); return; }
  const res  = await fetch('../finalizar.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id: osIdAtual, categoria: osCatAtual, numero_os: numeroOS }),
  });
  const json = await res.json();
  if (json.sucesso) { fecharModal(); location.reload(); }
  else alert('Erro ao finalizar OS: ' + json.mensagem);
}

document.getElementById('modalOverlay').addEventListener('click', function(e) {
  if (e.target === this) fecharModal();
});

// ── Modal Deletar ─────────────────────────────────
let osIdDeletar = null, osCatDeletar = null;

function abrirModalDeletar(id, cat) {
  osIdDeletar = id; osCatDeletar = cat;
  document.getElementById('modalDeletarOverlay').classList.add('aberto');
}

function fecharModalDeletar() {
  document.getElementById('modalDeletarOverlay').classList.remove('aberto');
  osIdDeletar = null; osCatDeletar = null;
}

async function confirmarDeletar() {
  const res  = await fetch('../deletar.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id: osIdDeletar, categoria: osCatDeletar }),
  });
  const json = await res.json();
  if (json.sucesso) {
    fecharModalDeletar();
    const card = document.querySelector(`.card-os[data-id="${osIdDeletar}"][data-categoria="${osCatDeletar}"]`);
    if (card) card.remove();
    mostrarNotificacao('OS deletada com sucesso.');
  } else alert('Erro ao deletar OS: ' + json.mensagem);
}

document.getElementById('modalDeletarOverlay').addEventListener('click', function(e) {
  if (e.target === this) fecharModalDeletar();
});

// ── Modal Foto ────────────────────────────────────
function abrirFoto(url) {
  document.getElementById('modalFotoImg').src = url;
  document.getElementById('modalFoto').classList.add('aberto');
}
function fecharFoto() {
  document.getElementById('modalFoto').classList.remove('aberto');
  document.getElementById('modalFotoImg').src = '';
}
document.getElementById('modalFoto').addEventListener('click', function(e) { if (e.target === this) fecharFoto(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') { fecharModal(); fecharFoto(); fecharModalDeletar(); } });

// ── Polling ───────────────────────────────────────
let idsConhecidos = new Set();
let statusConhecidos = {};
let ultimoImp = 0, ultimoNot = 0, ultimoCom = 0;

document.querySelectorAll('.card-os').forEach(c => {
  const id  = parseInt(c.dataset.id) || 0;
  const cat = c.dataset.categoria;
  const badge = c.querySelector('.badge');
  const status = badge && badge.classList.contains('badge-finalizada') ? 'finalizada' : 'aberta';
  idsConhecidos.add(`${cat}_${id}`);
  statusConhecidos[`${cat}_${id}`] = status;
  if (cat === 'Impressoras' && id > ultimoImp) ultimoImp = id;
  if (cat === 'Notebook'    && id > ultimoNot) ultimoNot = id;
  if (cat === 'Computador'  && id > ultimoCom) ultimoCom = id;
});

async function verificarNovasOS() {
  try {
    const url = `../polling.php?categoria=${categoriaAtual}&ultimo_imp=${ultimoImp}&ultimo_not=${ultimoNot}&ultimo_com=${ultimoCom}&t=${Date.now()}`;
    const res  = await fetch(url);
    const json = await res.json();
    if (!json.sucesso) return;

    ultimoImp = json.ultimo_imp;
    ultimoNot = json.ultimo_not;
    ultimoCom = json.ultimo_com;

    if (json.todas) {
      const totalAbertas = json.todas.filter(os => os.status === 'aberta').length;
      const totalFin     = json.todas.filter(os => os.status === 'finalizada').length;
      document.getElementById('statTotal').textContent   = json.total;
      document.getElementById('statAbertas').textContent = totalAbertas;
      document.getElementById('statFin').textContent     = totalFin;

      // Deletadas
      const idsNoBanco = new Set(json.todas.map(os => `${os.categoria}_${os.id}`));
      idsConhecidos.forEach(chave => {
        if (!idsNoBanco.has(chave)) {
          const [cat, id] = chave.split('_');
          const card = document.querySelector(`.card-os[data-id="${id}"][data-categoria="${cat}"]`);
          if (card) {
            card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            card.style.opacity = '0'; card.style.transform = 'scale(0.96)';
            setTimeout(() => card.remove(), 400);
          }
          idsConhecidos.delete(chave);
          delete statusConhecidos[chave];
        }
      });

      // Mudanças de status
      const filtroAtivo = document.getElementById('filtroStatus').value;
      json.todas.forEach(os => {
        const chave = `${os.categoria}_${os.id}`;
        const statusAnterior = statusConhecidos[chave];
        if (statusAnterior && statusAnterior !== os.status) {
          statusConhecidos[chave] = os.status;
          const card = document.querySelector(`.card-os[data-id="${os.id}"][data-categoria="${os.categoria}"]`);
          if (!card) return;
          if (os.status === 'finalizada' && filtroAtivo === 'aberta') {
            card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            card.style.opacity = '0'; card.style.transform = 'scale(0.96)';
            setTimeout(() => card.remove(), 400);
          } else {
            const badge = card.querySelector('.badge');
            if (badge) { badge.className = `badge badge-${os.status}`; badge.textContent = os.status === 'finalizada' ? 'Finalizada' : 'Aberta'; }
            if (os.status === 'finalizada') {
              card.classList.add('finalizada');
              const btnFin = card.querySelector('.btn-finalizar');
              if (btnFin) btnFin.remove();
            }
          }
        }
      });
    }

    if (!json.tem_novidade || !json.os || json.os.length === 0) return;
    document.getElementById('totalBadge').textContent = json.total + ' OS encontradas';
    mostrarNotificacao(`${json.os.length} nova(s) OS recebida(s)`);
    const grid = document.getElementById('cardsGrid');
    const vazio = grid.querySelector('.vazio');
    if (vazio) vazio.remove();
    json.os.forEach(os => {
      const chave = `${os.categoria}_${os.id}`;
      if (!idsConhecidos.has(chave)) {
        idsConhecidos.add(chave);
        statusConhecidos[chave] = os.status;
        grid.insertAdjacentHTML('afterbegin', criarCard(os));
      }
    });
  } catch (e) { console.log('Erro polling:', e); }
}

function mostrarNotificacao(texto) {
  const el = document.getElementById('notificacao');
  document.getElementById('notificacaoTexto').textContent = texto;
  el.classList.add('visivel');
  setTimeout(() => el.classList.remove('visivel'), 5000);
}

function criarCard(os) {
  const data = new Date(os.criado_em.replace(' ', 'T')).toLocaleString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  const numeroOS     = os.numero_os ? `<div class="card-numero-os">${os.numero_os}</div>` : '';
  const btnFinalizar = os.status === 'aberta' ? `<button class="btn-finalizar" onclick="abrirModal(${os.id}, '${os.categoria}')">Finalizar</button>` : '';
  const btnLink      = os.token ? `<button class="btn-link" onclick="copiarLink('https://brown-beaver-120199.hostingersite.com/API_PAINEL/painel/cliente.php?token=${os.token}')" title="Copiar link do cliente">🔗</button>` : '';
  return `
    <div class="card-os nova" data-id="${os.id}" data-categoria="${os.categoria}">
      <button class="btn-card-deletar" onclick="abrirModalDeletar(${os.id}, '${os.categoria}')" title="Deletar OS">✕</button>
      <div class="card-os-header">
        <span class="card-categoria cat-${os.categoria}">${os.categoria}</span>
        <span class="badge badge-${os.status}">${os.status === 'finalizada' ? 'Finalizada' : 'Aberta'}</span>
      </div>
      <div class="card-os-body">
        <div class="card-linha">
          <div class="card-campo"><label>Técnico</label><p>${os.tecnico}</p></div>
          <div class="card-campo"><label>Marca</label><p>${os.marca}</p></div>
        </div>
        <div class="card-linha" style="grid-template-columns:1fr">
          <div class="card-campo"><label>Modelo</label><p>${os.modelo}</p></div>
        </div>
        ${numeroOS}
        <div class="card-data">${data}</div>
      </div>
      <div class="card-os-footer">
        <a href="detalhes.php?id=${os.id}&cat=${os.categoria}" class="btn-ver">Ver detalhes</a>
        ${btnFinalizar}${btnLink}
      </div>
    </div>`;
}

function copiarLink(url) {
  navigator.clipboard.writeText(url).then(() => mostrarNotificacao('Link copiado para a área de transferência'));
}

function filtrarStatus(valor) {
  const cards = document.querySelectorAll('#cardsGrid .card-os');
  let visiveis = 0;
  cards.forEach(card => {
    const statusEl = card.querySelector('.badge');
    const isAberta     = statusEl && statusEl.classList.contains('badge-aberta');
    const isFinalizada = statusEl && statusEl.classList.contains('badge-finalizada');
    const mostrar = valor === 'todos' || (valor === 'aberta' && isAberta) || (valor === 'finalizada' && isFinalizada);
    card.style.display = mostrar ? '' : 'none';
    if (mostrar) visiveis++;
  });
  document.getElementById('totalBadge').textContent = visiveis + ' OS encontradas';
  const grid = document.getElementById('cardsGrid');
  let sem = grid.querySelector('.vazio-filtro');
  if (visiveis === 0) {
    if (!sem) { sem = document.createElement('div'); sem.className = 'vazio vazio-filtro'; grid.appendChild(sem); }
  } else if (sem) { sem.remove(); }
}

setInterval(verificarNovasOS, 2500);
filtrarStatus('aberta');

// ── GRÁFICOS ──────────────────────────────────────
const CORES = {
  Impressoras: { borda: '#1d4ed8', fundo: 'rgba(29,78,216,0.15)' },
  Notebook:    { borda: '#7c3aed', fundo: 'rgba(124,58,237,0.15)' },
  Computador:  { borda: '#065f46', fundo: 'rgba(6,95,70,0.15)'   },
};

let chartDia = null, chartHoraImp = null, chartHoraNot = null, chartHoraCom = null;
let graficosCarregados = false;

document.getElementById('seletorMes').addEventListener('change', function() {
  graficosCarregados = false;
  carregarGraficos();
});

async function carregarGraficos() {
  if (graficosCarregados) return;
  const mes = document.getElementById('seletorMes').value;
  const [ano, m] = mes.split('-');
  const nomesMes = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
  document.getElementById('labelMesSelecionado').textContent = `${nomesMes[parseInt(m)-1]} ${ano}`;

  document.getElementById('rankingLista').innerHTML = '<div class="grafico-loading"><div class="spinner"></div> Carregando...</div>';

  try {
    const res  = await fetch(`../graficos.php?mes=${mes}`);
    const json = await res.json();
    if (!json.sucesso) return;

    renderRanking(json.tecnicos);
    renderTotaisCat(json.totais_cat);
    renderGraficoDia(json.por_dia, json.dias);
    renderGraficoHora(json.por_hora, 'Impressoras', chartHoraImp, 'graficoHoraImp', c => chartHoraImp = c);
    renderGraficoHora(json.por_hora, 'Notebook',    chartHoraNot, 'graficoHoraNot', c => chartHoraNot = c);
    renderGraficoHora(json.por_hora, 'Computador',  chartHoraCom, 'graficoHoraCom', c => chartHoraCom = c);

    graficosCarregados = true;
  } catch (e) { console.log('Erro gráficos:', e); }
}

function renderTotaisCat(totais) {
  const config = {
    Impressoras: { emoji: '🖨️', cor: '#1d4ed8', bg: '#dbeafe' },
    Notebook:    { emoji: '💻', cor: '#7c3aed', bg: '#ede9fe' },
    Computador:  { emoji: '🖥️', cor: '#065f46', bg: '#d1fae5' },
  };
  const total = Object.values(totais).reduce((a, b) => a + b, 0);
  document.getElementById('totaisCat').innerHTML = Object.entries(totais).map(([cat, qtd]) => {
    const c = config[cat];
    const pct = total > 0 ? ((qtd / total) * 100).toFixed(1) : 0;
    return `
      <div style="background:${c.bg};border-radius:12px;padding:16px 18px;display:flex;flex-direction:column;gap:6px">
        <div style="font-size:22px">${c.emoji}</div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:${c.cor};opacity:.8">${cat}</div>
        <div style="font-size:28px;font-weight:700;color:${c.cor};line-height:1;font-family:var(--mono)">${qtd}</div>
        <div style="font-size:11px;color:${c.cor};opacity:.7">${pct}% do total</div>
        <div style="height:4px;background:rgba(0,0,0,0.08);border-radius:2px;margin-top:4px">
          <div style="height:100%;width:${pct}%;background:${c.cor};border-radius:2px;transition:width .6s ease"></div>
        </div>
      </div>`;
  }).join('');
}

function renderRanking(tecnicos) {
  const lista = document.getElementById('rankingLista');
  const entries = Object.entries(tecnicos);
  if (entries.length === 0) {
    lista.innerHTML = '<div class="grafico-loading">Nenhum dado para este mês.</div>';
    return;
  }
  const maxTotal = entries[0][1].total;
  lista.innerHTML = entries.map(([nome, dados], i) => `
    <div class="ranking-item">
      <div class="ranking-pos ${i===0?'top1':i===1?'top2':i===2?'top3':''}">${i+1}</div>
      <div class="ranking-nome">${nome}</div>
      <div class="ranking-barra-wrap">
        <div class="ranking-barra" style="width:${(dados.total/maxTotal*100).toFixed(1)}%"></div>
      </div>
      <div class="ranking-cats">
        ${dados.Impressoras > 0 ? `<span class="ranking-cat-badge cat-Impressoras">${dados.Impressoras} Imp</span>` : ''}
        ${dados.Notebook    > 0 ? `<span class="ranking-cat-badge cat-Notebook">${dados.Notebook} NB</span>` : ''}
        ${dados.Computador  > 0 ? `<span class="ranking-cat-badge cat-Computador">${dados.Computador} PC</span>` : ''}
      </div>
      <div class="ranking-total">${dados.total}</div>
    </div>
  `).join('');
}

function renderGraficoDia(porDia, totalDias) {
  const labels = Array.from({length: totalDias}, (_, i) => i + 1);
  const datasets = ['Impressoras', 'Notebook', 'Computador'].map(cat => ({
    label: cat,
    data: labels.map(d => porDia[d]?.[cat] ?? 0),
    borderColor: CORES[cat].borda,
    backgroundColor: CORES[cat].fundo,
    borderWidth: 2,
    tension: 0.3,
    fill: true,
    pointRadius: 3,
  }));

  if (chartDia) chartDia.destroy();
  chartDia = new Chart(document.getElementById('graficoDia'), {
    type: 'line',
    data: { labels, datasets },
    options: {
      responsive: true,
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { position: 'top', labels: { font: { size: 12 }, boxWidth: 12 } } },
      scales: {
        x: { title: { display: true, text: 'Dia do mês', font: { size: 11 } }, grid: { color: '#f1f5f9' } },
        y: { title: { display: true, text: 'Qtd', font: { size: 11 } }, beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
      },
    },
  });
}

function renderGraficoHora(porHora, cat, chartAtual, canvasId, setChart) {
  const labels = Array.from({length: 24}, (_, h) => `${String(h).padStart(2,'0')}h`);
  const data   = Array.from({length: 24}, (_, h) => porHora[h]?.[cat] ?? 0);

  if (chartAtual) chartAtual.destroy();
  const chart = new Chart(document.getElementById(canvasId), {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: cat,
        data,
        backgroundColor: CORES[cat].fundo,
        borderColor: CORES[cat].borda,
        borderWidth: 1.5,
        borderRadius: 4,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false }, ticks: { font: { size: 10 } } },
        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } }, grid: { color: '#f1f5f9' } },
      },
    },
  });
  setChart(chart);
}
</script>

</body>
</html>