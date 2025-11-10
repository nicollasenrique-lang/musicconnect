<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$user = current_user($pdo);

// Create proposal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_proposal'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date_event = $_POST['date_event'];
    $stmt = $pdo->prepare('INSERT INTO proposals (user_id,title,description,date_event,created_at) VALUES (?,?,?,?,NOW())');
    $stmt->execute([$user['id'],$title,$desc,$date_event]);
    header('Location: /pages/proposals.php');
    exit;
}

// list
$stmt = $pdo->prepare('SELECT p.*, u.name FROM proposals p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC');
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Propostas - Music Connect</title><link rel="stylesheet" href="../css/style.css"></head>
<body class="dark">
  <div class="container">
    <h2>Propostas</h2>
    <div class="panel">
      <form method="post">
        <div class="form-field"><label class="small">Título</label><input name="title" required></div>
        <div class="form-field"><label class="small">Data do Evento</label><input name="date_event" type="date" required></div>
        <div class="form-field"><label class="small">Descrição</label><textarea name="description" rows="4"></textarea></div>
        <button class="btn-yellow" type="submit" name="create_proposal">Criar Proposta</button>
      </form>
    </div>

    <h3 style="margin-top:20px">Todas Propostas</h3>
    <div class="card-list">
      <?php foreach($rows as $r): ?>
        <div class="card-item">
          <strong><?php echo htmlspecialchars($r['title']); ?></strong>
          <div class="small">Por <?php echo htmlspecialchars($r['name']); ?> • <?php echo htmlspecialchars($r['date_event']); ?></div>
          <p class="small"><?php echo htmlspecialchars(substr($r['description'],0,200)); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
