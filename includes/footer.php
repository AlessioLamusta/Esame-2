<footer class="footer">
    <div class="finestra-footer">
        <div class="logo"><img src="<?php echo $json["pathLogo"] ?>" alt="logo"></div>
        <div class="testoFooter">
            <p>Contattami:</p>
            <ul>
                <li>Email <i class="fas fa-envelope"></i> <a
                        href="mailto:<?php echo $json["mail"] ?>" title="Premi per inviare mail"><?php echo $json["mail"] ?></a></li>
                <li>Telefono <i class="fas fa-phone"></i> <a href="tel:+39<?php echo $json["telefono"] ?>" title="Premi per chiamare">+39 <?php echo $json["telefono"] ?></a></li>
            </ul>
            <p>Vienimi a trovare in:</p>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> <a href="https://www.google.com/maps/place/Via+Mascarella,+91,+40126+Bologna+BO/@44.501526,11.3499089,1019m/data=!3m2!1e3!4b1!4m6!3m5!1s0x477fd4a480d31967:0x3c56f0cb06feaac3!8m2!3d44.5015222!4d11.3524838!16s%2Fg%2F11rn421715?entry=ttu&g_ep=EgoyMDI1MTIwMi4wIKXMDSoASAFQAw%3D%3D" title="Premi per andare alla mappa">
                        <address><?php echo $json["address"] ?></address>
                    </a></li>
            </ul>
        </div>
    </div>
</footer>