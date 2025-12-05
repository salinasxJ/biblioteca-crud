<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/autor_functions.php';
require_once __DIR__ . '/../functions/libro_functions.php';
$id = intval($_GET['id'] ?? 0);
$autor = get_author($id);
if (!$autor) { flash('Autor no encontrado','danger'); header('Location:index.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM libros WHERE autor_id=:id AND deleted_at IS NULL");
$stmt->execute([':id'=>$id]);
$libros = $stmt->fetchAll();
?>
<div class="row">
  <div class="col-md-4">
    <img src="<?= $autor['foto_url'] ?: BASE_URL.'/assets/images/default-author.png' ?>" class="img-fluid rounded">
  </div>
  <div class="col-md-8">
    <h2><?= htmlspecialchars($autor['nombre'].' '.$autor['apellido']) ?></h2>
    <p><strong>Nacionalidad:</strong> <?= htmlspecialchars($autor['nacionalidad']) ?></p>
    <p><strong>Nacimiento:</strong> <?= $autor['fecha_nacimiento'] ?></p>
    <div><strong>Biografía:</strong><p><?= nl2br(htmlspecialchars($autor['biografia'])) ?></p></div>
    <hr>
    <h4>Libros del autor</h4>
    <ul>
      <?php foreach($libros as $l): ?>
        <li><a href="<?= BASE_URL ?>/libros/ver.php?id=<?= $l['id'] ?>"><?= htmlspecialchars($l['titulo']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
