<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, l.titulo FROM prestamos p JOIN libros l ON p.libro_id=l.id WHERE p.id=:id");
$stmt->execute([':id'=>$id]);
$p = $stmt->fetch();
if (!$p) { flash('Préstamo no encontrado','danger'); header('Location:index.php'); exit; }
?>
<h2>Marcar devolución</h2>
<p>Libro: <?= htmlspecialchars($p['titulo']) ?></p>
<form action="procesar.php" method="post">
  <input type="hidden" name="action" value="devolver">
  <input type="hidden" name="id" value="<?= $p['id'] ?>">
  <button class="btn btn-primary">Confirmar devolución</button>
  <a class="btn btn-secondary" href="index.php">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
