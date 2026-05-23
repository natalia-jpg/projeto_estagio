<?php
require '../vendor/autoload.php';
include("conexao.php");

use Dompdf\Dompdf;
use Dompdf\Options;

date_default_timezone_set('America/Sao_Paulo');

$logoUrl = "http://localhost/projeto_estagio/login/logo.png";

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$sql = "SELECT * FROM vw_produtos_mais_vendidos ORDER BY qtd_listas DESC";
$res = $conn->query($sql);

if (!$res) {
    die("Erro na consulta SQL: " . $conn->error);
}

$dataRelatorio = date("d/m/Y H:i");

$html = '
<div style="text-align:center; margin-bottom:20px;">
    <img src="'.$logoUrl.'" style="width:120px;">
</div>

<h2 style="text-align:center;">Relatório - Produtos Mais Selecionados</h2>

<p style="text-align:right; font-size:12px; margin-bottom:10px;">
    <strong>Relatório gerado em:</strong> '.$dataRelatorio.'
</p>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background:#f2f2f2; text-align:center;">
            <th>ID</th>
            <th>Produto</th>
            <th>Quantidade de Listas</th>
        </tr>
    </thead>
    <tbody>
';

while ($row = $res->fetch_assoc()) {
    $html .= '
        <tr>
            <td style="text-align:center;">'.$row['id'].'</td>
            <td>'.$row['nome'].'</td>
            <td style="text-align:center;">'.$row['qtd_listas'].'</td>
        </tr>
    ';
}

$html .= '
    </tbody>
</table>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("produtos_mais_vendidos.pdf", ["Attachment" => false]);
?>
