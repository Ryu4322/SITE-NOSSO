<?php
require_once __DIR__ . '/backend/utils/auth.php';
iniciarSessaoSegura();
if (usuarioAutenticado()) {
    header('Location: /HOTELARIA/pagina.php');
    exit;
}
$erro = isset($_GET['erro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Agenda Escolar</title>
  <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@800,700,500,400&f[]=satoshi@700,500,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/HOTELARIA/assets/css/app.css">
</head>
<body>
  <div class="login-wrap">
    <div class="login-card">
      <div class="logo" style="margin-bottom:20px;">
        <div class="logo-icon">📅</div>
        <div>
          <div class="logo-text">Agenda Escolar</div>
          <div class="logo-sub">acesso do instrutor/admin</div>
        </div>
      </div>

      <h1>Entrar</h1>
      <p>Use seu e-mail e senha para acessar o agendamento de aulas.</p>

      <form action="/HOTELARIA/backend/auth/login.php" method="post">
        <div class="form-group">
          <label for="email">E-mail</label>
          <input id="email" name="email" type="email" required>
        </div>

        <div class="form-group" style="margin-top: 12px;">
          <label for="senha">Senha</label>
          <input id="senha" name="senha" type="password" required>
        </div>

        <div class="login-actions">
          <button class="btn btn-primary" type="submit">Acessar sistema</button>
        </div>
      </form>

      <?php if ($erro): ?>
        <div class="login-error">Credenciais inválidas. Confira e tente novamente.</div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
