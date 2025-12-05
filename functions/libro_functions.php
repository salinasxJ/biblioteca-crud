<?php
require_once __DIR__ . '/../config/database.php';
function get_books($q='',$filters=[],$limit=100){
    global $pdo;
    $sql = "SELECT l.*, CONCAT(a.nombre,' ',a.apellido) as autor, c.nombre as categoria FROM libros l LEFT JOIN autores a ON l.autor_id=a.id LEFT JOIN categorias c ON l.categoria_id=c.id WHERE l.deleted_at IS NULL";
    if ($q) $sql .= " AND (l.titulo LIKE :q OR l.isbn LIKE :q OR a.nombre LIKE :q)";
    if (!empty($filters['categoria'])) $sql .= " AND l.categoria_id = :categoria";
    if (!empty($filters['estado'])) $sql .= " AND l.estado = :estado";
    $sql .= " ORDER BY l.titulo LIMIT :lim";
    $stmt = $pdo->prepare($sql);
    if ($q) $stmt->bindValue(':q', "%$q%");
    if (!empty($filters['categoria'])) $stmt->bindValue(':categoria', $filters['categoria'], PDO::PARAM_INT);
    if (!empty($filters['estado'])) $stmt->bindValue(':estado', $filters['estado']);
    $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
function get_book($id){ global $pdo; $stmt = $pdo->prepare("SELECT * FROM libros WHERE id=:id AND deleted_at IS NULL"); $stmt->execute([':id'=>$id]); return $stmt->fetch(); }
function soft_delete_book($id){ global $pdo; return $pdo->prepare("UPDATE libros SET deleted_at=NOW() WHERE id=:id")->execute([':id'=>$id]); }
function adjust_stock($libro_id, $delta){ global $pdo; return $pdo->prepare("UPDATE libros SET stock = stock + :d WHERE id=:id")->execute([':d'=>$delta,':id'=>$libro_id]); }
?>
