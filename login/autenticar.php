<?php
include("conexao.php");

$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_object();

if ($row && password_verify($senha, $row->senha)) {

    if ($row->ativo == 0) {
        echo "<script>alert('Seu usuário está inativo!');</script>";
        echo "<script>location.href='index.php';</script>";
        exit;
    }

    session_start();
    $_SESSION["usuario"] = $row->nome;
    $_SESSION["usuario_id"] = $row->id;

    $_SESSION["admin"] = $row->admin;

    echo "<script>alert('Login realizado com sucesso!');</script>";
    echo "<script>location.href='../menu/index.php';</script>";

} else {
    echo "<script>alert('Email ou senha inválidos!');</script>";
    echo "<script>location.href='index.php';</script>";
}
?>
