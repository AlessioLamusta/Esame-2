<?php
$pageTitle = "Alessio - Homepage";
$css = "./css/index.min.css";

include "includes/head.php";
?>

<body>
    <div class="finestra-main">
        <?php
        include "includes/sfondo.php";
        include "includes/nav.php";
        ?>
        <main>
            <h1>
                Benvenuto sul mio sito.<br>
                Sono <strong>ALESSIO</strong>, un Web Developer Full-Stack, Graphic e Web designer.
            </h1>
            <p>
                Dal front-end al back-end, fino ad arrivare alla gestione dei dati lato Database. Se stai cercando qualcuno che sia in grado di creare dei siti <b>professionali, estetici ed efficienti</b>, sei nel posto giusto.
            </p>
            <?php include "includes/buttonContatto.php" ?>
        </main>
    </div>
    <section class="motivo">
        <h2>Perchè affidarti a me</h2>
        <ul class="lista-perchè">
            <?php foreach ($json["perche"] as $motivo) { ?>
                <li>
                    <h3><?php echo $motivo["titolo"] ?></h3>
                    <p><?php echo $motivo["descrizione"] ?></p>
                </li>
            <?php } ?>
        </ul>
        <?php include "includes/buttonContatto.php" ?>
    </section>
    <section class="servizi">
        <h2>Servizi Offerti</h2>
        <ul class="lista-servizi">
            <?php foreach ($json["servizi"] as $servizio) { ?>
                <li>
                    <a href="servizi.php#<?php echo $servizio["id"] ?>" title="Vedi servizio">
                        <h3><?php echo $servizio["titolo"] ?></h3>
                        <img src="<?php echo $servizio["immagine"] ?>" alt="Immagine">
                    </a>
                </li>
            <?php } ?>
        </ul>
    </section>
    <?php
    include "includes/footer.php";
    ?>
</body>