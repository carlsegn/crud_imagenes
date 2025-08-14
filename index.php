<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Imágenes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h1 class="mb-4">Gestión de Imágenes</h1>

    <!-- Formulario de subida -->
    <form action="subir.php" method="POST" enctype="multipart/form-data" class="mb-4">
        <div class="mb-3">
            <label>Nombre de la imagen:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Selecciona la imagen:</label>
            <input type="file" name="imagen" class="form-control" accept="image/*" required>
        </div>
        <button class="btn btn-success">Subir</button>
    </form>

    <!-- Lista de imágenes -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM imagenes");
        while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><img src="<?php echo $row['ruta']; ?>" width="80"></td>
                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta imagen?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
