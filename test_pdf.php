<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/vendor/pdfparser/autoload.php';

use Smalot\PdfParser\Parser;

echo "Library loaded<br>";

$parser = new Parser();
echo "Parser OK<br>";

$pdf = $parser->parseFile(__DIR__ . '/uploads/contoh.pdf');

echo nl2br($pdf->getText());
