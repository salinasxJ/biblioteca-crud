<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/functions/libro_functions.php';
require_once __DIR__ . '/functions/autor_functions.php';
require_once __DIR__ . '/functions/categoria_functions.php';
$total_autores = $pdo->query("SELECT COUNT(*) FROM autores WHERE deleted_at IS NULL")->fetchColumn();
$total_categorias = $pdo->query("SELECT COUNT(*) FROM categorias WHERE deleted_at IS NULL")->fetchColumn();
$total_libros = $pdo->query("SELECT COUNT(*) FROM libros WHERE deleted_at IS NULL")->fetchColumn();
$prestamos_activos = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE estado='activo' AND deleted_at IS NULL")->fetchColumn();
$recientes = $pdo->query("SELECT * FROM libros WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT 6")->fetchAll();
?>
<div class="row g-3">
  <div class="col-md-3">
    <div class="card p-3"><small>Autores</small><h3><?= $total_autores ?></h3></div>
  </div>
  <div class="col-md-3">
    <div class="card p-3"><small>Categorías</small><h3><?= $total_categorias ?></h3></div>
  </div>
  <div class="col-md-3">
    <div class="card p-3"><small>Libros</small><h3><?= $total_libros ?></h3></div>
  </div>
  <div class="col-md-3">
    <div class="card p-3"><small>Préstamos activos</small><h3><?= $prestamos_activos ?></h3></div>
  </div>
</div>

<h4 class="mt-4">Libros recientes</h4>
<div class="row row-cols-1 row-cols-md-3 g-3">
  <?php foreach($recientes as $r): ?>
  <div class="col">
    <div class="card">
      <img src="<?= $r['portada_url'] ?: BASE_URL . '/assets/images/default-book.png' ?>" class="card-img-top" style="height:180px;object-fit:cover;">
      <div class="card-body">
        <h6 class="card-title"><?= htmlspecialchars($r['titulo']) ?></h6>
        <small class="text-muted"><?= htmlspecialchars($r['isbn']) ?></small>
        <div class="mt-2"><a href="<?= BASE_URL ?>/libros/ver.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Ver</a></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
