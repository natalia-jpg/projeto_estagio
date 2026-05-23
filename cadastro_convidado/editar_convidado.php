<h1>Editar convidado</h1>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
$(document).ready(function(){
    $("#telefone").mask("(00) 00000-0000");
});
</script>

<?php
$sql = "SELECT * FROM convidado WHERE id=".$_REQUEST["id"];
$res = $conn->query($sql);
$row = $res->fetch_object();
?>

<form action="?page=salvar" method="POST">

<input type="hidden" name="acao" value="editar">
<input type="hidden" name="id" value="<?php print $row->id; ?>">


<div class="mb-3">
<label>Nome:</label>
<input type="text" name="nome" class="form-control" value="<?php print $row->nome; ?>" required>
</div>


<div class="mb-3">
<label>Email:</label>
<input type="email" name="email" class="form-control" value="<?php print $row->email; ?>" required>
</div>


<div class="mb-3">
<label>Telefone:</label>
<input type="tel" name="telefone" id="telefone" class="form-control" value="<?php print $row->telefone; ?>" required>
</div>