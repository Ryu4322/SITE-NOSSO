<?php
require_once __DIR__ . '/backend/utils/auth.php';
exigirAutenticacao();
$usuario = usuarioAtual();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agenda de Aulas</title>
  <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@800,700,500,400&f[]=satoshi@700,500,400&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/HOTELARIA/assets/css/app.css">
</head>
<body>
<div class="app page">

  <header>
    <div class="logo">
      <div class="logo-icon">📅</div>
      <div>
        <div class="logo-text">Agenda Escolar</div>
        <div class="logo-sub">Cadastro de aulas</div>
      </div>
    </div>
    <div class="header-actions">
      <?php if (($usuario['tipo'] ?? '') === 'admin'): ?>
        <a class="btn btn-ghost" href="/HOTELARIA/cadastros.php">Cadastros</a>
      <?php endif; ?>
      <button class="btn btn-ghost" id="btnHoje">Hoje</button>
      <button class="btn btn-primary" id="btnNovaAula">Nova aula</button>
      <a class="btn btn-ghost" href="/HOTELARIA/backend/auth/logout.php">Sair</a>
    </div>
  </header>

  <aside>
    <div class="sidebar-section">
      <h3>Resumo</h3>
      <div class="stat-cards">
        <div class="stat-card">
          <div class="stat-icon purple">📚</div>
          <div>
            <div class="stat-value" id="totalAulas">0</div>
            <div class="stat-label">aulas cadastradas</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green">⏱️</div>
          <div>
            <div class="stat-value" id="totalHoras">0h</div>
            <div class="stat-label">carga semanal</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber">👤</div>
          <div>
            <div class="stat-value"><?= htmlspecialchars($usuario['nome']) ?></div>
            <div class="stat-label">usuário logado</div>
          </div>
        </div>
      </div>
    </div>

    <div class="sidebar-section">
      <h3>Legenda</h3>
      <div class="legend-list">
        <div class="legend-item"><span class="legend-dot" style="background:#6c63ff"></span> Teórica</div>
        <div class="legend-item"><span class="legend-dot" style="background:#43d98e"></span> Prática</div>
        <div class="legend-item"><span class="legend-dot" style="background:#ffbe3d"></span> Online</div>
        <div class="legend-item"><span class="legend-dot" style="background:#ff6b6b"></span> Conflito</div>
      </div>
    </div>

    <div class="sidebar-section">
      <h3>Dicas</h3>
      <div class="tips-list">
        <div class="tip">Clique em um horário para criar aula.</div>
        <div class="tip">Arraste eventos para reagendar rapidamente.</div>
        <div class="tip">Não é permitido trocar instrutor em aula já criada.</div>
      </div>
    </div>
  </aside>

  <main>
    <div class="calendar-card">
      <div id="calendar"></div>
    </div>
  </main>

</div>

<div class="modal-backdrop" id="modalBackdrop">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="modal-header">
      <div>
        <div class="modal-title" id="modalTitle">Cadastrar aula</div>
        <div class="modal-subtitle">Preencha os dados para lançar no calendário.</div>
      </div>
      <button class="btn-close" id="btnClose" aria-label="Fechar">✕</button>
    </div>

    <div class="form-grid">
      <input type="hidden" id="eventId">

      <div class="form-group">
        <label for="turma">Turma</label>
        <select id="turma" required></select>
      </div>

      <div class="form-group">
        <label for="instrutor">Instrutor</label>
        <select id="instrutor" required></select>
      </div>

      <div class="form-group">
        <label for="inicio">Início</label>
        <input type="datetime-local" id="inicio" required>
      </div>

      <div class="form-group">
        <label for="fim">Término</label>
        <input type="datetime-local" id="fim" required>
      </div>

      <div class="form-group">
        <label for="sala">Sala / Laboratório</label>
        <select id="sala"></select>
      </div>

      <div class="form-group">
        <label>Tipo de aula</label>
        <div class="tipo-selector">
          <div class="tipo-chip active-teorica" data-tipo="Teórica">Teórica</div>
          <div class="tipo-chip" data-tipo="Prática">Prática</div>
          <div class="tipo-chip" data-tipo="Online">Online</div>
        </div>
        <input type="hidden" id="tipo" value="Teórica">
      </div>

      <div class="form-group full">
        <label for="observacao">Observação</label>
        <input type="text" id="observacao" placeholder="Ex: revisão de projeto e pendências da turma">
      </div>
    </div>

    <div class="modal-footer">
      <button class="btn-danger hidden" id="btnExcluir">Excluir aula</button>
      <div>
        <button class="btn btn-ghost" id="btnCancelar">Cancelar</button>
        <button class="btn btn-primary" id="btnSalvar">Salvar aula</button>
      </div>
    </div>
  </div>
</div>

<div class="toast" id="toast"><span id="toastMsg">Aula salva com sucesso!</span></div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
  window.APP_USER = {
    id: <?= (int)$usuario['id'] ?>,
    tipo: <?= json_encode($usuario['tipo']) ?>
  };
</script>
<script src="/HOTELARIA/assets/js/agendamento.js"></script>
</body>
</html>
