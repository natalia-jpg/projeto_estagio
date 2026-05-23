<?php

switch ($_REQUEST["acao"]) {

    case 'cadastrar':

        $nome_noiva = trim($_POST["nome_noiva"]);
        $nome_noivo = trim($_POST["nome_noivo"]);
        $telefone_noiva = trim($_POST["telefone_noiva"]);
        $telefone_noivo = trim($_POST["telefone_noivo"]);
        $email_noiva = trim($_POST["email_noiva"]);
        $email_noivo = trim($_POST["email_noivo"]);
        $data_casamento = trim($_POST["data_casamento"]);

        if (
            empty($nome_noiva) ||
            empty($nome_noivo) ||
            empty($telefone_noiva) ||
            empty($telefone_noivo) ||
            empty($email_noiva) ||
            empty($email_noivo) ||
            empty($data_casamento)
        ) {
            print "<script>alert('Preencha todos os campos obrigatórios!');</script>";
            print "<script>history.back();</script>";
            exit;
        }

        $sql = "INSERT INTO cliente
        (nome_noiva, nome_noivo, telefone_noiva, telefone_noivo, email_noiva, email_noivo, data_casamento)
        VALUES
        ('{$nome_noiva}', '{$nome_noivo}', '{$telefone_noiva}', '{$telefone_noivo}', '{$email_noiva}', '{$email_noivo}', '{$data_casamento}')";

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Cadastro com sucesso');</script>";
            print "<script>location.href='?page=listar clientes';</script>";
        } else {
            print "<script>alert('Não foi possível cadastrar');</script>";
            print "<script>location.href='?page=listar clientes';</script>";
        }

    break;


    case 'editar':

        $nome_noiva = trim($_POST["nome_noiva"]);
        $nome_noivo = trim($_POST["nome_noivo"]);
        $telefone_noiva = trim($_POST["telefone_noiva"]);
        $telefone_noivo = trim($_POST["telefone_noivo"]);
        $email_noiva = trim($_POST["email_noiva"]);
        $email_noivo = trim($_POST["email_noivo"]);
        $data_casamento = trim($_POST["data_casamento"]);

        if (
            empty($nome_noiva) ||
            empty($nome_noivo) ||
            empty($telefone_noiva) ||
            empty($telefone_noivo) ||
            empty($email_noiva) ||
            empty($email_noivo) ||
            empty($data_casamento)
        ) {
            print "<script>alert('Preencha todos os campos obrigatórios!');</script>";
            print "<script>history.back();</script>";
            exit;
        }

        $sql = "UPDATE cliente SET
        nome_noiva='{$nome_noiva}',
        nome_noivo='{$nome_noivo}',
        telefone_noiva='{$telefone_noiva}',
        telefone_noivo='{$telefone_noivo}',
        email_noiva='{$email_noiva}',
        email_noivo='{$email_noivo}',
        data_casamento='{$data_casamento}'
        WHERE id=" . $_REQUEST["id"];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Editado com sucesso');</script>";
            print "<script>location.href='?page=listar clientes';</script>";
        } else {
            print "<script>alert('Não foi possível editar');</script>";
            print "<script>location.href='?page=listar clientes';</script>";
        }

    break;


    case 'excluir':

        $sql = "UPDATE cliente SET status = 0 WHERE id=" . $_REQUEST["id"];
        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Cliente excluído com sucesso');</script>";
            print "<script>location.href='?page=listar clientes';</script>";
        } else {
            print "<script>alert('Erro ao excluir cliente');</script>";
        }

    break;
}
?>