<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   

<h1> Somativa em pdf</h1>

<embed src="somativa2_avaliaca.pdf" type="application/pdf" width="600" height="400">


<?php 

$file = 'somativa2_avaliacao.pdf';

if(file_exists($file)) {
    header('Content-Type: applicatio/pdf');
    header('Content-Disposition: inline; filename="'basename($file) . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');
    @readfile($file);
} else {
    echo "Arquivo nao encotrado.";
}


</body>
</html>