<h3>Listas Criadas</h3>

<?php
include("conexao.php");

$sql = "SELECT l.id,
               c.nome_noiva,
               c.nome_noivo,
               l.data_criacao
        FROM lista_casamento l 
        JOIN cliente c ON l.cliente_id = c.id
        WHERE l.status = 1";

$res = $conn->query($sql);

if(!$res){
    die("Erro na consulta SQL: " . $conn->error);
}

if($res->num_rows > 0){
    print "<table class='table table-striped'>";
    print "<tr>";
    print "<th>Noiva</th>";
    print "<th>Noivo</th>";
    print "<th>Data de criação</th>";
    print "<th>Ações</th>";
    print "</tr>";

    while($row = $res->fetch_object()){
        
        $data = $row->data_criacao;

        if (!empty($data) && $data != "0000-00-00" && $data != "0000-00-00") {
            $dataFormatada = date("d/m/Y", strtotime($data));
        } else {
            $dataFormatada = "-";
        }

        print "<tr>";
        print "<td>{$row->nome_noiva}</td>";
        print "<td>{$row->nome_noivo}</td>";
        print "<td>{$dataFormatada}</td>";

        print "<td>
                <a href='index.php?page=ver_lista&id={$row->id}' 
                   class='btn btn-sm' style='background:#4E3B2F; color:white; border:none;'>Ver Itens</a>

                <a href='index.php?page=listar_listas&excluir={$row->id}'
                   onclick=\"return confirm('Tem certeza que deseja excluir esta lista?');\"
                   class='btn btn-sm' style='background:#C48A89; color:white; border:none;'>
                   Excluir
                </a>
              </td>";

        print "</tr>";
    }

    print "</table>";
}else{
    print "<p>Nenhuma lista encontrada.</p>";
}
?>
