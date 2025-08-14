<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $imagen = $_FILES['imagen'];

    if (!empty($nombre) && $imagen['error'] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));
        $nuevoNombreArchivo = $nombre . '.' . $extension;
        $rutaDestino = 'uploads/' . $nuevoNombreArchivo;

        if (move_uploaded_file($imagen['tmp_name'], $rutaDestino)) {
            $stmt = $conn->prepare("INSERT INTO imagenes (nombre, ruta) VALUES (?, ?)");
            $stmt->bind_param("ss", $nombre, $rutaDestino);
            $stmt->execute();
            header("Location: index.php");
            exit();
        } else {
            echo "Error al mover el archivo.";
        }
    } else {
        echo "Debes ingresar un nombre y seleccionar una imagen.";
    }
}
?>
