<?php
$pageTitle = "Alessio - Portfolio";
$css = "./css/portfolio.min.css";

include "includes/head.php";
?>

<body>
    <div class="finestra-main">
        <?php
        include "includes/sfondo.php";
        include "includes/nav.php"; ?>
        <main>
            <h1>PORTFOLIO</h1>
            <ul class="lavori">
                <?php foreach ($json["lavori"] as $lavoro) { ?>
                    <li class="lavoro"
                        style="background-image: url(<?php echo $lavoro["immagine"] ?>)">
                        <h2><?php echo $lavoro["titolo"] ?></h2>
                        <a href="elemento.php?id=<?php echo $lavoro["id"] ?>" class="button">Scopri di più</a>
                    </li>
                <?php } ?>
            </ul>
        </main>
    </div>
    <?php
    include "includes/footer.php";
    ?>
</body>