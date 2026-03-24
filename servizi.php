<?php
$pageTitle = "Alessio - Servizi";
$css = "./css/servizi.min.css";

include "includes/head.php";
?>

<body>
    <div class="finestra-main">
        <?php
        include "includes/sfondo.php";
        include "includes/nav.php"; ?>
        <main>
            <h1>SERVIZI OFFERTI</h1>
            <ul class="servizi">
                <?php foreach ($json["servizi"] as $servizio) { ?>
                    <li id="<?php echo $servizio["id"]; ?>" class="servizio">
                        <h2><?php echo $servizio["titolo"] ?></h2>
                        <div class="content">
                            <img src="<?php echo $servizio["immagine"] ?>" alt="Immagine">
                            <p><?php echo $servizio["testo"] ?></p>
                        </div>
                        <?php include "includes/buttonContatto.php" ?>
                    </li>

                <?php } ?>
            </ul>
        </main>
    </div>

    <?php
    include "includes/footer.php";
    ?>
</body>