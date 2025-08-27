<?php
include("conexion.php");
session_start();

// Redirigir al login si no hay datos de sesión
if (!isset($_SESSION['nombre']) || !isset($_SESSION['apellido'])) {
  header('Location: iniciar_sesion.html');
}
$dni = isset($_GET['dni']) ? $_GET['dni'] : null; //USBWEBHELPER

//$dni = $_GET['dni'] ?? null;  //XAMPP
$datos_filtrados = [];

if ($dni) {
    $sql = "SELECT * FROM usuario WHERE dni = '$dni' ORDER BY id ASC";
    $resultado = $conexion->query($sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $datos_filtrados[$fila['dni']][] = $fila;
        }
    }
} else {
    $sql = "SELECT * FROM usuario ORDER BY id ASC";
    $resultado = $conexion->query($sql);

    while ($fila = $resultado->fetch_assoc()) {
        $datos_filtrados[$fila['dni']][] = $fila;
    }
}


// Mapa inverso: de campo de la base → nombre legible
$mapa_legible = [
    "glucemia" => "Glucemia",
    "mamografia" => "Mamografía",
    "toma_presion" => "Presión",
    "auh" => "AUH",
    "v_antigripal" => "Vacuna Antigripal",
    "v_calendario" => "Vacuna Calendario",
    "v_covid" => "Vacuna Covid",
    "pos_vih" => "VIH",
    "pos_sifilis" => "Sífilis",
    "antirrabica_perros" => "Antirrábica Perros",
    "antirrabica_gatos" => "Antirrábica Gatos",
    "castracion" => "Castración",
    "imp_colocados" => "Implante Colocado",
    "imp_retirados" => "Implante Retirado",
    "autonoma_vph" => "Autónoma VPH",
    "evacopa" => "Evacopa",
    "dengue_manzanas" => "Dengue (Manzanas)",
    "dengue_casas" => "Dengue (Casas)",
    "dengue_personas" => "Dengue (Personas)",
    "dengue_febriles" => "Dengue (Febriles)",
    "dengue_criaderos" => "Dengue (Criaderos)"
];


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Buscar Paciente</title>
    <link rel="stylesheet" href="../css/style.css">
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

    <div>
    <h2>Buscar paciente por DNI</h2>

    <form method="GET" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <input 
            class="box" 
            type="text" 
            name="dni" 
            placeholder="DNI" 
            required 
            value="<?= htmlspecialchars($dni) ?>" 
            style="width: 180px; margin-bottom: 0;" 
        >

        <input class="btn" type="submit" value="Buscar" style="width: auto; padding: 15px 20px; margin: 0;">

        <a href="registro.php" class="btn" style="width: auto; padding: 15px 20px; margin: 0;">
            Cargar nuevo registro
        </a>
    </form>

    <?php if ($dni && empty($datos_filtrados)): ?>
        <p>No se encontró ninguna persona con ese DNI.</p>
    <?php endif; ?>
</div>



    <div id="contenedor-tablas">
        <?php foreach ($datos_filtrados as $dni_persona => $registros): ?>
            <?php
            // Tomar nombre y apellido del primer registro
            $primer_registro = $registros[0];
            $nombre_completo = $primer_registro['nombre'] . ' ' . $primer_registro['apellido'];
            ?>
            <div class="tabla-bloque">
                <h2 class="fecha-titulo"><?= htmlspecialchars($nombre_completo . " (DNI: " . $dni_persona . ")") ?></h2>
                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>DNI</th>
                                <th>Fecha de nacimiento</th>
                                <th>Email</th>
                                <th>Telefono</th>
                                <th>Fecha de registro</th>
                                <th>Barrio</th>
                                <th>Localidad</th>
                                <th>Operativo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $fila): ?>
                                <tr>
                                    <td><?= $fila['id'] ?></td>
                                    <td><?= $fila['nombre'] ?></td>
                                    <td><?= $fila['apellido'] ?></td>
                                    <td><?= $fila['dni'] ?></td>
                                    <td><?= $fila['fecha_nac'] ?></td>
                                    <td><?= $fila['email'] ?></td>
                                    <td><?= $fila['telefono'] ?></td>
                                    <td><?= $fila['fecha'] ?></td>
                                    <td><?= $fila['barrio'] ?></td>
                                    <td><?= $fila['localidad'] ?></td>
                                    <td><?= isset($mapa_legible[$fila['operativo']]) ? $mapa_legible[$fila['operativo']] : $fila['operativo'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</body>

</html>