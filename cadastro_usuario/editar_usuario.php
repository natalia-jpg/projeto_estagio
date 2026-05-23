<?php include("verifica_admin.php");?>

<h1>Editar Usuário</h1>

<?php
$sql = "SELECT * FROM usuarios WHERE id=".$_REQUEST["id"];
$res = $conn->query($sql);
$row = $res->fetch_object();
?>

<form action="?page=salvar" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id" value="<?= $row->id ?>">

    <div class="mb-3">
        <label>Nome:</label>
        <input type="text" name="nome" class="form-control" value="<?= $row->nome ?>" required>
    </div>

    <div class="mb-3">
        <label>Email:</label>
        <input 
            type="email" 
            name="email" 
            class="form-control"
            value="<?= $row->email ?>"
            placeholder="exemplo@email.com"
            required>
    </div>

    <div class="mb-3">
        <label>Senha (deixe em branco para não alterar):</label>
        <input type="password" name="senha" class="form-control" minlength="6">
    </div>

    <div class="mb-3">
        <label>Administrador?</label>
        <select name="admin" class="form-control" required>
            <option value="0" <?= ($row->admin == 0 ? 'selected' : '') ?>>Não</option>
            <option value="1" <?= ($row->admin == 1 ? 'selected' : '') ?>>Sim</option>
        </select>
    </div>

    <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Salvar
    </button>
</form>