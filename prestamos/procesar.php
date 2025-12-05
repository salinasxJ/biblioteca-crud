<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../functions/prestamo_functions.php';

$action = $_POST['action'] ?? '';
if ($action === 'create') {
    $data = [
        'libro_id'=>intval($_POST['libro_id']),
        'nombre'=>sanitize($_POST['nombre']),
        'email'=>sanitize($_POST['email']),
        'fecha_prestamo'=>$_POST['fecha_prestamo'],
        'fecha_devolucion_esperada'=>$_POST['fecha_devolucion_esperada'],
        'notas'=>sanitize($_POST['notas'] ?? null)
    ];
    // validar stock
    $stmt = $pdo->prepare("SELECT stock FROM libros WHERE id=:id AND deleted_at IS NULL");
    $stmt->execute([':id'=>$data['libro_id']]);
    $stock = $stmt->fetchColumn();
    if ($stock <= 0) { flash('Libro sin stock','danger'); header('Location: crear.php'); exit; }
    create_prestamo($data);
    flash('Préstamo registrado','success'); header('Location: index.php'); exit;
}

if ($action === 'devolver') {
    $id = intval($_POST['id']);
    mark_returned($id);
    flash('Préstamo marcado como devuelto','success'); header('Location: index.php'); exit;
}
