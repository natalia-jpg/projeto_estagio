<h1>Editar produto</h1>

<?php
$sql = "SELECT * FROM produto WHERE id=".$_REQUEST["id"];
$res = $conn->query($sql);
$row = $res->fetch_object();
?>

<form action="?page=salvar" method="POST">

    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id" value="<?php print $row->id; ?>">

    <div class="mb-3">
        <label>Nome:</label>
        <input
            type="text"
            name="nome"
            class="form-control"
            value="<?php print $row->nome; ?>"
            required>
    </div>

    <div class="mb-3">
        <label>Sku:</label>
        <input
            type="text"
            name="sku"
            class="form-control"
            value="<?php print $row->sku; ?>"
            required>
    </div>

    <div class="mb-3">
        <label>Preço Unitário:</label>
        <input
            type="number"
            name="preco_unit"
            class="form-control"
            step="0.01"
            min="0"
            value="<?php print $row->preco_unit; ?>"
            required>
    </div>

    <div class="mb-3">
        <label>Categoria:</label>

        <select name="categoria_id" class="form-control" required>

            <option value="">Selecione</option>

            <?php
                $sql_cat = "SELECT * FROM categoria WHERE status=1";
                $res_cat = $conn->query($sql_cat);

                while($cat = $res_cat->fetch_object()){

                    if($cat->id == $row->categoria_id){
                        print "<option value='".$cat->id."' selected>".$cat->nome."</option>";
                    }else{
                        print "<option value='".$cat->id."'>".$cat->nome."</option>";
                    }

                }
            ?>

        </select>

    </div>

    <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Salvar
    </button>

</form>