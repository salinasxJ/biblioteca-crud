<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../functions/autor_functions.php';
$id = intval($_GET['id'] ?? 0);
if ($id) {
    soft_delete_author($id);
    flash('Autor eliminado (soft delete)','success');
}
header('Location: index.php'); exit;
