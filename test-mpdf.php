<?php
require_once __DIR__ . '/vendor/autoload.php';
use Mpdf\Mpdf;

$mpdf = new Mpdf();
$mpdf->WriteHTML('<h1>Hello, mPDF is working!</h1><p>This test confirms your setup is correct.</p>');
$mpdf->Output('test.pdf', \Mpdf\Output\Destination::INLINE);
