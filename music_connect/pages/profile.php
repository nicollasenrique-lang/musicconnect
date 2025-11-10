<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$user = current_user($pdo);
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Perfil - Music Connect</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="dark">
  <div class="container">
    <h2>Meu Perfil</h2>
    <div class="panel">
      <p><strong>Nome:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>Perfil:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
      <p class="small">Aqui você poderá editar dados, ver contratos, avaliações e agenda (em versões futuras mais completas).</p>
    </div>
  </div>
</body>
</html>
