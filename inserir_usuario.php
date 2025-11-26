<?php
header("Content-Type: application/json");
require_once "conexao.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$nome  = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";

$avatar_name = null;

if (!empty($_FILES["avatar"]["name"])) {

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $arquivo = time() . "_" . basename($_FILES["avatar"]["name"]);
    $destino = "uploads/" . $arquivo;

    if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $destino)) {
        $avatar_name = $destino;
    } else {
        echo json_encode([
            "status" => "erro",
            "msg" => "Falha ao mover arquivo"
        ]);
        exit;
    }
}

$sql = $con->prepare("INSERT INTO usuarios (nome, email, avatar) VALUES (?, ?, ?)");
$sql->bind_param("sss", $nome, $email, $avatar_name);

if ($sql->execute()) {
    echo json_encode(["status" => "ok"]);
} else {
    echo json_encode(["status" => "erro", "msg" => $con->error]);
}
?>
