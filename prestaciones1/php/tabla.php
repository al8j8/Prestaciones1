<?php
include 'conexion.php';
session_start();

// Redirigir al login si no hay datos de sesión
if (!isset($_SESSION['nombre']) || !isset($_SESSION['apellido'])) {
  header('Location: iniciar_sesion.html');
}
$sel = "SELECT * FROM operativo ORDER BY fecha DESC";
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
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form_regist.css">
    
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
        <button id="ordenarBtn" class="btn" type="button" style="width: auto; margin-top: 10px;">Ordenar por Fecha ⬇️</button>
    </div>
    <center><a href="registro.php" class="btn">Cargar nuevo registro</a></center>
    <div id="contenedor-tablas">
        <?php foreach ($datos_por_fecha as $fecha => $registros): ?>
            <div class="tabla-bloque" data-fecha="<?= $fecha ?>">
                <h2 class="fecha-titulo">📅 <?= $fecha ?></h2>
                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Barrio</th>
                                <th>Localidad</th>
                                <th>Glucemia</th>
                                <th>Mamografía</th>
                                <th>Presión</th>
                                <th>AUH</th>
                                <th colspan="3">Vacunas</th>
                                <th colspan="2">Positivo</th>
                                <th colspan="2">Implante</th>
                                <th>VPH Autónoma</th>
                                <th>Evacopa</th>
                                <th colspan="2">Antirrábica</th>
                                <th>Castracion</th>
                                <th colspan="5">Dengue</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Antigripal</th>
                                <th>Calendario</th>
                                <th>Covid</th>
                                <th>VIH</th>
                                <th>Sífilis</th>
                                <th>Colocados</th>
                                <th>Retirados</th>
                                <th></th>
                                <th></th>
                                <th>Perros</th>
                                <th>Gatos</th>
                                <th></th>
                                <th>Manzanas</th>
                                <th>Casas</th>
                                <th>Personas</th>
                                <th>Febriles</th>
                                <th>Criaderos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $fila): ?>
                                <tr>
                                    <td><?= $fila['id'] ?></td>
                                    <td><?= $fila['barrio'] ?></td>
                                    <td><?= $fila['localidad'] ?></td>
                                    <td><?= $fila['glucemia'] ?></td>
                                    <td><?= $fila['mamografia'] ?></td>
                                    <td><?= $fila['toma_presion'] ?></td>
                                    <td><?= $fila['auh'] ?></td>
                                    <td><?= $fila['v_antigripal'] ?></td>
                                    <td><?= $fila['v_calendario'] ?></td>
                                    <td><?= $fila['v_covid'] ?></td>
                                    <td><?= $fila['pos_vih'] ?></td>
                                    <td><?= $fila['pos_sifilis'] ?></td>
                                    <td><?= $fila['imp_colocados'] ?></td>
                                    <td><?= $fila['imp_retirados'] ?></td>
                                    <td><?= $fila['autonoma_vph'] ?></td>
                                    <td><?= $fila['evacopa'] ?></td>
                                    <td><?= $fila['antirrabica_perros'] ?></td>
                                    <td><?= $fila['antirrabica_gatos'] ?></td>
                                    <td><?= $fila['castracion'] ?></td>
                                    <td><?= $fila['dengue_manzanas'] ?></td>
                                    <td><?= $fila['dengue_casas'] ?></td>
                                    <td><?= $fila['dengue_personas'] ?></td>
                                    <td><?= $fila['dengue_febriles'] ?></td>
                                    <td><?= $fila['dengue_criaderos'] ?></td>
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