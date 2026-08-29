
<?php

require_once "conexion.php";

$stmt = $pdo->query("SELECT * FROM tareas");

$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de tareas</title>

    <link rel="stylesheet" href="estilos.css">

</head>

<body>

<div class="contenedor">

    <h1>📋 Lista de tareas</h1>

    <a href="agregar.php" class="boton-agregar">
        + Agregar nueva tarea
    </a>

    <table>

        <tr>

            <th>ID</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Acciones</th>

        </tr>

        <?php foreach ($tareas as $tarea): ?>

            <tr>

                <td>
                    <?= $tarea["id"] ?>
                </td>

                <td>
                    <?= htmlspecialchars($tarea["titulo"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($tarea["descripcion"]) ?>
                </td>

                <td>

                    <?php if ($tarea["completada"] == 1): ?>

                        <span class="completada">
                            ✓ Completada
                        </span>

                    <?php else: ?>

                        <span class="pendiente">
                            ⏳ Pendiente
                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <?php if ($tarea["completada"] == 0): ?>

                        <a
                            href="completar.php?id=<?= $tarea["id"] ?>"
                            class="boton-completar"
                        >
                            ✓ Completar
                        </a>

                    <?php endif; ?>

                    <a
                        href="eliminar.php?id=<?= $tarea["id"] ?>"
                        class="boton-eliminar"
                    >
                        🗑 Eliminar
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>

</html>

