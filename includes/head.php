<?php

/**
 * Inserisco il json nell'header comune a tutte le pagine
 */
$json = (isset($json)) ? $json : json_decode(file_get_contents("dati.json"), true); // Per non ricaricarlo in caso di json già caricato (es. in pagina elemento.php)
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sito PHP">
    <title><?php echo $pageTitle ?></title>
    <link rel="stylesheet" href="./css/stile.min.css">
    <link rel="stylesheet" href="<?php echo $css ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
</head>