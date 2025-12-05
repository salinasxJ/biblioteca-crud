<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/autor_functions.php';

$q = $_GET['q'] ?? '';
$autores = get_authors($q, 100);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Autores</h2>
  <a class="btn btn-success" href="crear.php">+ Nuevo autor</a>
</div>

<form class="mb-3">
  <div class="input-group">
    <input type="text" name="q" class="form-control form-control-sm" placeholder="Buscar..." value="<?= htmlspecialchars($q) ?>">
    <button class="btn btn-outline-secondary">Buscar</button>
  </div>
</form>

<div class="row">
  <?php foreach($autores as $a): ?>
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="row g-0">
        <div class="col-4">
          <img src="<?= $a['foto_url'] ?: BASE_URL . '/assets/images/default-author.png' ?>" class="img-fluid rounded-start" style="height:100%;object-fit:cover;">
        </div>
        <div class="col-8">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($a['nombre'].' '.$a['apellido']) ?></h5>
            <p class="card-text small"><?= htmlspecialchars($a['nacionalidad']) ?> · <?= $a['fecha_nacimiento'] ?></p>
            <a href="ver.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-primary">Ver</a>
            <a href="editar.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
            <a href="eliminar.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar autor? (Soft delete)">Eliminar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
