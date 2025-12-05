<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../functions/validacion_functions.php';

// Activar errores en desarrollo (puedes quitarlo en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$action = $_POST['action'] ?? '';

// --------------------------
// VALIDAR ACCIÓN
// --------------------------
if (!in_array($action, ['create', 'edit'])) {
    flash("Acción inválida.", "danger");
    header("Location: index.php");
    exit;
}

// --------------------------
// FUNCIONES AUXILIARES
// --------------------------

function procesarImagen($inputName, $fotoActual = null) {
    if (empty($_FILES[$inputName]['tmp_name'])) {
        // No subieron imagen → devolver la actual
        return $fotoActual;
    }

    $ext = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (!in_array($ext, $allowed)) {
        flash('Formato de imagen no permitido. Usa jpg, png, gif o webp', 'danger');
        return false;
    }

    if ($_FILES[$inputName]['size'] > MAX_UPLOAD_SIZE) {
        flash('La imagen supera el tamaño permitido.', 'danger');
        return false;
    }

    // Nombre único
    $newName = uniqid('autor_') . '.' . $ext;
    $rutaDestino = UPLOAD_DIR_ABS . $newName;

    if (!move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino)) {
        flash('No se pudo subir la imagen.', 'danger');
        return false;
    }

    return UPLOAD_URL . '/' . $newName;
}

// --------------------------
// CREAR AUTOR
// --------------------------
if ($action === 'create') {

    $nombre = sanitize($_POST['nombre'] ?? '');
    $apellido = sanitize($_POST['apellido'] ?? '');
    $nacionalidad = sanitize($_POST['nacionalidad'] ?? null);
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?: null;
    $biografia = sanitize($_POST['biografia'] ?? null);

    if ($nombre === "" || $apellido === "") {
        flash("Nombre y apellido son obligatorios.", "danger");
        header("Location: crear.php");
        exit;
    }

    $foto_url = procesarImagen('foto');

    if ($foto_url === false) {
        header("Location: crear.php");
        exit;
    }

    $sql = "INSERT INTO autores (nombre, apellido, nacionalidad, fecha_nacimiento, biografia, foto_url)
            VALUES (:n, :a, :nat, :fn, :bio, :foto)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':n'    => $nombre,
        ':a'    => $apellido,
        ':nat'  => $nacionalidad,
        ':fn'   => $fecha_nacimiento,
        ':bio'  => $biografia,
        ':foto' => $foto_url
    ]);

    flash("Autor creado correctamente.", "success");
    header("Location: index.php");
    exit;
}

// --------------------------
// EDITAR AUTOR
// --------------------------
if ($action === 'edit') {

    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        flash("ID inválido.", "danger");
        header("Location: index.php");
        exit;
    }

    $nombre = sanitize($_POST['nombre'] ?? '');
    $apellido = sanitize($_POST['apellido'] ?? '');
    $nacionalidad = sanitize($_POST['nacionalidad'] ?? null);
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?: null;
    $biografia = sanitize($_POST['biografia'] ?? null);
    $foto_actual = $_POST['foto_actual'] ?? null;

    if ($nombre === "" || $apellido === "") {
        flash("Nombre y apellido son obligatorios.", "danger");
        header("Location: editar.php?id=$id");
        exit;
    }

    // Procesar imagen nueva si la suben
    $foto_url = procesarImagen('foto', $foto_actual);

    if ($foto_url === false) {
        header("Location: editar.php?id=$id");
        exit;
    }

    $sql = "UPDATE autores 
            SET nombre = :n,
                apellido = :a,
                nacionalidad = :nat,
                fecha_nacimiento = :fn,
                biografia = :bio,
                foto_url = :foto
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':n'    => $nombre,
        ':a'    => $apellido,
        ':nat'  => $nacionalidad,
        ':fn'   => $fecha_nacimiento,
        ':bio'  => $biografia,
        ':foto' => $foto_url,
        ':id'   => $id
    ]);

    flash("Autor actualizado correctamente.", "success");
    header("Location: index.php");
    exit;
}
