<?php
require '../vendor/autoload.php';
include("conexao.php");

use Dompdf\Dompdf;
use Dompdf\Options;

$logoUrl = "http://localhost/projeto_estagio/login/logo.png";

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

date_default_timezone_set('America/Sao_Paulo'); 
$dataCriacao = date('d/m/Y H:i:s');

$sql = "SELECT * FROM vw_produtos_mais_vendidos ORDER BY qtd_listas ASC";
$res = $conn->query($sql);

if (!$res) {
    die("Erro ao consultar banco: " . $conn->error);
}

$html = '
<div style="text-align:center; margin-bottom:20px;">
    <img src="'.$logoUrl.'" style="width:120px;">
</div>

<h2 style="text-align:center;">Relatório - Produtos Menos Selecionados</h2>

<p style="text-align:right; font-size:12px; margin-top:-10px;">
    <strong>Gerado em:</strong> '.$dataCriacao.'
</p>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background:#f2f2f2;">
            <th>ID</th>
            <th>Produto</th>
            <th>Qtd. de Listas</th>
        </tr>
    </thead>
    <tbody>
';

while($row = $res->fetch_assoc()) {
    $html .= '
        <tr>
            <td>'.$row['id'].'</td>
            <td>'.$row['nome'].'</td>
            <td>'.$row['qtd_listas'].'</td>
        </tr>';
}

$html .= '
    </tbody>
</table>
';

$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();
$dompdf->stream("produtos_menos_selecionados.pdf", ["Attachment" => false]);
