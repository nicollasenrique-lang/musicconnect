<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$user = current_user($pdo);

// basic fetch of proposals and recommendations
$stm = $pdo->prepare('SELECT p.*, u.name as author_name FROM proposals p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC LIMIT 6');
$stm->execute();
$proposals = $stm->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Dashboard - Music Connect</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="dark">
  <header class="header-bar">
    <div>Music <span>Connect</span></div>
    <div>
      Olá, <?php echo htmlspecialchars($user['name']); ?> |
      <a href="/pages/profile.php">Meu Perfil</a> |
      <a href="/pages/proposals.php">Propostas</a> |
      <a href="/pages/login.php?logout=1">Sair</a>
    </div>
  </header>
  <main class="container">
    <h2>Recomendações</h2>
    <div class="card-list">
      <?php foreach($proposals as $p): ?>
        <div class="card-item">
          <strong><?php echo htmlspecialchars($p['title']); ?></strong>
          <div class="small">Por <?php echo htmlspecialchars($p['author_name']); ?> • <?php echo htmlspecialchars($p['date_event']); ?></div>
          <p class="small"><?php echo htmlspecialchars(substr($p['description'],0,180)); ?></p>
          <div><a class="btn ghost" href="/pages/proposals.php?view=<?php echo $p['id']; ?>">Ver oferta</a></div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
