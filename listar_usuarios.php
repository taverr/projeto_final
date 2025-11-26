<?php
header("Content-Type: application/json");
require_once "conexao.php";

$result = $con->query("SELECT * FROM usuarios ORDER BY id DESC");

$usuarios = [];

while ($u = $result->fetch_assoc()) {
    $usuarios[] = $u;
}

echo json_encode($usuarios);
?>
