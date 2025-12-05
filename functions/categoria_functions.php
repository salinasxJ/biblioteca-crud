<?php
require_once __DIR__ . '/../config/database.php';

function get_categories($q = '', $limit = 100) {
    global $pdo;

    if ($q) {
        $stmt = $pdo->prepare("SELECT * FROM categorias 
                               WHERE deleted_at IS NULL 
                               AND nombre LIKE ? 
                               LIMIT ?");
        $stmt->execute(["%$q%", $limit]);
    } else {
        $stmt = $pdo->query("SELECT * FROM categorias 
                             WHERE deleted_at IS NULL 
                             ORDER BY id DESC 
                             LIMIT $limit");
    }
    return $stmt->fetchAll();
}

function get_category($id) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id=? AND deleted_at IS NULL");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
