<?php
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Crear Autor</h2>
<form action="procesar.php" method="post" enctype="multipart/form-data" class="validate">
  <input type="hidden" name="action" value="create">
  <div class="mb-3">
    <label class="form-label">Nombre *</label>
    <input type="text" name="nombre" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Apellido *</label>
    <input type="text" name="apellido" class="form-control" required>
  </div>
  <div class="mb-3"><label class="form-label">Nacionalidad</label><input type="text" name="nacionalidad" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Fecha de nacimiento</label><input type="date" name="fecha_nacimiento" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Biografía</label><textarea name="biografia" class="form-control"></textarea></div>
  <div class="mb-3"><label class="form-label">Foto</label><input type="file" name="foto" accept="image/*" class="form-control"></div>
  <button class="btn btn-success">Guardar</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
