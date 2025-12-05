<?php
require_once __DIR__ . '/../config/database.php';
$q = $_GET['q'] ?? '';
$sql = "SELECT id, CONCAT(nombre,' ',apellido) as text FROM autores WHERE deleted_at IS NULL AND CONCAT(nombre,' ',apellido) LIKE :q LIMIT 15";
$stmt = $pdo->prepare($sql);
$stmt->execute([':q'=>"%$q%"]);
echo json_encode($stmt->fetchAll());
