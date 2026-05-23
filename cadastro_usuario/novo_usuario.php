<?php include("verifica_admin.php"); ?>

<h1>Novo Usuário</h1>

<form action="?page=salvar" method="POST">
    <input type="hidden" name="acao" value="cadastrar">

    <div class="mb-3">
        <label>Nome:</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email:</label>
        <input 
            type="email" 
            name="email" 
            class="form-control"
            placeholder="exemplo@email.com"
            required>
    </div>

    <div class="mb-3">
        <label>Senha:</label>
        <input type="password" name="senha" class="form-control" minlength="6" required>
    </div>

    <div class="mb-3">
        <label>Administrador?</label>
        <select name="admin" class="form-control" required>
            <option value="0">Não</option>
            <option value="1">Sim</option>
        </select>
    </div>

    <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Salvar
    </button>
</form>