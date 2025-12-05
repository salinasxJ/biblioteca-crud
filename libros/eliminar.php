<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("UPDATE libros SET deleted_at=NOW() WHERE id=:id")->execute([':id'=>$id]);
    flash('Libro eliminado (soft delete)','success');
}
header('Location:index.php'); exit;
