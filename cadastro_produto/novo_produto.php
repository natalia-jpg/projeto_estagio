<h1>Novo produto</h1>

<form action="?page=salvar" method="POST">
    <input type="hidden" name="acao" value="cadastrar">

    <div class="mb-3">
        <label>Nome:</label>
        <input
            type="text"
            name="nome"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label>Sku:</label>
        <input
            type="text"
            name="sku"
            class="form-control"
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
            placeholder="0.00"
            required>
    </div>

    <div class="mb-3">
        <label>Categoria:</label>
        <select name="categoria_id" class="form-control" required>

            <option value="">Selecione</option>

            <?php
                $sql = "SELECT * FROM categoria WHERE status=1";
                $res = $conn->query($sql);

                while($row = $res->fetch_object()){
                    print "<option value='".$row->id."'>".$row->nome."</option>";
                }
            ?>

        </select>
    </div>

    <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Salvar
    </button>

</form>