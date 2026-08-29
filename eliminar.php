
<?php

require_once "conexion.php";

$id = $_GET["id"];

$stmt = $pdo->prepare(
    "DELETE FROM tareas WHERE id = ?"
);

$stmt->execute([
    $id
]);

header("Location: listar.php");
exit;

?>

