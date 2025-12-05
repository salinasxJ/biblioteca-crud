<?php
// config/config.php
// Ajusta estas rutas según tu servidor
define("IMG_LIBROS", "http://localhost/biblioteca_personal/assets/images/libros/");
define("IMG_AUTORES", "http://localhost/biblioteca_personal/assets/images/autores/");

define('APP_NAME', 'Biblioteca Web');
define('BASE_URL', '/biblioteca_personal'); // URL base para links (cambia si corresponde)
define('UPLOAD_DIR_ABS', __DIR__ . '/../assets/images/uploads/'); // ruta absoluta en servidor
define('UPLOAD_URL', BASE_URL . '/assets/images/uploads'); // ruta pública para usar en <img>
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2MB

// Asegura que exista la carpeta de uploads
if (!is_dir(UPLOAD_DIR_ABS)) {
    @mkdir(UPLOAD_DIR_ABS, 0755, true);
}
?>
