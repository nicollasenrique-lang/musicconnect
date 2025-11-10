<?php
require_once __DIR__ . '/../includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $role = $_POST['role'] ?? 'artist';
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
    $stmt->execute([$name,$email,$password,$role]);
    header('Location: ./login.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Registrar - Music Connect</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="dark">
  <div class="container">
    <h2>Registrar</h2>
    <div class="panel">
      <form method="post">
        <div class="form-field"><label class="small">Nome</label><input name="name" required></div>
        <div class="form-field"><label class="small">Email</label><input name="email" type="email" required></div>
        <div class="form-field"><label class="small">Senha</label><input name="password" type="password" required></div>
        <div class="form-field"><label class="small">Perfil</label>
          <select name="role"><option value="artist">Artista</option><option value="contractor">Contratante</option></select>
        </div>
        <button class="btn-yellow" type="submit">Registrar</button>
      </form>
    </div>
  </div>
</body>
</html>
