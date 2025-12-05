<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/libro_functions.php';
require_once __DIR__ . '/../functions/categoria_functions.php';

$q = $_GET['q'] ?? '';
$filters = [];
if (!empty($_GET['categoria'])) $filters['categoria'] = intval($_GET['categoria']);
if (!empty($_GET['estado'])) $filters['estado'] = $_GET['estado'];
$libros = get_books($q,$filters,200);
$categorias = get_categories();
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Libros</h2>
  <a class="btn btn-success" href="crear.php">+ Nuevo libro</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-auto"><input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control form-control-sm" placeholder="Buscar título, ISBN, autor"></div>
  <div class="col-auto">
    <select name="categoria" class="form-select form-select-sm">
      <option value="">Todas las categorías</option>
      <?php foreach($categorias as $c): ?><option value="<?= $c['id'] ?>" <?= (isset($filters['categoria']) && $filters['categoria']==$c['id']) ? 'selected':'' ?>><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <select name="estado" class="form-select form-select-sm">
      <option value="">Todos estados</option>
      <option value="nuevo" <?= (isset($filters['estado'])&&$filters['estado']=='nuevo')?'selected':'' ?>>Nuevo</option>
      <option value="usado" <?= (isset($filters['estado'])&&$filters['estado']=='usado')?'selected':'' ?>>Usado</option>
      <option value="dañado" <?= (isset($filters['estado'])&&$filters['estado']=='dañado')?'selected':'' ?>>Dañado</option>
    </select>
  </div>
  <div class="col-auto"><button class="btn btn-sm btn-outline-secondary">Filtrar</button></div>
</form>

<div class="row row-cols-1 row-cols-md-3 g-3">
  <?php foreach($libros as $l): ?>
  <div class="col">
    <div class="card h-100">
      <img src="<?= $l['portada_url'] ?: BASE_URL.'/assets/images/default-book.png' ?>" class="card-img-top" style="height:200px;object-fit:cover;">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($l['titulo']) ?></h5>
        <p class="card-text small"><?= htmlspecialchars($l['autor'] ?: '—') ?> · <?= htmlspecialchars($l['isbn']) ?></p>
        <p>
          <span class="badge bg-secondary"><?= htmlspecialchars($l['categoria'] ?: 'Sin categoría') ?></span>
          <span class="badge bg-info"><?= htmlspecialchars($l['estado']) ?></span>
        </p>
      </div>
      <div class="card-footer d-flex justify-content-between">
        <a class="btn btn-sm btn-primary" href="ver.php?id=<?= $l['id'] ?>">Ver</a>
        <div>
          <a class="btn btn-sm btn-warning" href="editar.php?id=<?= $l['id'] ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="eliminar.php?id=<?= $l['id'] ?>" data-confirm="¿Eliminar libro? (soft delete)">Eliminar</a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
