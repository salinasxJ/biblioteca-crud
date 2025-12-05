<?php
// Conexión a la base de datos
include '../config/database.php';

// Verificar si el ID está presente en la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Realiza la consulta para obtener los detalles del préstamo utilizando el ID
    $query = "SELECT p.*, l.titulo AS libro_titulo, l.autor, p.nombre_prestamista, p.fecha_adquisicion
              FROM prestamos p 
              INNER JOIN libros l ON p.libro_id = l.id 
              WHERE p.id = $id";  // Asegúrate de que 'id' es el nombre correcto de la columna

    $result = mysqli_query($conn, $query);

    // Verifica si la consulta fue exitosa
    if (!$result) {
        die('Error en la consulta: ' . mysqli_error($conn));
    }

    // Recupera los detalles del préstamo
    $row = mysqli_fetch_assoc($result);
} else {
    echo "ID no encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Préstamo</title>
    <!-- Agregar el enlace de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">
    <h2>Detalles del Préstamo</h2>

    <table class="table">
        <tr>
            <th>Nombre del Prestamista</th>
            <td><?= htmlspecialchars($row['nombre_prestamista']) ?></td>
        </tr>
        <tr>
            <th>Título del Libro</th>
            <td><?= htmlspecialchars($row['libro_titulo']) ?></td>
        </tr>
        <tr>
            <th>Autor</th>
            <td><?= htmlspecialchars($row['autor']) ?></td>
        </tr>
        <tr>
            <th>Fecha de Adquisición</th>
            <td><?= $row['fecha_adquisicion'] ?></td>
        </tr>
        <tr>
            <th>Fecha Esperada de Devolución</th>
            <td><?= $row['fecha_devolucion_esperada'] ?></td>
        </tr>
        <tr>
            <th>Estado</th>
            <td><?= $row['estado'] ?></td>
        </tr>
    </table>
</div>

</body>
</html>

<?php
// Cierra la conexión a la base de datos
mysqli_close($conn);
?>
