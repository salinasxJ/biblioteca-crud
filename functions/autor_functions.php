<?php
// functions/autor_functions.php
require_once __DIR__ . '/../config/database.php';
function get_authors($q='',$limit=50) {
    global $pdo;
    $sql = "SELECT * FROM autores WHERE deleted_at IS NULL";
    if ($q) $sql .= " AND (nombre LIKE :q OR apellido LIKE :q OR nacionalidad LIKE :q)";
    $sql .= " ORDER BY apellido LIMIT :lim";
    $stmt = $pdo->prepare($sql);
    if ($q) $stmt->bindValue(':q', "%$q%");
    $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
function get_author($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM autores WHERE id=:id AND deleted_at IS NULL");
    $stmt->execute([':id'=>$id]);
    return $stmt->fetch();
}
function soft_delete_author($id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE autores SET deleted_at = NOW() WHERE id=:id");
    return $stmt->execute([':id'=>$id]);
}
?>
