<?php
include("conexion.php");
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Mapa de equivalencias para vacunas
$mapa_vacunas = [
    "antigripal" => "v_antigripal",
    "calendario" => "v_calendario", 
    "covid" => "v_covid",
    "pv_adultos" => "pv_adultos",
    "f_amarilla" => "f_amarilla",
    "d_viral" => "d_viral"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha_reg = date('Y-m-d');
    $barrio    = $_POST['barrio'];
    $localidad = $_POST['localidad'];
    $nombre = $_POST ['nombre'];
    $vacuna_input = strtolower(trim($_POST['vacuna']));

    // Validar vacuna
    if (!array_key_exists($vacuna_input, $mapa_vacunas)) {
        die("<script>alert('Tipo de vacuna no válido.'); window.history.back();</script>");
    }

    $columna_vacuna = $mapa_vacunas[$vacuna_input];     

    // 1️⃣ Verificar si ya existe un registro con la misma fecha, localidad y barrio
    $check_sql = "SELECT id, $columna_vacuna FROM vacunas 
                  WHERE fecha = '$fecha_reg' 
                  AND localidad = '$localidad' 
                  AND barrio = '$barrio' 
                  And nombre ='$nombre'
                  LIMIT 1";
    $check_result = mysqli_query($conexion, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // 2️⃣ Si existe → sumar +1 a la columna de esa vacuna
        $row = mysqli_fetch_assoc($check_result);
        $nuevo_valor = $row[$columna_vacuna] + 1;

        $update_sql = "UPDATE vacunas 
                       SET $columna_vacuna = $nuevo_valor 
                       WHERE id = " . $row['id'];
        if (!mysqli_query($conexion, $update_sql)) {
            echo "<p>Error al actualizar vacuna: " . mysqli_error($conexion) . "</p>";
        } else {
            echo "<script>alert('Vacuna actualizada correctamente.'); window.location.href='vacunas.php';</script>";
        }
    } else {
        // 3️⃣ Si no existe → crear fila con todos en 0 excepto la vacuna seleccionada en 1
        $columnas = ['v_antigripal', 'v_calendario', 'v_covid', 'pv_adultos', 'f_amarilla', 'd_viral'];
        $valores = [];

        foreach ($columnas as $col) {
            $valores[] = ($col == $columna_vacuna) ? 1 : 0;
        }

        $columnas_sql = implode(',', $columnas);
        $valores_sql  = implode(',', $valores);

        $insert_sql = "INSERT INTO vacunas (fecha, barrio, localidad, $columnas_sql)
                       VALUES ('$fecha_reg', '$barrio', '$localidad', $valores_sql)";
        if (!mysqli_query($conexion, $insert_sql)) {
            echo "<p>Error al insertar vacuna: " . mysqli_error($conexion) . "</p>";
        } else {
            echo "<script>alert('Vacuna registrada correctamente.'); window.location.href='vacunas.php';</script>";
        }
    }
}
?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro de Vacunas</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/vacunas_registro.css">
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
        <form action="" method="POST"  class="pe">
            <h1>💉 Registro de Vacunas</h1>
            <input class="box" type="text" name="nombre" placeholder="Nombre" required><br><br>
            <input class="box" type="text" name="apellido" placeholder="Apellido" required><br><br>
            <input class="box" type="text" name="dni" placeholder="DNI" required><br><br>
            <label>Fecha de nacimiento</label><br>
            <input class="box" type="date" name="fecha_nac" required><br><br>
            <input class="box" type="email" name="email" placeholder="Email" required><br><br>
            <input class="box" type="text" name="telefono" placeholder="Teléfono" required><br><br>
            <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">

            <div class="buscador">
                <label for="localidad">Localidad:</label><br>
                <input class="box" type="text" id="localidad" name="localidad" placeholder="Escribí una localidad..." autocomplete="off" required><br><br>
                <div id="sugerencias-localidad" class="sugerencias"></div>
            </div>
            <input class="box" type="text" name="barrio" placeholder="Barrio/Lugar" required><br><br>

            <label for="vacuna">Tipo de Vacuna:</label><br>
            <select name="vacuna" required class="box-select" style="width: 245px;">
                <option value="">Seleccioná una vacuna</option>
                <option value="antigripal">Vacuna Antigripal</option>
                <option value="calendario">Vacuna Calendario</option>
                <option value="covid">Vacuna Covid</option>
                <option value="pv_adultos">PV Adultos</option>
                <option value="f_amarilla">Fiebre Amarilla</option>
                <option value="d_viral">Doble Viral</option>
            </select><br><br>

            <input class="btn" type="submit" value="Registrar Vacuna">
        </form>
        </center>
        <script src="../js/pag.js"></script>
    </body>
    </html>
