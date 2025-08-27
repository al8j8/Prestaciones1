<?php
include("conexion.php");
date_default_timezone_set('America/Argentina/Buenos_Aires');
// Mapa de equivalencias entre texto del usuario y columnas reales de la tabla
$mapa_operativos = [
    "glucemia" => "glucemia",
    "mamografía" => "mamografia",
    "presión" => "toma_presion",
    "toma de presión" => "toma_presion",
    "auh" => "auh",
    "antigripal" => "v_antigripal",
    "calendario" => "v_calendario",
    "covid" => "v_covid",
    "vih" => "pos_vih",
    "sífilis" => "pos_sifilis",
    "perros" => "antirrabica_perros",
    "gatos" => "antirrabica_gatos",
    "castración" => "castracion",
    "implante colocados" => "imp_colocados",
    "implante retirados" => "imp_retirados",
    "vph" => "autonoma_vph",
    "evacopa" => "evacopa",
    "manzanas" => "dengue_manzanas",
    "casas" => "dengue_casas",
    "personas" => "dengue_personas",
    "febriles" => "dengue_febriles",
    "criaderos" => "dengue_criaderos"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];
    $fecha_nac = $_POST['fecha_nac'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $fecha_reg = date('Y-m-d'); // Usar la fecha actual del servidor
    $barrio = $_POST['barrio'];
    $localidad = $_POST['localidad'];
    $operativo_input = strtolower(trim($_POST['operativo']));

    // Validación: verificar que el valor ingresado existe en el mapa
    if (!array_key_exists($operativo_input, $mapa_operativos)) {
        die("<script>alert('Consulta no reconocida. Revisá el nombre de la consulta.'); window.history.back();</script>");
    }

    $columna_operativo = $mapa_operativos[$operativo_input];

    // Insertar en tabla usuario
    $sql = "INSERT INTO usuario (nombre, apellido, dni, fecha_nac, email, telefono, fecha, barrio, localidad, operativo)
            VALUES ('$nombre', '$apellido', '$dni', '$fecha_nac', '$email', '$telefono', '$fecha_reg', '$barrio', '$localidad', '$columna_operativo')";

    if (mysqli_query($conexion, $sql)) {
        $hoy = date("Y-m-d");

        // Verificar si ya existe un registro de hoy para esta localidad y barrio
        $existe = mysqli_query($conexion, "SELECT * FROM operativo WHERE fecha = '$hoy' AND localidad = '$localidad' AND barrio = '$barrio'");

        if (mysqli_num_rows($existe) > 0) {
            // Si existe, actualizamos solo el campo correspondiente
            $update = "UPDATE operativo SET `$columna_operativo` = `$columna_operativo` + 1 WHERE fecha = '$hoy' AND localidad = '$localidad' AND barrio = '$barrio'";
            if (!mysqli_query($conexion, $update)) {
                echo "<p>Error al actualizar operativo: " . mysqli_error($conexion) . "</p>";
            }
        } else {
            // Si no existe, creamos la fila con todos en 0 excepto la consulta hecha
            $columnas = ['glucemia', 'mamografia', 'toma_presion', 'auh', 'v_antigripal', 'v_calendario', 'v_covid', 'pos_vih', 'pos_sifilis', 'antirrabica_perros', 'antirrabica_gatos', 'castracion', 'imp_colocados', 'imp_retirados', 'autonoma_vph', 'evacopa', 'dengue_manzanas', 'dengue_casas', 'dengue_personas', 'dengue_febriles', 'dengue_criaderos'];
            $valores = [];

            foreach ($columnas as $col) {
                $valores[] = ($col == $columna_operativo) ? 1 : 0;
            }

            $columnas_sql = implode(',', $columnas);
            $valores_sql = implode(',', $valores);

            $insert = "INSERT INTO operativo (fecha, localidad, barrio, $columnas_sql) VALUES ('$hoy', '$localidad', '$barrio', $valores_sql)";
            if (!mysqli_query($conexion, $insert)) {
                echo "<p>Error al insertar operativo: " . mysqli_error($conexion) . "</p>";
            }
        }

        echo "<script>alert('Paciente registrado correctamente.'); window.location.href='personas.php';</script>";
        exit;
    } else {
        echo "<p>Error al guardar: " . mysqli_error($conexion) . "</p>";
    }
}
//date_default_timezone_set('Argentina/New_York');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo Paciente</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form_regist.css">
    <link rel="icon" href="../img/icono.png" type="image/x-icon" />
</head>

<body>
    <header>
        <nav class="navegador">
            <img src="../img/secretariasalud.png" width="250px" alt="Logo Secretaría de Salud" />
            <h1 class="titulo-barra">Prestaciones</h1>
            <ul>
                <li><a href="pag.php">INICIO</a></li>
                <li><a href="cerrar_sesion.php">CERRAR SESIÓN</a></li>
            </ul>
        </nav>
    </header>
    <center>
    <form method="POST" class="pe">
    <h1>Cargar nuevo paciente</h1>
    <input class="box" type="text" name="nombre" placeholder="Nombre" required><br><br>
    <input class="box" type="text" name="apellido" placeholder="Apellido" required><br><br>
    <input class="box" type="text" name="dni" placeholder="DNI" required><br><br>
    <label>Fecha de nacimiento</label><br>
    <input class="box" type="date" name="fecha_nac" placeholder="Fecha de Nacimiento" required><br><br>
    <input class="box" type="email" name="email" placeholder="Email" required><br><br>
    <input class="box" type="text" name="telefono" placeholder="Teléfono" required><br><br>
    <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">
    <div class="buscador">
        <label for="localidad">Localidad:</label><br>
        <input class="box" type="text" id="localidad" name="localidad" placeholder="Escribí una localidad..." autocomplete="off" required><br><br>
        <div id="sugerencias-localidad" class="sugerencias"></div>
    </div>
    <input class="box" type="text" name="barrio" placeholder="Barrio" required><br><br>

    <label for="consulta"></label><br>
    <select name="operativo" required class="box-select">
        <option value="">Seleccioná una consulta</option>
        <option value="glucemia">Glucemia</option>
        <option value="mamografía">Mamografía</option>
        <option value="presión">Toma de presión</option>
        <option value="auh">AUH</option>
        <option value="antigripal">Vacuna Antigripal</option>
        <option value="calendario">Vacuna Calendario</option>
        <option value="covid">Vacuna Covid</option>
        <option value="vih">VIH</option>
        <option value="sífilis">Sífilis</option>
        <option value="perros">Antirrábica Perros</option>
        <option value="gatos">Antirrábica Gatos</option>
        <option value="castración">Castración</option>
        <option value="implante colocados">Implantes Colocados</option>
        <option value="implante retirados">Implantes Retirados</option>
        <option value="vph">Autónoma VPH</option>
        <option value="evacopa">Evacopa</option>
        <option value="manzanas">Dengue Manzanas</option>
        <option value="casas">Dengue Casas</option>
        <option value="personas">Dengue Personas</option>
        <option value="febriles">Dengue Febriles</option>
        <option value="criaderos">Dengue Criaderos</option>
    </select><br><br>

    <input class="btn" type="submit" value="Guardar paciente">
</form>




    </center>
    <script src="../js/pag.js"></script>
</body>
</html>
