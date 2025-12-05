<?php
function valid_isbn($isbn) {
    $isbn = preg_replace('/[^0-9Xx]/','', $isbn);
    $len = strlen($isbn);
    if ($len == 10) return preg_match('/^\d{9}[\dXx]$/', $isbn);
    if ($len == 13) return preg_match('/^\d{13}$/', $isbn);
    return false;
}
?>
