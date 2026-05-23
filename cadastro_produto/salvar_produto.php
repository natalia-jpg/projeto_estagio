<?php

switch ($_REQUEST["acao"]){

    case 'cadastrar':

        $nome = trim($_POST["nome"]);
        $sku = trim($_POST["sku"]);
        $preco_unit = trim($_POST["preco_unit"]);
        $categoria_id = trim($_POST["categoria_id"]);

        if(
            empty($nome) ||
            empty($sku) ||
            empty($preco_unit) ||
            empty($categoria_id)
        ){
            print "<script>alert('Preencha todos os campos obrigatórios!');</script>";
            print "<script>history.back();</script>";
            exit;
        }

        $sql = "INSERT INTO produto
        (nome, sku, preco_unit, categoria_id)
        VALUES
        ('{$nome}','{$sku}','{$preco_unit}','{$categoria_id}')";

        $res = $conn->query($sql);

        if($res==true){
            print "<script>alert('Cadastro com sucesso');</script>";
            print "<script>location.href='?page=listar produtos';</script>";
        }else{
            print "<script>alert('Não foi possível cadastrar');</script>";
            print "<script>location.href='?page=listar produtos';</script>";
        }

    break;


    case 'editar':

        $nome = trim($_POST["nome"]);
        $sku = trim($_POST["sku"]);
        $preco_unit = trim($_POST["preco_unit"]);
        $categoria_id = trim($_POST["categoria_id"]);

        if(
            empty($nome) ||
            empty($sku) ||
            empty($preco_unit) ||
            empty($categoria_id)
        ){
            print "<script>alert('Preencha todos os campos obrigatórios!');</script>";
            print "<script>history.back();</script>";
            exit;
        }

        $sql = "UPDATE produto SET
        nome='{$nome}',
        sku='{$sku}',
        preco_unit='{$preco_unit}',
        categoria_id='{$categoria_id}'
        WHERE id=".$_REQUEST["id"];

        $res = $conn->query($sql);

        if($res==true){
            print "<script>alert('Editado com sucesso');</script>";
            print "<script>location.href='?page=listar produtos';</script>";
        }else{
            print "<script>alert('Não foi possível editar');</script>";
            print "<script>location.href='?page=listar produtos';</script>";
        }

    break;


    case 'excluir':

        $sql = "UPDATE produto SET status = 0 WHERE id=".$_REQUEST["id"];
        $res = $conn->query($sql);

        if($res==true){
            print "<script>alert('Produto excluído com sucesso');</script>";
            print "<script>location.href='?page=listar produtos';</script>";
        }else{
            print "<script>alert('Erro ao excluir produto');</script>";
        }

    break;
}
?>