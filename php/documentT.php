<?php require_once dirname(__FILE__).'/head.php';?>
<?php require_once dirname(__FILE__).'/inc/header.php';?>

<main class="admin_formulaire" id ="scroll">

<!-- Lecture du dossier "documentT" contenant les documents -->
<?php
$dir_nom = 'documentT';
$dir = opendir($dir_nom) or die('Erreur de listage : le répertoire n\'existe pas');
$fichier= array();
$dossier = array();
// initialisation de la recherche

if (!is_dir($dir_nom)) {
	die ('eureur : le répertoire n\'existe pas');
}
while($element = readdir($dir)) {
	if($element != '.' && $element != '..') {
		if (!is_dir($dir_nom.'/'.$element)) {$fichier[] = $element;}
		else {$dossier[] = $element;}
	}
}

closedir($dir);
?>
	<fieldset class="formulaire_out">
		<h1>Documentation Générale</h1>
		<ul>
<?php
if(!empty($fichier)){
	foreach($fichier as $lien) {
		echo "<li><a href=\"$dir_nom/$lien\" target=\"_blank\">$lien</a></li>\n";
	}
}
?>
		</ul>

	</fieldset>
</main>
<?php require_once dirname(__FILE__).'/inc/footer.php';?>