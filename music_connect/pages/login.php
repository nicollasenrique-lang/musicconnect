<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pw = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id,password,role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pw, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: ./dashboard.php');
        exit;
    } else {
        $error = 'Credenciais inválidas';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Entrar - Music Connect</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="dark">
  <div class="container">
    <h2>Entrar</h2>
    <?php if(!empty($error)) echo '<div class="panel small" style="background:#2b0f0f;color:#ffb3b3">'.$error.'</div>'; ?>
    <div class="panel">
      <form method="post">
        <div class="form-field"><label class="small">Email</label><input name="email" type="email" required></div>
        <div class="form-field"><label class="small">Senha</label><input name="password" type="password" required></div>
        <button class="btn-yellow" type="submit">Entrar</button>
      </form>
    </div>
  </div>
</body>
</html>
