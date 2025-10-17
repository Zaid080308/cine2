<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$baseDatos = "practica";


$conexion = new mysqli($host, $usuario, $contrasena, $baseDatos);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conexion->prepare("DELETE FROM cine WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        header("Location: consultar.php");
        exit;
    } else {
        echo "Error al eliminar el registro.";
    }

    $stmt->close();
} else {
    echo "ID no válido.";
}

$conexion->close();
?>
