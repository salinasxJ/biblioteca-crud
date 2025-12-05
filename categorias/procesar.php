<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $nombre = trim($_POST['nombre']);

    $stmt = $pdo->prepare("INSERT INTO categorias (nombre) VALUES (:n)");
    $stmt->execute([':n' => $nombre]);

    flash('Categoría creada con éxito', 'success');
    header('Location: index.php');
    exit;
}

if ($action === 'update') {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);

    $stmt = $pdo->prepare("UPDATE categorias SET nombre=:n WHERE id=:id");
    $stmt->execute([':n' => $nombre, ':id' => $id]);

    flash('Categoría actualizada', 'success');
    header('Location: index.php');
    exit;
}
