<?php
require_once "../vendor/autoload.php";
include("conexao.php");

date_default_timezone_set('America/Sao_Paulo'); // ← AQUI

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$logoUrl = "http://localhost/projeto_estagio/login/logo.png";

$sql = "SELECT * FROM vw_cliente_mais_itens ORDER BY total_produtos DESC";
$res = $conn->query($sql);

if(!$res){
    die("Erro na consulta SQL: " . $conn->error);
}

$dataRelatorio = date("d/m/Y H:i");

$html = '
<div style="text-align:center;">
    <img src="'.$logoUrl.'" style="width:120px; margin-bottom:20px;">
</div>

<h2 style="text-align:center;">Clientes com Mais Produtos nas Listas</h2>

<p style="text-align:right; font-size:12px; margin-bottom:10px;">
    <strong>Relatório gerado em:</strong> '.$dataRelatorio.'
</p>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background:#f2f2f2; text-align:center;">
            <th>ID da Lista</th>
            <th>Cliente</th>
            <th>Total de Produtos</th>
        </tr>
    </thead>
    <tbody>';

while($row = $res->fetch_assoc()) {

    $html .= '
        <tr>
            <td style="text-align:center;">'. $row["lista_id"] .'</td>
            <td>'. $row["cliente"] .'</td>
            <td style="text-align:center;">'. $row["total_produtos"] .'</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();
$dompdf->stream("clientes_mais_produtos.pdf", ["Attachment" => false]);
