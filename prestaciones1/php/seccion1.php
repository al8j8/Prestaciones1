<?php
include 'conexion.php';
$sel = "SELECT * FROM operativo";
$resultado = $conexion->query($sel);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de registros</title>
    <link rel="icon" href="../img/logotipo.png">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form_regist.css">
</head>
<body>

<section class="tabla-operativo">
    <center><h3>Lista de Operativos</h3></center>
    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th rowspan="2">ID</th>
                    <th rowspan="2">Fecha</th>
                    <th rowspan="2">Barrio/Lugar</th>
                    <th rowspan="2">Localidad</th>
                    <th rowspan="2">Glucemia</th>
                    <th rowspan="2">Mamografía</th>
                    <th rowspan="2">Presión</th>
                    <th rowspan="2">AUH</th>
                    <th colspan="3">Vacunas</th>
                    <th colspan="2">Positivo</th>
                    <th colspan="2">Implante</th>
                    <th rowspan="2">VPH</th>
                    <th rowspan="2">Evacopa</th>
                    <th colspan="2">Antirrábica</th>
                    <th colspan="5">Dengue</th>
                    <th rowspan="2">Modificar</th>
                    <th rowspan="2">Eliminar</th>
                </tr>
                <tr>
                    <th>Antigripal</th>
                    <th>Calendario</th>
                    <th>Covid</th>
                    <th>VIH</th>
                    <th>Sífilis</th>
                    <th>Colocados</th>
                    <th>Retirados</th>
                    <th>Perros</th>
                    <th>Gatos</th>
                    <th>Manzanas</th>
                    <th>Casas</th>
                    <th>Personas</th>
                    <th>Febriles</th>
                    <th>Criaderos</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila['id'] ?></td>
                    <td><?= $fila['fecha'] ?></td>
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
                    <td><?= $fila['dengue_manzanas'] ?></td>
                    <td><?= $fila['dengue_casas'] ?></td>
                    <td><?= $fila['dengue_personas'] ?></td>
                    <td><?= $fila['dengue_febriles'] ?></td>
                    <td><?= $fila['dengue_criaderos'] ?></td>
                    <td><a href='actualizar.php?id=<?= $fila['id'] ?>'>Actualizar</a></td>
                    <td><a href='eliminar_usuario.php?id=<?= $fila['id'] ?>' onclick="return confirm('¿Seguro que deseas eliminar este registro?')">Borrar</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
// Opcional: efecto hover
document.querySelectorAll("table tbody tr").forEach(row => {
    row.addEventListener("mouseover", () => row.classList.add("hover"));
    row.addEventListener("mouseout", () => row.classList.remove("hover"));
});
</script>

</body>
</html>
