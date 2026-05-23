<?php
include("verifica_admin.php"); 

switch ($_REQUEST["acao"]) {

    case 'cadastrar':

        $nome = trim($_POST["nome"]);
        $email = trim($_POST["email"]);
        $senhaTexto = trim($_POST["senha"]);
        $admin = $_POST["admin"] ?? 0;


        if(empty($nome) || empty($email) || empty($senhaTexto)){
            print "<script>alert('Preencha todos os campos!');</script>";
            print "<script>history.back();</script>";
            exit;
        }

        $senha = password_hash($senhaTexto, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, email, senha, ativo, admin)
                VALUES ('{$nome}', '{$email}', '{$senha}', 1, '{$admin}')";

        $res = $conn->query($sql);

        if($res){
            print "<script>alert('Usuário cadastrado com sucesso!');</script>";
            print "<script>location.href='?page=listar';</script>";
        } else {
            print "<script>alert('Erro ao cadastrar!');</script>";
        }

    break;


    case 'editar':

        $id = $_POST["id"];
        $nome = trim($_POST["nome"]);
        $email = trim($_POST["email"]);
        $senha = trim($_POST["senha"]);
        $admin = $_POST["admin"] ?? 0;


        // validação simples
        if(empty($nome) || empty($email)){
            print "<script>alert('Preencha todos os campos!');</script>";
            print "<script>history.back();</script>";
            exit;
        }


        if(!empty($senha)){
            $senha = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "UPDATE usuarios SET 
                        nome='{$nome}', 
                        email='{$email}', 
                        senha='{$senha}', 
                        admin='{$admin}' 
                    WHERE id={$id}";
        } else {

            $sql = "UPDATE usuarios SET 
                        nome='{$nome}', 
                        email='{$email}', 
                        admin='{$admin}' 
                    WHERE id={$id}";
        }

        $res = $conn->query($sql);

        if($res){
            print "<script>alert('Usuário editado com sucesso!');</script>";
            print "<script>location.href='?page=listar';</script>";
        } else {
            print "<script>alert('Erro ao editar!');</script>";
        }

    break;


    case 'excluir':

        session_start();

        $idParaExcluir = $_REQUEST["id"];
        $idLogado = $_SESSION["usuario_id"];


        if ($idParaExcluir == $idLogado) {
            print "<script>alert('Você não pode excluir seu próprio usuário!');</script>";
            print "<script>location.href='?page=listar';</script>";
            exit;
        }

        $sql = "UPDATE usuarios SET ativo = 0 WHERE id={$idParaExcluir}";
        $res = $conn->query($sql);

        if ($res) {
            print "<script>alert('Usuário excluído com sucesso');</script>";
        } else {
            print "<script>alert('Erro ao excluir');</script>";
        }

        print "<script>location.href='?page=listar';</script>";

    break;

}
?>