<?php

switch ($_REQUEST["acao"]) {

case 'cadastrar':

$nome = trim($_POST["nome"]);
$descricao = trim($_POST["descricao"]);
$status = $_POST["status"];


if(empty($nome) || empty($descricao)){

print "<script>alert('Preencha todos os campos!');</script>";
print "<script>history.back();</script>";
exit;

}


$sql = "INSERT INTO categoria (nome, descricao, status)
VALUES ('{$nome}','{$descricao}','{$status}')";

$res = $conn->query($sql);

if($res==true){

print "<script>alert('Categoria cadastrada com sucesso');</script>";
print "<script>location.href='?page=listar';</script>";

}else{

print "<script>alert('Erro ao cadastrar');</script>";

}

break;



case 'editar':

$nome = trim($_POST["nome"]);
$descricao = trim($_POST["descricao"]);
$status = $_POST["status"];


if(empty($nome) || empty($descricao)){

print "<script>alert('Preencha todos os campos!');</script>";
print "<script>history.back();</script>";
exit;

}


$sql = "UPDATE categoria
SET nome='{$nome}',
descricao='{$descricao}',
status='{$status}'
WHERE id=".$_REQUEST["id"];

$res = $conn->query($sql);

if($res==true){

print "<script>alert('Editado com sucesso');</script>";
print "<script>location.href='?page=listar';</script>";

}else{

print "<script>alert('Erro ao editar');</script>";

}

break;



case 'excluir':

$sql = "UPDATE categoria SET status=0 WHERE id=".$_REQUEST["id"];

$res = $conn->query($sql);

if($res==true){

print "<script>alert('Categoria excluída');</script>";
print "<script>location.href='?page=listar';</script>";

}

break;

}

?>