<H1>Novo cliente</H1>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
$(document).ready(function(){
    $('.telefone').mask('(00) 00000-0000');
});
</script>

<form action="?page=salvar" method="POST">
    <input type="hidden" name="acao" value="cadastrar">

    <div class="mb-3">
        <label>Nome da noiva:</label>
        <input type="text" name="nome_noiva" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nome do noivo:</label>
        <input type="text" name="nome_noivo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Telefone da noiva:</label>
        <input 
            type="text"
            name="telefone_noiva"
            class="form-control telefone"
            placeholder="(00) 00000-0000"
            required>
    </div>

    <div class="mb-3">
        <label>Telefone do noivo:</label>
        <input 
            type="text"
            name="telefone_noivo"
            class="form-control telefone"
            placeholder="(00) 00000-0000"
            required>
    </div>

    <div class="mb-3">
        <label>Email da noiva:</label>
        <input 
            type="email"
            name="email_noiva"
            class="form-control"
            placeholder="exemplo@email.com"
            required>
    </div>

    <div class="mb-3">
        <label>Email do noivo:</label>
        <input 
            type="email"
            name="email_noivo"
            class="form-control"
            placeholder="exemplo@email.com"
            required>
    </div>

    <div class="mb-3">
        <label>Data do casamento:</label>
        <input type="date" name="data_casamento" class="form-control" required>
    </div>

    <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Salvar
    </button>
</form>