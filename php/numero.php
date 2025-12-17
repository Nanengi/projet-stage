<?php require_once dirname(__FILE__) . '/head.php'; ?>
<?php require_once dirname(__FILE__) . '/inc/header.php'; ?>

<main class="admin_formulaire" id="scroll">
    <fieldset class="formulaire_out">
        <h1>Numéros Externes</h1>
        <ul>
            <?php
            $data_numero = $dbh->prepare('SELECT nom, adresse, numero FROM numeros_externes ORDER BY nom');
            $data_numero->execute();
            $data_num = $data_numero->fetchAll();

            foreach ($data_num as $eventNE) {
                $nom = htmlspecialchars($eventNE['nom'], ENT_QUOTES, 'UTF-8');
                $adresse = htmlspecialchars($eventNE['adresse'], ENT_QUOTES, 'UTF-8');
                $numero = htmlspecialchars($eventNE['numero'], ENT_QUOTES, 'UTF-8');
            ?>
                <li>
                    <strong><?php echo $nom; ?></strong> : <?php echo $numero; ?>
                    <p><i><?php echo $adresse; ?></i></p>
                </li>
            <?php
            }
            ?>
        </ul>
    </fieldset>
</main>

<?php require_once dirname(__FILE__) . '/inc/footer.php'; ?>