<?php
session_start();
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$dompdf->loadHtml('<h1>PDF Teste</h1>');
$dompdf->render();
$dompdf->stream("teste.pdf");
?>