<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listas de Casamento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Listas de Casamento</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">

            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.php">Home</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="index.php?page=criar_lista">Criar Lista</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="index.php?page=listar_listas">Listar Listas</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="../menu/index.php">Voltar ao Menu Geral</a>
            </li>

          </ul>
        </div>
      </div>
    </nav>

    <div class="container">
      <div class="row">
        <div class="col mt-5">

        <?php
          session_start();

          include("conexao.php");
          
          if (isset($_GET["excluir"])) {

          $id = intval($_GET["excluir"]);

          $conn->query("UPDATE lista_casamento SET status = 0 WHERE id = $id")
          or die("Erro ao atualizar lista: " . $conn->error);

          $conn->query("UPDATE lista_itens SET status = 0 WHERE lista_id = $id")
          or die("Erro ao atualizar itens: " . $conn->error);

          echo "<script>alert('Lista excluída com sucesso!'); location.href='index.php?page=listar_listas';</script>";
          exit;
          }


          switch(@$_REQUEST["page"]){
            case "criar_lista":
              include("criar_lista.php");
            break;

            case "salvar_lista":
              include("salvar_lista.php");
            break;

            case "listar_listas":
              include("listar_lista.php");
            break;

            case "ver_lista":
              include("ver_lista.php");
            break;

            case "editar_lista":
              include("editar_lista.php");
            break;

            case "item_vendido":
             include("item_vendido.php");
            break;

             default:
                    print "<h3>Bem-vindo à criação de lista!</h3>";
          }
        ?>

        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>