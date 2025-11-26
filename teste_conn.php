<?php
require_once "conexao.php";

if ($con->connect_errno) {
    echo "Erro: " . $con->connect_error;
} else {
    echo "Conexão OK! Banco: usuarios_db";
}
?>
