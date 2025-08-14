<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Obtener ruta del archivo
    $stmt = $conn->prepare("SELECT ruta FROM imagenes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if ($data) {
        unlink($data['ruta']); // Borrar archivo físico
        $stmt = $conn->prepare("DELETE FROM imagenes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

header("Location: index.php");
exit();
?>
