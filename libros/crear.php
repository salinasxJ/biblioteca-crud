<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/autor_functions.php';
require_once __DIR__ . '/../functions/categoria_functions.php';

$autores = get_authors('',100);
$categorias = get_categories();
?>
<h2>Crear libro</h2>
<form action="procesar.php" method="post" enctype="multipart/form-data" class="validate">
  <input type="hidden" name="action" value="create">
  <div class="row">
    <div class="col-md-8">
      <div class="mb-3"><label class="form-label">Título *</label><input required name="titulo" class="form-control"></div>
      <div class="mb-3"><label class="form-label">ISBN</label><input name="isbn" class="form-control"></div>
      <div class="mb-3"><label class="form-label">Autor</label>
        <select name="autor_id" class="form-select">
          <option value="">-- Seleccionar autor --</option>
          <?php foreach($autores as $a): ?><option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre'].' '.$a['apellido']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control"></textarea></div>
    </div>
    <div class="col-md-4">
      <div class="mb-3"><label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-select">
          <option value="">-- Seleccionar categoría --</option>
          <?php foreach($categorias as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Portada</label><input type="file" name="portada" accept="image/*" class="form-control"></div>
      <div class="mb-3"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" value="1"></div>
      <div class="mb-3"><label class="form-label">Estado</label>
        <select name="estado" class="form-select"><option value="nuevo">Nuevo</option><option value="usado">Usado</option><option value="dañado">Dañado</option></select>
      </div>
      <button class="btn btn-success">Guardar libro</button>
    </div>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
