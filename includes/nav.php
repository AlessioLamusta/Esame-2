<!-- Barra Nav  -->
<header>
    <div class="finestra-nav">
        <div class="logo">
            <a href="./index.php"><img src="<?php echo $json["pathLogo"] ?>" alt="logo"></a>
        </div>
        <nav class="menu">
            <i class="fas fa-bars fa-2x"></i>
            <ul class="sottomenu">
                <?php
                foreach ($json["menu"] as $li) {
                    if ($li["testo"] != "CONTATTI") {
                        echo (
                            '<li><a href="' . $li["link"] . '">' . $li["testo"] . '</a></li>'
                        );
                    } else {
                        echo ('
                        <li class="contattami"><a href="' . $li["link"] . '">
                        <i class="fas fa-phone"></i>
                        ' . $li["testo"] . '</a></li>
                        ');
                    }
                }
                ?>
            </ul>
            <ul class="menu-desktop">
                <?php
                foreach ($json["menu"] as $li) {
                    if ($li["testo"] != "CONTATTI") {
                        echo (
                            '<li><a href="' . $li["link"] . '">' . $li["testo"] . '</a></li>'
                        );
                    } else {
                        echo ('
                        <li class="contattami"><a href="' . $li["link"] . '">
                        <i class="fas fa-phone"></i>
                        ' . $li["testo"] . '</a></li>
                        ');
                    }
                }
                ?>
            </ul>
        </nav>
    </div>
</header>