<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user($pdo);
if ($user['role'] !== 'admin') {
    echo 'Acesso negado. Necessário conta admin.';
    exit;
}
$users = $pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Admin - Music Connect</title><link rel="stylesheet" href="css/style.css"></head>
<body class="dark">
  <div class="container">
    <h2>Painel Administrador</h2>
    <div class="panel">
      <h3>Usuários</h3>
      <div class="card-list">
        <?php foreach($users as $u): ?>
          <div class="card-item">
            <?php echo htmlspecialchars($u['name']); ?> — <?php echo htmlspecialchars($u['email']); ?> (<?php echo htmlspecialchars($u['role']); ?>)
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</body>
</html>
