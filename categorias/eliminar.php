<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['id'])) {
    die("ID no encontrado.");
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("UPDATE categorias SET deleted_at = NOW() WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
