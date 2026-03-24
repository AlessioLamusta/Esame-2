<?php
ini_set("auto_detect_line_endings", true); // Per il fine linea su MAC 

require_once('includes/Utility.php');

use MieClassi\Utility as UT;

$inviato = UT::richiestaHTTP("inviato"); //Vedo se il form è stato inviato
$inviato = ($inviato == null || $inviato != 1) ? false : true;



if ($inviato) {
    $valido = 0;
    //Recupero i dati
    $nome = UT::richiestaHTTP("nome");
    $cognome = UT::richiestaHTTP("cognome");
    $email = UT::richiestaHTTP("email");
    $telefono = UT::richiestaHTTP("telefono");
    $oggetto = UT::richiestaHTTP("oggetto");
    $testo = UT::richiestaHTTP("testo");
    $dati_personali = UT::richiestaHTTP("dati_personali");
    $checked = ($dati_personali == "si") ? true : false;

    $clsErrore = ' class="errore" ';


    //VALIDO I DATI
    if (($nome != "") && UT::controllaRangeStringa($nome, 0, 25)) {
        $clsErroreNome = "";
    } else {
        $valido++;
        $clsErroreNome = $clsErrore;
        $nome = "";
    }

    if (($cognome != "") && UT::controllaRangeStringa($cognome, 0, 25)) {
        $clsErroreCognome = "";
    } else {
        $valido++;
        $clsErroreCognome = $clsErrore;
        $cognome = "";
    }

    if (($email != "") && UT::controllaRangeStringa($email, 10, 100) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $clsErroreEmail = "";
    } else {
        $valido++;
        $clsErroreEmail = $clsErrore;
        $email = "";
    }

    if (($telefono != "") && UT::controllaRangeStringa($telefono, 5, 20)) {
        $clsErroreTelefono = "";
    } else {
        $valido++;
        $clsErroreTelefono = $clsErrore;
        $telefono = "";
    }

    if (($oggetto != "") && UT::controllaRangeStringa($oggetto, 4, 100)) {
        $clsErroreOggetto = "";
    } else {
        $valido++;
        $clsErroreOggetto = $clsErrore;
        $oggetto = "";
    }

    if (($testo != "") && UT::controllaRangeStringa($testo, 0, 500)) {
        $clsErroreTesto = "";
    } else {
        $valido++;
        $clsErroreTesto = $clsErrore;
        $testo = "";
    }

    if (($dati_personali != "") && $checked) {
        $clsErroreDati_personali = "";
        $checked = "checked";
    } else {
        $valido++;
        $clsErroreDati_personali = $clsErrore;
        $dati_personali = "";
    }

    $inviato = ($valido == 0) ? true : false;
} else {

    $nome = "";
    $cognome = "";
    $email = "";
    $telefono = "";
    $oggetto = "";
    $testo = "";
    $dati_personali = "";

    $clsErroreNome = "";
    $clsErroreCognome = "";
    $clsErroreEmail = "";
    $clsErroreTelefono = "";
    $clsErroreOggetto = "";
    $clsErroreTesto = "";
    $clsErroreDati_personali = "";
    $checked = "";
}

$pageTitle = "Alessio - Contatti";
$css = "./css/contatti.min.css";
include "includes/head.php";

?>

<body>
    <div class="finestra-main">
        <?php
        include "includes/sfondo.php";
        include "includes/nav.php"; ?>
        <main>
            <h1>Contatti</h1>
            <ul class="contatti">
                <li>
                    <h2>Email <i class="fas fa-envelope"></i></h2>
                    <a href="mailto:<?php echo $json["mail"]; ?>"><?php echo $json["mail"]; ?></a>
                </li>
                <li>
                    <h2>Telefono <i class="fas fa-phone"></i></h2>
                    <a href="tel:+39<?php echo $json["telefono"]; ?>">+39 <?php echo $json["telefono"]; ?></a>
                </li>
            </ul>
        </main>
    </div>
    <section class="richiedi-info">
        <h2 id="titolo-form">Richiedi Informazioni <i class="fas fa-info-circle"></i></h2>
        <?php if ($inviato) { ?>
            <p id="risposta">Dati inviati correttamente</p>
        <?php } ?>
        <form action="contatti.php?inviato=1#titolo-form" novalidate method="POST">
            <fieldset>
                <label for="nome" <?php echo $clsErroreNome; ?>>Nome <span>*</span></label>
                <input type="text" id="nome" name="nome" placeholder="Nome" required maxlength="25" value="<?php echo $nome; ?>">

                <label for="cognome" <?php echo $clsErroreCognome; ?>>Cognome<span>*</span></label>
                <input type="text" id="cognome" name="cognome" placeholder="Cognome" maxlength="25" value="<?php echo $cognome; ?>">

                <label for="email" <?php echo $clsErroreEmail; ?>>E-mail <span>*</span></label>
                <input type="email" id="email" name="email" placeholder="E-mail" required maxlength="40" minlength="10" value="<?php echo $email; ?>">

                <label for="telefono" <?php echo $clsErroreTelefono; ?>>Telefono <span>*</span> </label>
                <input type="tel" id="telefono" name="telefono" placeholder="Telefono" required maxlength="20" minlength="5" value="<?php echo $telefono; ?>">


                <label for="oggetto" <?php echo $clsErroreOggetto; ?>>Oggetto <span>*</span></label>
                <input type="text" id="oggetto" name="oggetto" placeholder="Oggetto" required maxlength="100" value="<?php echo $oggetto; ?>">

                <label for="testo" <?php echo $clsErroreTesto; ?>>Richiesta <span>*</span></label>
                <textarea id="testo" name="testo" placeholder="Richiesta" required maxlength="500"><?php echo $testo; ?></textarea>


            </fieldset>
            <div class="dati-personali">
                <input type="checkbox" id="dati-personali" name="dati_personali" value="si" required <?php echo $checked ?>>
                <label for="dati-personali" <?php echo $clsErroreDati_personali; ?>><span>*</span> Accetto il trattamento dei dati personali</label>
            </div>

            <div class="pulsanti">
                <button type="reset">Reset</button>
                <button type="submit">Richiedi</button>
            </div>
        </form>
    </section>


    <?php
    include "includes/footer.php";

    // ############# Scrittura su File ###################
    if ($inviato) {
        $str = "Nome: %s" . chr(10) .
            "Cognome: %s" . chr(10) .
            "E-Mail: %s" . chr(10) .
            "Telefono: %s" . chr(10) .
            "Oggetto: %s" . chr(10) .
            "Testo:" . chr(10) . "%s" . chr(10);
        $str = sprintf($str, $nome, $cognome, $email, $telefono, $oggetto, $testo);
        $file = 'modulocontatto.txt';
        $str = chr(10) . $str . chr(10) . str_repeat("-", 30) . chr(10);
        $rit = UT::scriviTesto($file, $str);
    }
    ?>
</body>