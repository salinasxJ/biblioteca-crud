<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../functions/validacion_functions.php';

$action = $_POST['action'] ?? '';
if ($action === 'create') {
    $titulo = sanitize($_POST['titulo'] ?? '');
    $isbn = sanitize($_POST['isbn'] ?? '');
    $autor_id = $_POST['autor_id'] ?: null;
    $categoria_id = $_POST['categoria_id'] ?: null;
    $descripcion = sanitize($_POST['descripcion'] ?? null);
    $stock = intval($_POST['stock'] ?? 1);
    $estado = $_POST['estado'] ?? 'nuevo';
    // validar isbn si hay
    if ($isbn && !valid_isbn($isbn)) { flash('ISBN inválido','danger'); header('Location: crear.php'); exit; }
    // portada
    $portada_url = null;
    if (!empty($_FILES['portada']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['portada']['name'], PATHINFO_EXTENSION));
        $name = uniqid('port_').'.'.$ext;
        move_uploaded_file($_FILES['portada']['tmp_name'], UPLOAD_DIR_ABS . $name);
        $portada_url = UPLOAD_URL . '/' . $name;
    }
    $stmt = $pdo->prepare("INSERT INTO libros (titulo,isbn,autor_id,categoria_id,descripcion,stock,estado,portada_url) VALUES (:t,:isbn,:a,:c,:d,:s,:e,:p)");
    $stmt->execute([':t'=>$titulo,':isbn'=>$isbn,':a'=>$autor_id,':c'=>$categoria_id,':d'=>$descripcion,':s'=>$stock,':e'=>$estado,':p'=>$portada_url]);
    flash('Libro creado','success'); header('Location: index.php'); exit;
}

// editar y eliminar funcionan igual (soft delete: UPDATE deleted_at)
if ($action === 'edit') {
    $id = intval($_POST['id']);
    // ... similar al create pero con UPDATE
    $titulo = sanitize($_POST['titulo'] ?? '');
    $stmt = $pdo->prepare("UPDATE libros SET titulo=:t WHERE id=:id");
    $stmt->execute([':t'=>$titulo,':id'=>$id]);
    flash('Libro actualizado','success'); header('Location: index.php'); exit;
}

?>
