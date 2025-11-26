<?php
$host = "localhost";
$user = "root";       // altere se necessário
$pass = "";           // altere se tiver senha
$db   = "usuarios_db";

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}
?>
