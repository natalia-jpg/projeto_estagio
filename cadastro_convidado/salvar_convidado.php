<?php

switch ($_REQUEST["acao"]){

case 'cadastrar':

$nome = trim($_POST["nome"]);
$email = trim($_POST["email"]);
$telefone = trim($_POST["telefone"]);
$lista_id = $_POST["lista_id"];


if(empty($nome) || empty($email) || empty($telefone) || empty($lista_id)){

print "<script>alert('Preencha todos os campos!');</script>";
print "<script>history.back();</script>";
exit;

}


$sql = "INSERT INTO convidado (nome, email, telefone, lista_id) 
VALUES ('{$nome}', '{$email}', '{$telefone}', '{$lista_id}')";

$res = $conn->query($sql);

if($res){

print "<script>alert('Cadastro com sucesso');</script>";
print "<script>location.href='?page=listar';</script>";

}

break;



case 'editar':

$nome = trim($_POST["nome"]);
$email = trim($_POST["email"]);
$telefone = trim($_POST["telefone"]);
$lista_id = $_POST["lista_id"];


if(empty($nome) || empty($email) || empty($telefone) || empty($lista_id)){

print "<script>alert('Preencha todos os campos!');</script>";
print "<script>history.back();</script>";
exit;

}


$sql = "UPDATE convidado SET 
nome='{$nome}',
email='{$email}',
telefone='{$telefone}',
lista_id='{$lista_id}'
WHERE id=".$_REQUEST["id"];

$res = $conn->query($sql);

if($res){

print "<script>alert('Editado com sucesso');</script>";
print "<script>location.href='?page=listar';</script>";

}

break;



case 'excluir':

$sql = "UPDATE convidado SET status='inativo' WHERE id=".$_REQUEST["id"];

$res = $conn->query($sql);

if($res){

print "<script>alert('Excluído com sucesso');</script>";
print "<script>location.href='?page=listar';</script>";

}

break;

}

?>