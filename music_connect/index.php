<?php
// Simple landing that redirects to login if not logged in
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Music Connect - Home</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="dark">
  <header class="topbar">
    <div class="brand">Music <span>Connect</span></div>
    <nav>
      <a href="pages/login.php">Entrar</a>
      <a href="pages/register.php">Registrar</a>
    </nav>
  </header>

  <main class="hero">
    <section class="intro">
      <h1>Conecte talentos. Amplifique sons.</h1>
      <p>Rede social para músicos e contratantes — crie ofertas, aceite propostas e gerencie sua agenda.</p>
      <div class="cta">
        <a class="btn" href="pages/register.php">Começar</a>
        <a class="btn ghost" href="pages/login.php">Entrar</a>
      </div>
    </section>

    <aside class="features">
      <div class="card">Cadastro de Artistas e Contratantes</div>
      <div class="card">Criação e envio de propostas</div>
      <div class="card">Avaliações e agenda integrada</div>
      <div class="card">Painel administrador</div>
    </aside>
  </main>

  <footer class="footer">© Music Connect - Projeto para VS Code (local)</footer>
  <script src="js/app.js"></script>
</body>
</html>
