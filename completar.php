
<?php

require_once "conexion.php";

$id = $_GET["id"];

$stmt = $pdo->prepare(
    "UPDATE tareas SET completada = ? WHERE id = ?"
);

$stmt->execute([
    1,
    $id
]);

header("Location: listar.php");
exit;

?>
