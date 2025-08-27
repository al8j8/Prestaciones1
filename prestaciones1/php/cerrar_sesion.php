<?php
    session_start();
    // No destruimos la sesión ni redirigimos aquí, lo hacemos con JS después de mostrar el loader
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrando sesión...</title>
    <link rel="stylesheet" href="../css/iniciar_sesion.css">
</head>
<body style="margin:0;">
    <div id="loader" style="height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;background:rgba(255,255,255,0.8);">
        <div class="spinner"></div>
        <p>Cerrando sesión...</p>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = 'cerrar_sesion_real.php';
        }, 2000);
    </script>
</body>
</html>
