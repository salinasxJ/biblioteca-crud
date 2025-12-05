<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("UPDATE prestamos SET deleted_at=NOW() WHERE id=:id")->execute([':id'=>$id]);
    flash('Préstamo eliminado (soft)'); 
}
header('Location:index.php');
