<?php
require_once __DIR__ . '/backend/utils/auth.php';
exigirAutenticacao();
$usuario = usuarioAtual();
if (($usuario['tipo'] ?? '') !== 'admin') {
    header('Location: /HOTELARIA/pagina.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastros | Agenda Escolar</title>
  <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@800,700,500,400&f[]=satoshi@700,500,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/HOTELARIA/assets/css/app.css">
</head>
<body>
<div class="app page">
  <header>
    <div class="logo">
      <div class="logo-icon">⚙️</div>
      <div>
        <div class="logo-text">Cadastros Administrativos</div>
        <div class="logo-sub">instrutores, turmas, salas e cidades</div>
      </div>
    </div>
    <div class="header-actions">
      <a class="btn btn-ghost" href="/HOTELARIA/pagina.php">Voltar agenda</a>
      <a class="btn btn-ghost" href="/HOTELARIA/backend/auth/logout.php">Sair</a>
    </div>
  </header>

  <aside>
    <div class="sidebar-section">
      <h3>Regras</h3>
      <div class="tips-list">
        <div class="tip">Cadastros alimentam os combos da agenda.</div>
        <div class="tip">Apenas usuário admin pode editar nesta tela.</div>
        <div class="tip">Instrutor inativo não aparece no agendamento.</div>
      </div>
    </div>
  </aside>

  <main>
    <div class="grid-2">
      <section class="panel">
        <h3 style="margin-bottom:12px;">Cidade</h3>
        <form id="formCidade" class="form-grid">
          <input type="hidden" name="id">
          <div class="form-group"><label>Nome</label><input name="nome" required></div>
          <div class="form-group"><label>UF</label><input name="uf" maxlength="2" required></div>
          <div class="form-group full"><button class="btn btn-primary" type="submit">Salvar cidade</button></div>
        </form>
        <div class="table-wrap"><table id="tbCidades"></table></div>
      </section>

      <section class="panel">
        <h3 style="margin-bottom:12px;">Instrutor</h3>
        <form id="formInstrutor" class="form-grid">
          <input type="hidden" name="id">
          <div class="form-group"><label>Nome</label><input name="nome" required></div>
          <div class="form-group"><label>E-mail</label><input name="email" type="email" required></div>
          <div class="form-group"><label>Telefone</label><input name="telefone"></div>
          <div class="form-group"><label>Cidade</label><select name="cidade_id" data-cidade-select></select></div>
          <div class="form-group"><label>Ativo</label><select name="ativo"><option value="1">Sim</option><option value="0">Não</option></select></div>
          <div class="form-group full"><button class="btn btn-primary" type="submit">Salvar instrutor</button></div>
        </form>
        <div class="table-wrap"><table id="tbInstrutores"></table></div>
      </section>

      <section class="panel">
        <h3 style="margin-bottom:12px;">Turma</h3>
        <form id="formTurma" class="form-grid">
          <input type="hidden" name="id">
          <div class="form-group"><label>Nome</label><input name="nome" required></div>
          <div class="form-group"><label>Curso</label><input name="curso" required></div>
          <div class="form-group"><label>Cidade</label><select name="cidade_id" data-cidade-select></select></div>
          <div class="form-group"><label>Carga semanal (h)</label><input name="carga_horaria_semanal" type="number" min="0" value="0"></div>
          <div class="form-group full"><button class="btn btn-primary" type="submit">Salvar turma</button></div>
        </form>
        <div class="table-wrap"><table id="tbTurmas"></table></div>
      </section>

      <section class="panel">
        <h3 style="margin-bottom:12px;">Sala/Lab</h3>
        <form id="formSala" class="form-grid">
          <input type="hidden" name="id">
          <div class="form-group"><label>Nome</label><input name="nome" required></div>
          <div class="form-group"><label>Tipo</label><input name="tipo" value="Sala"></div>
          <div class="form-group"><label>Capacidade</label><input name="capacidade" type="number" min="0" value="0"></div>
          <div class="form-group"><label>Ativo</label><select name="ativo"><option value="1">Sim</option><option value="0">Não</option></select></div>
          <div class="form-group full"><button class="btn btn-primary" type="submit">Salvar sala</button></div>
        </form>
        <div class="table-wrap"><table id="tbSalas"></table></div>
      </section>
    </div>
  </main>
</div>

<div class="toast" id="toast"><span id="toastMsg"></span></div>
<script src="/HOTELARIA/assets/js/cadastros.js"></script>
</body>
</html>
