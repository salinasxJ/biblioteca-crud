<?php
require_once __DIR__ . '/../config/database.php';
$res = [];
$res['total_autores'] = $pdo->query("SELECT COUNT(*) FROM autores WHERE deleted_at IS NULL")->fetchColumn();
$res['total_categorias'] = $pdo->query("SELECT COUNT(*) FROM categorias WHERE deleted_at IS NULL")->fetchColumn();
$res['total_libros'] = $pdo->query("SELECT COUNT(*) FROM libros WHERE deleted_at IS NULL")->fetchColumn();
$res['prestamos_activos'] = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE estado='activo' AND deleted_at IS NULL")->fetchColumn();
echo json_encode($res);
