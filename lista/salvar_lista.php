<?php
include("conexao.php");

$cliente_id = $_POST["cliente_id"];
$produtos   = $_POST["produtos"] ?? [];

if(empty($produtos)){
    echo "<script>alert('Selecione pelo menos 1 produto');</script>";
    echo "<script>location.href='?page=criar_lista';</script>";
    exit;
}

$sql = "INSERT INTO lista_casamento (cliente_id) VALUES ($cliente_id)";
$conn->query($sql);
$lista_id = $conn->insert_id;

foreach($produtos as $produto){
    $sql = "INSERT INTO lista_itens (lista_id, produto_id) VALUES ($lista_id, $produto)";
    $conn->query($sql);
}

echo "<script>alert('Lista criada com sucesso!');</script>";
echo "<script>location.href='?page=listar_listas';</script>";
