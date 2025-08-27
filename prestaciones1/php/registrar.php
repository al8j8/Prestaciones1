<?php

 session_start();
include "conexion.php";

if (isset($_POST['d'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni      = $_POST['dni'];
    $usuario   = $_POST['usuario'];
    if (isset($_POST['contrasena'])) {
        $contrasena = $_POST['contrasena'];
    } else {
        $contrasena = '';
    }

    // Compruebo duplicado de DNI
    $SQL = "SELECT * FROM promotor WHERE usuario = '$usuario' OR dni = '$dni'";
    $res = $conexion->query($SQL);

    if ($res->num_rows > 0) {
        echo "<script>alert('Usuario y/o DNI ya registrado')</script>";
    } else {
        // Inserto nuevo usuario
        $SQL = "
            INSERT INTO promotor
              (nombre, apellido, dni, usuario, contrasena)
            VALUES
              ('$nombre', '$apellido', '$dni', '$usuario', '$contrasena')
        ";
        $conexion->query($SQL);

        echo "<script>alert('Registrado correctamente')</script>";
        header('Location: ../index.html?register=1');

    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form_regist.css">
    <link rel="icon" href="../img/icono.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css">
</head>
<body>
    <header>
    <nav class="navegador">
      <img src="../img/secretariasalud.png" width="250px" alt="Logo Secretaría de Salud" />
      <h1 class="titulo-barra">Prestaciones</h1>
      <ul>
        <li><a href="../index.html">INICIO</a></li>
        <li><a href="iniciar_sesion.html">INICIAR SESIÓN</a></li>
      </ul>
    </nav>
  </header>
    <br>
    <center>
        <form action="registrar.php" method="post" class="pe">
            <h1 class="tt">Registrarse</h1>
            <input class="box" type="text" name="nombre" placeholder="Nombre" required><br><br>
            <input class="box" type="text" name="apellido" placeholder="Apellido" required><br><br>
            <input class="box" type="number" name="dni" placeholder="DNI" required><br><br>
            <input class="box" type="text" name="usuario" placeholder="Crear nombre de usuario unico" required><br><br>
            <div style="position: relative;">
                <input class="box" type="password" name="contrasena" id="contrasena" placeholder="Contraseña"
                    style="padding-right: 35px;" required>
                <i id="icono-ojo" class="fa-solid fa-eye" onclick="mostrarContrasena()" style="position: absolute;
                            top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
            <input class="btn" type="submit" name="d" value="Enviar">
        </form>
    </center>
    <script src="../js/tabla.js"></script>
</body>

</html>