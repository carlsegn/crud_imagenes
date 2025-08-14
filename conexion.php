<?php
$host = "localhost";
$user = "root"; // cambia si tu usuario es distinto
$pass = "";
$db = "galeria"; // nombre de tu base de datos

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
