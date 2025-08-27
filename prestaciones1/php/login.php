<?php
session_start();
include "conexion.php"; // Asegurate que $conexion esté bien definido

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM promotor WHERE usuario='$usuario' AND contrasena='$contrasena'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 1) {
    $datos = $resultado->fetch_assoc();
    $_SESSION['nombre'] = $datos['nombre'];
    $_SESSION['apellido'] = $datos['apellido'];
    $_SESSION['dni'] = $datos['dni'];
    $_SESSION['usuario'] = $datos['usuario'];
    header("Location: pag.php");
} else {
    header("Location: iniciar_sesion.html");
}
?>
