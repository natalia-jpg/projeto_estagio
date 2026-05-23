<h1>Listar convidados</h1>


<button 
onclick="location.href='?page=novo';"
style="background:#D9C4A3; color:#4E3B2F; border:none; padding:6px 12px; border-radius:6px; margin-bottom:15px;">

Novo Convidado

</button>


<?php

$sql = "SELECT 
            convidado.*,
            cliente.nome_noiva,
            cliente.nome_noivo
        FROM convidado
        INNER JOIN lista_casamento 
            ON convidado.lista_id = lista_casamento.id
        INNER JOIN cliente 
            ON lista_casamento.cliente_id = cliente.id
        WHERE convidado.status='ativo'";

$res = $conn->query($sql);

$qtd = $res->num_rows;


if($qtd > 0){

print "<table class='table table-hover table-striped table-bordered'>";

print "<tr>";
print "<th>Nome</th>";
print "<th>Email</th>";
print "<th>Telefone</th>";
print "<th>Lista</th>";
print "<th>Ações</th>";
print "</tr>";


while($row = $res->fetch_object()){

print "<tr>";

print "<td>".$row->nome."</td>";
print "<td>".$row->email."</td>";
print "<td>".$row->telefone."</td>";
print "<td>".$row->nome_noiva." e ".$row->nome_noivo."</td>";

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

print "<p class='alert alert-danger'>Sem convidados cadastrados!</p>";

}

?>