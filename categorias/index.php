<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/categoria_functions.php';

$q = $_GET['q'] ?? '';
$categorias = get_categories($q, 100);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Categorías</h2>
  <a class="btn btn-success" href="crear.php">+ Nueva categoría</a>
</div>

<form class="mb-3">
  <div class="input-group">
    <input type="text" name="q" class="form-control form-control-sm" placeholder="Buscar..." value="<?= htmlspecialchars($q) ?>">
    <button class="btn btn-outline-secondary">Buscar</button>
  </div>
</form>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Categoría</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($categorias as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['nombre']) ?></td>
        <td>
          <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
          <a href="eliminar.php?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm" data-confirm="¿Eliminar categoría?">
            Eliminar
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
