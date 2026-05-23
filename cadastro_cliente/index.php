<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <a class="navbar-brand" href="../menu/index.php">Lista de Casamento</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav">

                    <li class="nav-item"><a class="nav-link" href="../cadastro_usuario/index.php">Usuários</a></li>

                    <li class="nav-item"><a class="nav-link active" href="../cadastro_cliente/index.php">Clientes</a></li>

                    <li class="nav-item"><a class="nav-link" href="../cadastro_produto/index.php">Produtos</a></li>

                    <li class="nav-item"><a class="nav-link" href="../cadastro_categoria/index.php">Categorias</a></li>

                    <li class="nav-item"><a class="nav-link" href="../cadastro_convidado/index.php">Convidados</a></li>

                    <li class="nav-item"><a class="nav-link" href="../lista/index.php">Listas</a></li>

                    <li class="nav-item"><a class="nav-link" href="../relatorios/index.php">Relatórios</a></li>

                </ul>

            </div>

        </div>
    </nav>


    <div class="container">
        <div class="row">
            <div class="col mt-5">

                <?php

                    include("conexao.php");

                    switch(@$_REQUEST["page"]){

                        case "novo":
                            include("novo_cliente.php");
                        break;

                        case "listar clientes":
                            include("listar_cliente.php");
                        break;

                        case "salvar":
                            include("salvar_cliente.php");
                        break;

                        case "editar":
                            include("editar_cliente.php");
                        break;

                        default:
                            include("listar_cliente.php");
                    }

                ?>

            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>