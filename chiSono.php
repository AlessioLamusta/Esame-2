<?php
$pageTitle = "Alessio - Chi Sono";
$css = "./css/chiSono.min.css";

include "includes/head.php";
?>

<body>
    <div class="finestra-main">
        <?php
        include "includes/sfondo.php";
        include "includes/nav.php"; ?>
        <main>
            <h1>CHI SONO</h1>
            <div class="content">
                <p>Mi chiamo <strong>Alessio Lamusta</strong>. Sono un Web Developer Full Stack con un forte focus sull'efficienza e il design. Durante i miei studi ed esperienze ho consolidato l'uso di HTML5 e CSS3 (Sass) per lo sviluppo di interfacce responsive integrando le competenze grafiche con Photoshop. Gestisco il versionamento del codice con Git e le logiche di back-end attraverso PHP. Ho creato questo sito per dare ai miei potenziali clienti un'idea sulle mie conoscenze ed esperienze nell'ambito della Programmazione Web, perciò fatti pure un giro nel mio sito e contattami per qualisai informazione.
                </p>
                <img src="<?php echo $json["miaFoto"] ?>" alt="Foto" title="Mia foto">
            </div>
            <?php include "includes/buttonContatto.php" ?>
        </main>
    </div>


    <?php
    include "includes/footer.php";
    ?>
</body>