<?php
// includes/navbar.php
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php"><?= APP_NAME ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/autores/index.php">Autores</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/categorias/index.php">Categorías</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/libros/index.php">Libros</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/prestamos/index.php">Préstamos</a></li>
      </ul>
      <form class="d-flex" role="search" action="<?= BASE_URL ?>/libros/index.php" method="get">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Buscar libro...">
        <button class="btn btn-sm btn-light" type="submit">Buscar</button>
      </form>
    </div>
  </div>
</nav>
