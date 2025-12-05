USE biblioteca_personal;

INSERT INTO autores (nombre, apellido, nacionalidad, fecha_nacimiento, biografia, foto_url)
VALUES
('Gabriel', 'García Márquez', 'Colombiana', '1927-03-06', 'Autor de Cien años de soledad', 'gabo.jpg'),
('Isabel', 'Allende', 'Chilena', '1942-08-02', 'Autora de La casa de los espíritus', 'allende.jpg');

INSERT INTO categorias (nombre, descripcion, color_hex)
VALUES
('Novela', 'Obras narrativas de ficción', '#ff6b6b'),
('Ensayo', 'Textos reflexivos y argumentativos', '#4dabf7');

INSERT INTO libros (titulo, isbn, autor_id, categoria_id, año_publicacion, editorial, paginas, idioma, precio, stock, descripcion, portada_url, fecha_adquisicion, estado, ubicacion)
VALUES
('Cien años de soledad', '9780307474728', 1, 1, 1967, 'Sudamericana', 417, 'Español', 45000, 3, 'Obra maestra del realismo mágico', 'cien_anos.jpg', '2022-01-10', 'nuevo', 'Estante A1'),
('La casa de los espíritus', '9788401352836', 2, 1, 1982, 'Plaza & Janés', 490, 'Español', 38000, 2, 'Saga familiar cargada de realismo mágico', 'casa_espiritus.jpg', '2021-11-15', 'usado', 'Estante B3');

INSERT INTO prestamos (libro_id, nombre_prestamista, email_prestamista, fecha_prestamo, fecha_devolucion_esperada, estado)
VALUES
(1, 'Juan Pérez', 'juanp@example.com', '2024-10-01', '2024-10-15', 'vencido'),
(2, 'Ana Gómez', 'anag@example.com', '2024-10-20', '2024-11-05', 'activo');
