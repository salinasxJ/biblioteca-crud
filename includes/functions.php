<?php
// includes/functions.php
if (!session_id()) session_start();

function flash($msg, $type='info') {
    $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type];
}
function show_flash() {
    if (!session_id()) session_start();
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo "<div class='alert alert-{$f['type']} alert-dismissible fade show' role='alert'>
                {$f['msg']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash']);
    }
}
function sanitize($s) {
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}
?>
