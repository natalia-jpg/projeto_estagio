<h1>Listar clientes</h1>


<button 
    onclick="location.href='?page=novo';"
    style="background:#D9C4A3; color:#4E3B2F; border:none; padding:6px 12px; border-radius:6px; margin-bottom:15px;">

    Novo Cliente

</button>


<?php 

$sql = "SELECT * FROM cliente WHERE status = 1";

$res = $conn->query($sql);

$qtd = $res->num_rows;


if($qtd > 0){

    print "<table class='table table-hover table-striped table-bordered'>";

    print "<tr>";
    print "<th>Nome da noiva</th>";
    print "<th>Nome do noivo</th>";
    print "<th>Telefone da noiva</th>";
    print "<th>Telefone do noivo</th>";
    print "<th>Email da noiva</th>";
    print "<th>Email do noivo</th>";
    print "<th>Data do casamento</th>";
    print "<th>Ações</th>";
    print "</tr>";


    while($row = $res->fetch_object()){

        print "<tr>";

        print "<td>".$row->nome_noiva."</td>";

        print "<td>".$row->nome_noivo."</td>";

        print "<td>".$row->telefone_noiva."</td>";

        print "<td>".$row->telefone_noivo."</td>";

        print "<td>".$row->email_noiva."</td>";

        print "<td>".$row->email_noivo."</td>";

        print "<td>".date('d/m/Y', strtotime($row->data_casamento))."</td>";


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

    print "<p class='alert alert-danger'>Sem clientes cadastrados!</p>";

}
?>