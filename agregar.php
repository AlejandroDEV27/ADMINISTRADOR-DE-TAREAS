

<?php

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = $_POST["titulo"];
    $descripcion = $_POST["descripcion"];

    $stmt = $pdo->prepare(
        "INSERT INTO tareas (titulo, descripcion, completada)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $titulo,
        $descripcion,
        0
    ]);

    header("Location: listar.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agregar tarea</title>

    <link rel="stylesheet" href="estilos.css">

</head>

<body>

<div class="contenedor">

    <h1>➕ Agregar nueva tarea</h1>

    <form method="POST" class="formulario">

        <label for="titulo">
            Título
        </label>

        <input
            type="text"
            id="titulo"
            name="titulo"
            placeholder="Ej: Aprender PHP"
            required
        >

        <label for="descripcion">
            Descripción
        </label>

        <textarea
            id="descripcion"
            name="descripcion"
            placeholder="Escribe una descripción..."
        ></textarea>

        <button
            type="submit"
            class="boton-guardar"
        >
            Guardar tarea
        </button>

        <a
            href="listar.php"
            class="boton-volver"
        >
            ← Volver a la lista
        </a>

    </form>

</div>

</body>

</html>

