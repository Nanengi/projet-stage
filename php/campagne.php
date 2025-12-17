<!-- Lecture du dossier "Suivi de Campagne" contenant les documents -->
<?php
$dir_nom_camp = dirname(__FILE__).'/documentA/campagne/';
if (!is_dir($dir_nom_camp)) {
    die('Erreur : le répertoire n\'existe pas');
}
$dir_camp = opendir($dir_nom_camp) or die('Erreur de listage : impossible d\'ouvrir le répertoire');
$fichier_camp = array();
$dossier_camp = array(); // Initialisation de la variable

while($element_camp = readdir($dir_camp)) {
     if($element_camp != '.' && $element_camp != '..') {
          if (!is_dir($dir_nom_camp.'/'.$element_camp)) {$fichier_camp[] = $element_camp;}
          else {$dossier_camp[] = $element_camp;}
     }
}
if(empty($fichier_camp)){
    header('Location: index.php');
    exit;
} else {
?>
<?php require_once dirname(__FILE__).'/head.php';?> 
<?php require_once dirname(__FILE__).'/inc/header.php';?>

<main id="scroll">

    <!-- Affichage de la page d'astreinte -->
    <iframe style="width:100%;height:100%;border:none;" src="documentA/campagne/suivi_campagne.pdf"></iframe>
    
</main>
<?php    
}
?>
    


<?php require_once dirname(__FILE__).'/inc/footer.php';?>