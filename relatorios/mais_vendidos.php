<?php
include("conexao.php");

$sql = "SELECT * FROM vw_produtos_mais_vendidos ORDER BY qtd_listas DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos Mais Selecionados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <h2>Produtos Mais Selecionados</h2>

    <a href="pdf_mais_vendidos.php" class="btn my-3" style="background:#C48A89; color:white; border:none;">Exportar PDF</a>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Qtd. de Listas</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["nome"]; ?></td>
                    <td><?php echo $row["qtd_listas"]; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>
