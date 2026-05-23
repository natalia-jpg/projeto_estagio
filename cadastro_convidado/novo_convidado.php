<h1>Novo convidado</h1>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
$(document).ready(function(){
    $("#telefone").mask("(00) 00000-0000");
});
</script>


<form action="?page=salvar" method="POST">

<input type="hidden" name="acao" value="cadastrar">


<div class="mb-3">
<label>Nome:</label>
<input type="text" name="nome" class="form-control" required>
</div>


<div class="mb-3">
<label>Email:</label>
<input type="email" name="email" class="form-control" required>
</div>


<div class="mb-3">
<label>Telefone:</label>
<input type="tel" name="telefone" id="telefone" class="form-control" placeholder="(44) 99999-9999" required>
</div>


<div class="mb-3">

<label>Lista:</label>

<select name="lista_id" class="form-control" required>

<option value="">Selecione</option>

<?php

$sql_lista = "SELECT 
                lista_casamento.id,
                cliente.nome_noiva,
                cliente.nome_noivo
              FROM lista_casamento
              INNER JOIN cliente
              ON lista_casamento.cliente_id = cliente.id
              WHERE lista_casamento.status = 1";

$res_lista = $conn->query($sql_lista);

while($lista = $res_lista->fetch_object()){

print "<option value='".$lista->id."'>
        ".$lista->nome_noiva." e ".$lista->nome_noivo."
       </option>";

}

?>

</select>

</div>


<button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
Salvar
</button>

</form>