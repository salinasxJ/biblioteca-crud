<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

// Obtener libro
$stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ? AND deleted_at IS NULL");
$stmt->execute([$id]);
$libro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$libro) {
    die("Libro no encontrado.");
}

// Obtener autores y categorías
$autores = $pdo->query("SELECT id, nombre, apellido FROM autores WHERE deleted_at IS NULL")->fetchAll(PDO::FETCH_ASSOC);
$categorias = $pdo->query("SELECT id, nombre FROM categorias WHERE deleted_at IS NULL")->fetchAll(PDO::FETCH_ASSOC);

// Procesar edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'];
    $autor_id = $_POST['autor_id'] ?: null;
    $categoria_id = $_POST['categoria_id'] ?: null;
    $isbn = $_POST['isbn'];
    $estado = $_POST['estado'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];

    // Manejo de portada
    if (!empty($_FILES['portada']['name'])) {

        $ext = pathinfo($_FILES['portada']['name'], PATHINFO_EXTENSION);
        $nuevoNombre = "libro_" . $id . "." . $ext;
        $ruta = "../imagenes/libros/" . $nuevoNombre;

        if (!move_uploaded_file($_FILES['portada']['tmp_name'], $ruta)) {
            die("Error al subir la imagen.");
        }

        $portada_url = $nuevoNombre;

    } else {
        // Mantener la imagen actual
        $portada_url = $libro['portada_url'];
    }

    // Actualización con PDO
    $query = $pdo->prepare("
        UPDATE libros SET
            titulo = :titulo,
            autor_id = :autor_id,
            categoria_id = :categoria_id,
            isbn = :isbn,
            estado = :estado,
            stock = :stock,
            precio = :precio,
            descripcion = :descripcion,
            portada_url = :portada_url,
            updated_at = NOW()
        WHERE id = :id
    ");

    $ok = $query->execute([
        ":titulo" => $titulo,
        ":autor_id" => $autor_id,
        ":categoria_id" => $categoria_id,
        ":isbn" => $isbn,
        ":estado" => $estado,
        ":stock" => $stock,
        ":precio" => $precio,
        ":descripcion" => $descripcion,
        ":portada_url" => $portada_url,
        ":id" => $id
    ]);

    if ($ok) {
        header("Location: ver.php?id=" . $id);
        exit;
    } else {
        echo "Error al actualizar.";
    }
}
?>

<div class="container mt-4">
    <h3>Editar Libro</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Autor</label>
            <select name="autor_id" class="form-control">
                <option value="">Sin autor</option>
                <?php foreach ($autores as $a): ?>
                    <option value="<?= $a['id'] ?>" <?= $libro['autor_id'] == $a['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['nombre'] . " " . $a['apellido']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Categoría</label>
            <select name="categoria_id" class="form-control">
                <option value="">Sin categoría</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $libro['categoria_id'] == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>ISBN</label>
            <input type="text" name="isbn" class="form-control" value="<?= $libro['isbn'] ?>">
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control">
                <option value="nuevo" <?= $libro['estado'] == 'nuevo' ? 'selected' : '' ?>>Nuevo</option>
                <option value="usado" <?= $libro['estado'] == 'usado' ? 'selected' : '' ?>>Usado</option>
                <option value="dañado" <?= $libro['estado'] == 'dañado' ? 'selected' : '' ?>>Dañado</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="<?= $libro['stock'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="<?= $libro['precio'] ?>">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"><?= htmlspecialchars($libro['descripcion']) ?></textarea>
        </div>

        <div class="mb-3">
            <label>Portada actual:</label><br>
            <img src="../imagenes/libros/<?= $libro['portada_url'] ?>" width="150">
        </div>

        <div class="mb-3">
            <label>Cambiar portada</label>
            <input type="file" name="portada" class="form-control">
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="ver.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a>

    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
