<?php
require_once __DIR__ . '/../includes/header.php';
$stmt = $pdo->query("SELECT p.*, l.titulo FROM prestamos p JOIN libros l ON p.libro_id=l.id WHERE p.deleted_at IS NULL ORDER BY p.created_at DESC");
$prestamos = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between">
  <h2>Préstamos</h2>
  <a class="btn btn-success" href="crear.php">Registrar préstamo</a>
</div>
<table class="table table-striped mt-3">
  <thead><tr><th>Libro</th><th>Prestamista</th><th>Prestamo</th><th>Devolución esperada</th><th>Estado</th><th>Acciones</th></tr></thead>
  <tbody>
    <?php foreach($prestamos as $p): ?>
    <tr>
      <td><?= htmlspecialchars($p['titulo']) ?></td>
      <td><?= htmlspecialchars($p['nombre_prestamista'].' ('.$p['email_prestamista'].')') ?></td>
      <td><?= $p['fecha_prestamo'] ?></td>
      <td><?= $p['fecha_devolucion_esperada'] ?></td>
      <td><?= $p['estado'] ?></td>
      <td>
        <?php if ($p['estado']=='activo'): ?>
          <a class="btn btn-sm btn-primary" href="devolver.php?id=<?= $p['id'] ?>">Marcar como devuelto</a>
        <?php endif; ?>
        <a class="btn btn-sm btn-danger" href="eliminar.php?id=<?= $p['id'] ?>" data-confirm="¿Eliminar préstamo?">Eliminar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
