Utilizamos xaamp para la conexión de la base de datos seleccionada por el docente con la siguiente configuración para php y conexión con el mysql.
<?php
$host = "localhost";
$user = "root";
$pass = "123456789"; 
$db = "noah";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}
?>
