
<?php

$host = "localhost";
$bd = "taller_php";
$usuario = "root";
$pass = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$bd;charset=utf8mb4",
        $usuario,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    die("Error de conexion: " . $e->getMessage());

}

?>
