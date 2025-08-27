<?php
session_start();

// Redirigir al login si no hay datos de sesión
if (!isset($_SESSION['nombre']) || !isset($_SESSION['apellido'])) {
  header('Location: iniciar_sesion.html');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Programa Sanitario</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/form_regist.css" />
  <link rel="icon" href="../img/icono.png" />
  <link rel="stylesheet" href="../css/pag.css" />
  <link rel="stylesheet" href="../css/vacunas.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <header>
    <nav class="navegador">
      <img src="../img/secretariasalud.png" width="250px" alt="Logo Secretaría de Salud" />
      <h1 class="titulo-barra">Prestaciones</h1>
      <ul>
        <li><a href="cerrar_sesion.php">CERRAR SESIÓN</a></li>
      </ul>
    </nav>

  </header>
  <section class="hero-saludo">
    <h1 class="saludo-titulo">Hola <span><?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); echo ' '; echo htmlspecialchars($_SESSION['apellido'] ?? ''); ?></span></h1>
  </section>
  <center>
    <div class="imagen-animada-container">
      <img src="../img/niñovacuna.jpg" alt="Niño vacunándose" class="imagen-animada">
    </div>
  </center>

<center>
  <section class="enlaces-seccion">
    <h2>Registros disponibles</h2>
    <ul class="lista-enlaces" style="display: flex; flex-direction: column; align-items: center; gap: 0;">
      <li style="display: flex; gap: 8px;">
        <a href="tabla.php">Registro de Operativos</a>
        <a href="personas.php">Registro de personas</a>
      </li>
      <li style="margin-top: 2px;">
        <a href="vacunas.php" class="boton-celeste">Registro de Vacunas</a>
      </li>
    </ul>
  </section>
</center>
  <script src="../js/pag.js"></script>
</body>

</html>