<?php

require_once('includes/Utility.php');

use MieClassi\Utility as UT;

$json = json_decode(file_get_contents("dati.json"), true);
$id = UT::richiestaHTTP("id"); // Mi estragg dal $GET il nome del lavoro per metterlo nel title, perchè il json lo leggo dopo nell'include e uso questa variabile univoca come ricerca

$lavori = $json["lavori"]; //metto solo l'array che mi serve
$indice = array_search($id, array_column($lavori, 'id')); //cerco l'indice dell'elemento dell'array tramite il titolo

$lavoro_trovato = $lavori[$indice];

$titolo = $lavoro_trovato['titolo'];
$data = $lavoro_trovato["data"];
$immagine = $lavoro_trovato['immagine'];
$testo = $lavoro_trovato['testo'];

$pageTitle = "Alessio - " . $titolo;
$css = "./css/elemento.min.css";
include "includes/head.php";


?>

<body>
    <div class="finestra-main">
        <?php
        include "includes/sfondo.php";
        include "includes/nav.php"; ?>
        <main>
            <h1><?php echo $titolo; ?></h1>
            <p class="data"><?php echo $data; ?></p>
            <div class="content">
                <p><?php echo $testo; ?></p>
                <img src="<?php echo $immagine; ?>" alt="immagine">
            </div>
            <?php include "includes/buttonContatto.php"; ?>
        </main>
    </div>
    <section class="portfolio">
        <h2>ALTRI LAVORI</h2>
        <ul class="lavori">
            <?php foreach ($lavori as $lavoro) {
                if ($lavoro["id"] == $id) {
                } else { ?>
                    <li class="lavoro"
                        style="background-image: url(<?php echo $lavoro["immagine"] ?>)">
                        <h3><?php echo $lavoro["titolo"] ?></h3>
                        <a href="elemento.php?id=<?php echo $lavoro["id"] ?>" class="button">Scopri di più</a>
                    </li>
            <?php }
            } ?>
        </ul>
    </section>

    <?php
    include "includes/footer.php";
    ?>
</body>