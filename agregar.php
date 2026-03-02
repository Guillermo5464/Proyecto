<?php
require __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    insertar_pelicula($_POST);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Película</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
    <a href="index.php">Inicio</a>
</nav>

<div class="container">
    <h2>Agregar Película</h2>

    <form method="POST">

        <input name="titulo" placeholder="Título" required>

        <input name="genero" placeholder="Género" required>

        <input name="director" placeholder="Director" required>

        <input type="number" name="year" placeholder="Año" required>

        <input type="number" name="duracion" placeholder="Duración (minutos)" required>

        <input name="pais" placeholder="País" required>

        <input name="idioma" placeholder="Idioma" required>

        <input type="number" step="0.1" name="calificacion" placeholder="Calificación (0-10)" required>

        <input name="plataforma" placeholder="Plataforma (Netflix, Prime, etc)" required>

        <textarea name="comentario" placeholder="Comentario"></textarea>

        <button type="submit">Guardar Película</button>
    </form>
</div>

</body>
</html>