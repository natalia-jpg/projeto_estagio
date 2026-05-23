<H1>Editar cliente</H1>
<?php
    $sql = "SELECT * FROM cliente WHERE id=".$_REQUEST["id"];
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>
<form action= "?page=salvar" method= "POST">
    <input type="hidden" name="acao" value="editar" >
    <input type="hidden" name="id" value="<?php print $row->id; ?>" >
    <div class="mb-3">
        <label>Nome da noiva:</label>
        <input type="text" name="nome_noiva" class="form-control" value="<?php print $row->nome_noiva; ?>">
    </div>
    <div class="mb-3">
        <label>Nome do noivo:</label>
        <input type="text" name="nome_noivo" class="form-control" value="<?php print $row->nome_noivo; ?>">
    </div>
    <div class="mb-3">
        <label>Telefone da noiva:</label>
        <input type="tel" name="telefone_noiva" class="form-control" value="<?php print $row->telefone_noiva; ?>">
    </div>
    <div class="mb-3">
        <label>Telefone do noivo:</label>
        <input type="tel" name="telefone_noivo" class="form-control" value="<?php print $row->telefone_noivo; ?>">
    </div>
     <div class="mb-3">
        <label>Email da noiva:</label>
        <input type="email" name="email_noiva" class="form-control" value="<?php print $row->email_noiva; ?>">
    </div>
     <div class="mb-3">
        <label>Email do noivo:</label>
        <input type="email" name="email_noivo" class="form-control" value="<?php print $row->email_noivo; ?>">
    </div>
    <div class="mb-3">
        <label>Data do casamento:</label>
        <input type="date" name="data_casamento" class="form-control" value="<?php print $row->data_casamento; ?>">
    
    <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Salvar
    </button>

</form>