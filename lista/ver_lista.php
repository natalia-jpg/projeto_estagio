<?php 
include("conexao.php");

$id = $_GET["id"];

$sql = "SELECT l.id, c.nome_noiva, c.nome_noivo
        FROM lista_casamento l
        JOIN cliente c ON c.id = l.cliente_id
        WHERE l.id = $id";

$res = $conn->query($sql);
$lista = $res->fetch_object();
$convidados = [];

$sqlConv = "SELECT id, nome
            FROM convidado
            WHERE status = 'ativo'
            AND lista_id = $id";

$resConv = $conn->query($sqlConv);

if(!$resConv){
    die("Erro ao buscar convidados: " . $conn->error);
}

while($c = $resConv->fetch_object()){
    $convidados[] = $c;
}
$resConv = $conn->query($sqlConv);

while($c = $resConv->fetch_object()){
    $convidados[] = $c;
}

$sql = "SELECT li.id,
               p.nome,
               li.vendido,
               c.nome as comprador
        FROM lista_itens li
        JOIN produto p ON p.id = li.produto_id
        LEFT JOIN convidado c ON c.id = li.convidado_id
        WHERE li.lista_id = $id";

$res = $conn->query($sql);
?>

<div class="card shadow-sm">
    
    <div class="card-body">

        <h4 class="text-center mb-4">
            Lista de <?= $lista->nome_noivo ?> e <?= $lista->nome_noiva ?>
        </h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>Produto</th>
                        <th>Status</th>
                        <th>Comprador</th>
                        <th style="width:280px;">Ação</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while($row = $res->fetch_object()): ?>

                        <tr>

                            <td>
                                <?= $row->nome ?>
                            </td>


                            <td>

                                <?php if($row->vendido): ?>

                                    <span class="text-success fw-bold">
                                        Comprado
                                    </span>

                                <?php else: ?>

                                    <span class="text-danger">
                                        Disponível
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>
                                <?= $row->comprador ?? "-" ?>
                            </td>


                            <td>

                                <?php if(!$row->vendido): ?>

                                    <form 
                                        method="POST"
                                        action="index.php?page=item_vendido"
                                        class="row g-2"
                                    >

                                        <input 
                                            type="hidden"
                                            name="item_id"
                                            value="<?= $row->id ?>"
                                        >

                                        <div class="col-12 col-md-8">

                                            <select 
                                                name="convidado_id"
                                                class="form-select form-select-sm"
                                                required
                                            >

                                                <option value="">
                                                    Selecionar
                                                </option>

                                                <?php foreach($convidados as $c): ?>

                                                    <option value="<?= $c->id ?>">
                                                        <?= $c->nome ?>
                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                        </div>


                                        <div class="col-12 col-md-4">

                                            <button class="btn btn-success btn-sm w-100">
                                                Comprar
                                            </button>

                                        </div>

                                    </form>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Finalizado
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>


        <div class="text-end mt-3">

            <a 
                href="index.php?page=listar_listas"
                class="btn btn-secondary btn-sm"
            >
                Voltar
            </a>

        </div>

    </div>

</div>