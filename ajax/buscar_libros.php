<?php
require_once __DIR__ . '/../config/database.php';
$q = $_GET['q'] ?? '';
$sql = "SELECT l.id, l.titulo, l.isbn, CONCAT(a.nombre,' ',a.apellido) as autor FROM libros l LEFT JOIN autores a ON l.autor_id=a.id WHERE l.deleted_at IS NULL AND (l.titulo LIKE :q OR l.isbn LIKE :q OR a.nombre LIKE :q OR a.apellido LIKE :q) LIMIT 20";
$stmt = $pdo->prepare($sql);
$stmt->execute([':q'=>"%$q%"]);
echo json_encode($stmt->fetchAll());
