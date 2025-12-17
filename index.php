<?php 
require_once dirname(__FILE__) . '/inc/alpha.php'; // Ajoutez cette ligne
require_once dirname(__FILE__) . '/head.php'; 
require_once dirname(__FILE__) . '/inc/header.php'; 
?>

<main>
    <div class="index">
        <div class="sous-index">
            <!-- Affichage des Flash News -->
            <div class="div-1" id="scroll">
                <div class="news">
                    <time class="titre">FLASH NEWS</time>
                    <?php 
                    $data_news = $dbh->prepare('SELECT titre, corps FROM flash_news ORDER BY id_news DESC');
                    $data_news->execute();
                    $data_n = $data_news->fetchAll();
                    foreach ($data_n as $eventFN) {
                        $titre = htmlspecialchars($eventFN['titre'], ENT_QUOTES, 'UTF-8');
                        $corps = nl2br(htmlspecialchars($eventFN['corps'], ENT_QUOTES, 'UTF-8'));
                    ?>
                        <span class="titre"><?php echo $titre; ?></span>
                        <article><?php echo $corps; ?></article>
                    <?php } ?>
                </div>
            </div>
            <!-- Affichage des dates de formation/réunion -->
            <div class="div-2" id="scroll">
                <div class="problemes">
                    <time class="titre">FORMATIONS/RÉUNIONS</time>
                    <?php
                    $data_fr = $dbh->prepare('SELECT nom, dateC, lien FROM datefr WHERE dateC >= CURDATE() ORDER BY dateC');
                    $data_fr->execute();
                    $data_formation_reunion = $data_fr->fetchAll();

                    foreach ($data_formation_reunion as $event) {
                        $nom = htmlspecialchars($event['nom'], ENT_QUOTES, 'UTF-8');
                        $dateC = htmlspecialchars($event['dateC'], ENT_QUOTES, 'UTF-8');
                        $lien = htmlspecialchars($event['lien'], ENT_QUOTES, 'UTF-8');
                    ?>
                        <span class="titre"><strong class="urgent">• </strong><?php echo $dateC; ?> - <?php echo $nom; ?></span>
                        <article>
                            <?php if (file_exists('dateFR/' . $lien)) { ?>
                                <a href="dateFR/<?php echo $lien; ?>" target="_blank">Lien vers le descriptif</a>
                            <?php } else { ?>
                                Fichier non disponible
                            <?php } ?>
                        </article>
                    <?php } ?>
                </div>
            </div>
            <!-- Autres sections similaires -->
        </div>
    </div>
</main>

<?php require_once dirname(__FILE__) . '/inc/footer.php'; ?>