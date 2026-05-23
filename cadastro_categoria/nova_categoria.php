<h1>Listar categorias</h1>

<button 
onclick="location.href='?page=novo';"
style="background:#D9C4A3; color:#4E3B2F; border:none; padding:6px 12px; border-radius:6px; margin-bottom:15px;">

Nova Categoria

</button>


<form action="?page=salvar" method="POST">

<input type="hidden" name="acao" value="cadastrar">

<div class="mb-3">
<label>Nome:</label>
<input type="text" name="nome" class="form-control" required>
</div>

<div class="mb-3">
<label>Descrição:</label>
<input type="text" name="descricao" class="form-control" required>
</div>

<div class="mb-3">
<label>Status:</label>

<select name="status" class="form-control" required>
<option value="1">Ativa</option>
<option value="0">Inativa</option>
</select>

</div>

<button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
Salvar
</button>

</form>