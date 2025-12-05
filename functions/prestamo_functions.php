<?php
require_once __DIR__ . '/../config/database.php';
function create_prestamo($data){
    global $pdo;
    $sql = "INSERT INTO prestamos (libro_id,nombre_prestamista,email_prestamista,fecha_prestamo,fecha_devolucion_esperada,notas) VALUES (:libro_id,:nombre,:email,:fprestamo,:fdevol,:notas)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':libro_id'=>$data['libro_id'],
        ':nombre'=>$data['nombre'],
        ':email'=>$data['email'],
        ':fprestamo'=>$data['fecha_prestamo'],
        ':fdevol'=>$data['fecha_devolucion_esperada'],
        ':notas'=>$data['notas'] ?? null
    ]);
    // decrementar stock
    $stmt2 = $pdo->prepare("UPDATE libros SET stock = stock - 1 WHERE id=:id AND stock > 0");
    $stmt2->execute([':id'=>$data['libro_id']]);
    return $pdo->lastInsertId();
}
function mark_returned($id){
    global $pdo;
    $stmt = $pdo->prepare("UPDATE prestamos SET estado='devuelto', fecha_devolucion_real=CURDATE() WHERE id=:id");
    $stmt->execute([':id'=>$id]);
    // aumentar stock
    $stmt2 = $pdo->prepare("UPDATE libros SET stock = stock + 1 WHERE id=(SELECT libro_id FROM prestamos WHERE id=:id)");
    $stmt2->execute([':id'=>$id]);
    return true;
}
function mark_vencidos(){
    global $pdo;
    $pdo->query("UPDATE prestamos SET estado='vencido' WHERE estado='activo' AND fecha_devolucion_esperada < CURDATE()");
}
?>
