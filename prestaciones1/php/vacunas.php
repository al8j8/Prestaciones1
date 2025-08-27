<?php
include 'conexion.php';
session_start();

// Redirigir al login si no hay datos de sesión
if (!isset($_SESSION['nombre']) || !isset($_SESSION['apellido'])) {
  header('Location: iniciar_sesion.html');
}
$sel = "SELECT * FROM vacunas ORDER BY fecha DESC";
$resultado = $conexion->query($sel);

// Agrupar registros por fecha
$datos_por_fecha = [];
while ($fila = $resultado->fetch_assoc()) {
    $fecha = $fila['fecha'];
    $datos_por_fecha[$fecha][] = $fila;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Registros por Fecha</title>
    <link rel="stylesheet" href="../css/vacunas.css">
    <link rel="stylesheet" href="../css/form_regist.css">
    <link rel="icon" href="../img/icono.png" type="image/x-icon" />
</head>

<body>
    <header>
        <nav class="navegador">
            <img src="../img/secretariasalud.png" width="250px" alt="Logo Secretaría de Salud" />
            <ul>
                <li><a href="pag.php">INICIO</a></li>
                    <li><a href="cerrar_sesion.php">CERRAR SESIÓN</a></li>
            </ul>
        </nav>
    </header>
    <div class="titulo-principal">
        <h1>📋 Lista de Registros</h1>
        <button id="ordenarBtn" class="btn" style="width: auto;">Ordenar por Fecha ⬆️⬇️</button>
    </div>
    <center><a href="registro_vacunas.php" class="btn">Cargar nuevo registro</a></center>
    <div id="contenedor-tablas">
        <?php foreach ($datos_por_fecha as $fecha => $registros): ?>
            <div data-fecha="<?= $fecha ?>">
                <h2 class="fecha-titulo">📅 <?= $fecha ?></h2>
                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th rowspan="2">ID</th>
                                <th rowspan="2">Barrio</th>
                                <th rowspan="2">Localidad</th>
                                <th colspan="6">Vacunas</th>
                            </tr>
                            <tr>
                                <th>Antigripal</th>
                                <th>Calendario</th>
                                <th>Covid</th>
                                <th>PV Adultos</th>
                                <th>Fiebre amarilla</th>
                                <th>Doble viral</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $fila): ?>
                                <tr>
                                    <td><?= $fila['id'] ?></td>
                                    <td><?= $fila['barrio'] ?></td>
                                    <td><?= $fila['localidad'] ?></td>
                                    <td><?= $fila['v_antigripal'] ?></td>
                                    <td><?= $fila['v_calendario'] ?></td>
                                    <td><?= $fila['v_covid'] ?></td>
                                    <td><?= $fila['pv_adultos'] ?></td>
                                    <td><?= $fila['f_amarilla'] ?></td>
                                    <td><?= $fila['d_viral'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <script src="../js/tabla.js"></script>
</body>

</html>