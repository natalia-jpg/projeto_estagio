<h1>Editar categoria</h1>

<?php

$sql = "SELECT * FROM categoria WHERE id=".$_REQUEST["id"];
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
<label>Descrição:</label>
<input type="text" name="descricao" class="form-control" value="<?php print $row->descricao; ?>" required>
</div>

<div class="mb-3">
<label>Status:</label>

<select name="status" class="form-control" required>

<option value="1" <?php if($row->status==1) print "selected"; ?>>Ativa</option>

<option value="0" <?php if($row->status==0) print "selected"; ?>>Inativa</option>

</select>

</div>

<button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
Salvar
</button>

</form>