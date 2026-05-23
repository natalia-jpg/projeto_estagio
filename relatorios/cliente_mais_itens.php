<?php
include("conexao.php");

$sql = "SELECT * FROM vw_cliente_mais_itens ORDER BY total_produtos DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clientes com Mais Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

    <h2>Clientes com Mais Produtos nas Listas</h2>

    <a href="pdf_cliente_mais_itens.php" class="btn my-3" style="background:#C48A89; color:white; border:none;">Exportar PDF</a>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>ID da Lista</th>
                <th>Cliente</th>
                <th>Total de Produtos</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row["lista_id"]; ?></td>
                    <td><?php echo $row["cliente"]; ?></td>
                    <td><?php echo $row["total_produtos"]; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>
