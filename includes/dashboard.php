<?php
// Conteos generales
$result = $conn->query("SELECT COUNT(*) AS total FROM libros");
$totalLibros = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM autores");
$totalAutores = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM categorias");
$totalCategorias = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM prestamos WHERE estado='activo'");
$totalPrestamosActivos = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM prestamos WHERE estado='vencido'");
$totalPrestamosVencidos = $result->fetch_assoc()['total'];

// Libros recientes
$librosRecientes = [];
$result = $conn->query("SELECT * FROM libros ORDER BY fecha_adquisicion DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $librosRecientes[] = $row;
    }
}

// Préstamos vencidos
$prestamosVencidos = [];
$query = "
    SELECT prestamos.*, libros.titulo AS libro_titulo 
    FROM prestamos 
    LEFT JOIN libros ON prestamos.libro_id = libros.id
    WHERE prestamos.estado='vencido'
";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $prestamosVencidos[] = $row;
    }
}
?>
