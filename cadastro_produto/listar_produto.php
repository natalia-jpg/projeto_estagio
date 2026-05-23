<h1>Listar produtos</h1>


<button 
    onclick="location.href='?page=novo';"
    style="background:#D9C4A3; color:#4E3B2F; border:none; padding:6px 12px; border-radius:6px; margin-bottom:15px;">

    Novo Produto

</button>


<?php 

$sql = "SELECT produto.*, categoria.nome as categoria
        FROM produto
        LEFT JOIN categoria
        ON produto.categoria_id = categoria.id
        WHERE produto.status=1";

$res = $conn->query($sql);
$qtd = $res->num_rows;


if($qtd > 0){

    print "<table class='table table-hover table-striped table-bordered'>";

    print "<tr>";
    print "<th>Nome</th>";
    print "<th>Sku</th>";
    print "<th>Preço unitário</th>";
    print "<th>Categoria</th>";
    print "<th>Ações</th>";
    print "</tr>";


    while($row = $res->fetch_object()){

        print "<tr>";

        print "<td>".$row->nome."</td>";

        print "<td>".$row->sku."</td>";

        print "<td>".$row->preco_unit."</td>";

        print "<td>".$row->categoria."</td>";


        print "<td>

            <button onclick=\"location.href='?page=editar&id=".$row->id."';\" 
            style='background:#7A5F4C; color:white; border:none; padding:6px 12px; border-radius:6px; margin-right:4px;'>

                Editar

            </button>


            <button onclick=\"if(confirm('Deseja excluir?')){location.href='?page=salvar&acao=excluir&id=".$row->id."';}\" 
            style='background:#C48A89; color:white; border:none; padding:6px 12px; border-radius:6px;'>

                Excluir

            </button>

        </td>";

        print "</tr>";
    }

    print "</table>";

}else{

    print "<p class='alert alert-danger'>Sem produtos cadastrados!</p>";

}
?>