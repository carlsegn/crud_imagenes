<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM imagenes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $imagen = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nombreNuevo = trim($_POST['nombre']);

    // Obtener datos actuales
    $stmt = $conn->prepare("SELECT ruta FROM imagenes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $dataActual = $stmt->get_result()->fetch_assoc();

    $rutaActual = $dataActual['ruta'];
    $extension = pathinfo($rutaActual, PATHINFO_EXTENSION);
    $nuevaRuta = 'uploads/' . $nombreNuevo . '.' . $extension;

    // Si hay nueva imagen, reemplazar
    if (!empty($_FILES['imagen']['name'])) {
        unlink($rutaActual); // Borra la imagen anterior
        move_uploaded_file($_FILES['imagen']['tmp_name'], $nuevaRuta);
    } else {
        rename($rutaActual, $nuevaRuta); // Solo renombra si no hay nueva
    }

    // Actualizar en BD
    $stmt = $conn->prepare("UPDATE imagenes SET nombre = ?, ruta = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nombreNuevo, $nuevaRuta, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Imagen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h1>Editar Imagen</h1>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $imagen['id']; ?>">
    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($imagen['nombre']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Cambiar Imagen (opcional):</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">
    </div>
    <button class="btn btn-primary">Guardar cambios</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

</body>
</html>
