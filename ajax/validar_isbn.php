<?php
require_once __DIR__ . '/../config/database.php';
$isbn = preg_replace('/[^0-9Xx]/','', $_GET['isbn'] ?? '');
function valid_isbn($isbn) {
    $len = strlen($isbn);
    if ($len == 10) return preg_match('/^\d{9}[\dXx]$/', $isbn);
    if ($len == 13) return preg_match('/^\d{13}$/', $isbn);
    return false;
}
echo json_encode(['valid'=>valid_isbn($isbn)]);
