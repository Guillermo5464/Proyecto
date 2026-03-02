<?php
require __DIR__ . '/includes/funciones.php';

// Si se envía el formulario, actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    editar_pelicula($_POST);
}

// Obtener ID
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Obtener película
$pelicula = obtener_pelicula($id);
if (!$pelicula) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Película</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
    <a href="index.php">Inicio</a>
</nav>

<div class="container">
    <h2>Editar Película</h2>

    <form method="POST" id="formEditar" novalidate>
        <input type="hidden" name="id" value="<?php echo $pelicula['id']; ?>">

        <input name="titulo" placeholder="Título"
               value="<?php echo htmlspecialchars($pelicula['titulo']); ?>" required>
        <span class="error"></span>

        <input name="genero" placeholder="Género"
               value="<?php echo htmlspecialchars($pelicula['genero']); ?>" required>
        <span class="error"></span>

        <input name="director" placeholder="Director"
               value="<?php echo htmlspecialchars($pelicula['director']); ?>" required>
        <span class="error"></span>

        <input type="number" name="year" placeholder="Año"
               value="<?php echo $pelicula['year']; ?>" required>

        <input type="number" step="0.1" name="calificacion" placeholder="Calificación"
               value="<?php echo $pelicula['calificacion']; ?>" required>

        <input type="number" name="duracion" placeholder="Duración (min)"
               value="<?php echo $pelicula['duracion']; ?>">

        <input name="idioma" placeholder="Idioma"
               value="<?php echo htmlspecialchars($pelicula['idioma']); ?>">

        <input name="plataforma" placeholder="Plataforma"
               value="<?php echo htmlspecialchars($pelicula['plataforma']); ?>">

        <textarea name="comentario" placeholder="Comentario"><?php
            echo htmlspecialchars($pelicula['comentario']);
        ?></textarea>

        <button type="submit">Actualizar</button>
    </form>
</div>

</body>
</html>