<?php require_once dirname(dirname(__FILE__)).'/head.php';?> 
<?php require_once dirname(dirname(__FILE__)).'/inc/header_admin.php';?>

<main class="admin_formulaire" id ="scroll">

<!-- Connection à la session -->
<?php
session_start();
   
if (!isset($_SESSION['log'])) {
    header('Location: ../admin.php');
    exit;
}
?>
<!-- Lecture du dossier "dateFR" contenant les descriptifs des formations/réunions -->
<?php
$dir_nom = dirname(dirname(__FILE__)).'/dateFR/';
$dir = opendir($dir_nom) or die('Erreur de listage : le répertoire n\'existe pas');
$fichier= array();

while($element = readdir($dir)) {
    if($element != '.' && $element != '..') {
        if (!is_dir($dir_nom.'/'.$element)) {$fichier[] = $element;}
        else {$dossier[] = $element;}
    }
}

closedir($dir);
?>

    <a class="bouton admin_bouton abso1" href="admin_accueil_1.php">Flash News</a>

    <a class="bouton admin_bouton abso3" href="admin_accueil_3.php">CSE</a>

    <fieldset class="formulaire_out" id="marge">

        <h1>Accueil (Formation et Réunion)</h1>

        <!-- Ajout d'une date de formation/réunion -->
        <h3>// Ajout d'une date</h3>
        <form method="post" action="admin_accueil_2.php" enctype="multipart/form-data">
            <fieldset class="formulaire_in">
                <label>Selectionner la date à ajouter
<?php 
if(strpos($_SERVER["HTTP_USER_AGENT"], "MSIE" ) !== FALSE) { 
	echo "<br/><i style='font-size: 0.8em;''>Pour ajouter une date veuillez respecter le format suivant : AAAA-MM-JJ</i>";
}
?>      
            	</label>
            	<input type="date" name="date_fr">
            	<br/>
            	<label>Saisir le nom de la formation ou réunion</label>
            	<input type="text" name="nom_date_fr" autocomplete="off">
            	<br/>
            	<label>Selectionner le fichier à ajouter</label>
            	<br/>
            	<input type="file" name="pdfFile" value="Fichier">
         	</fieldset>
         	<input class="bouton admin_bouton" type="submit" name="add_date" value="Ajouter">
      	</form>
<?php
if(isset($_POST["add_date"])) {
    if($_FILES["pdfFile"]['type'] != "application/pdf") {
      printf("<h5 class='rouge'>Vous ne pouvez mettre en ligne que des .pdf!</h5>");
    } else {
        if (copy($_FILES['pdfFile']['tmp_name'], dirname(dirname(__FILE__)).'/dateFR/'.$_FILES['pdfFile']['name'])) {
        	$filename = pathinfo($_FILES['pdfFile']['name'], PATHINFO_FILENAME);
            $html_date = htmlspecialchars($_POST['nom_date_fr'], ENT_QUOTES);
            $add_date = "INSERT INTO `datefr`(`nom`, `dateC`, `lien`) VALUES ('".$html_date."','".$_POST['date_fr']."','".$_FILES['pdfFile']['name']."')";
         
            if($mysqli->connect_errno) {
               printf("Connexion impossible: %s<br />", $mysqli->connect_error);
               exit();
            }
            if($mysqli->query($add_date)) {
               printf("<h5 class='rouge'>La date a bien été ajouté.</h5>");
            }
            if ($mysqli->errno) {
               printf("Action impossible: Veuillez mettre un nom de document different!"/*, $mysqli->error*/);
            }
            $mysqli->close();
        } else {
            printf("<h5 class='rouge'>Impossible d'ajouter le fichier de la date</h5>");
        }
    }
}
?>
      	<!-- Suppression d'une date de formation/réunion -->
      	<h3>// Suppression d'une date</h3>
      	<form method="post" action="admin_accueil_2.php" enctype="multipart/form-data">
         	<fieldset class="formulaire_in">
            	<label>Selectionner le nom du fichier affilié à la date à supprimer :</label>
            	<br/>
            	<select class="info" name="filedate">
<?php
if(!empty($fichier)){
   foreach($fichier as $lien) {
      echo "<option>$lien</option>";
   }
}
?>
            	</select>
            	<br/>
         	</fieldset>
         	<input class="bouton admin_bouton" type="submit" name="supp_date" value="Supprimer">
      	</form>
<?php
if(isset($_POST["supp_date"])) {
    $fichier_date = dirname(dirname(__FILE__))."/dateFR/".$_POST["filedate"];
   
    if(file_exists($fichier_date)){
        $delete_date="DELETE FROM datefr WHERE lien='".$_POST["filedate"]."'";
      
        if($mysqli->connect_errno) {
            printf("Connexion impossible: %s<br/>", $mysqli->connect_error);
            exit();
        }
        if($mysqli->query($delete_date)) {
            unlink($fichier_date);
            printf("<h5 class='rouge'>La date a bien été supprimée.</h5>");
        } else {
            printf("<h5 class='rouge'>Cette date n'existe pas.</h5>");
        }
        if ($mysqli->errno) {
            printf("Action impossible: %s<br/>", $mysqli->error);
        }
        $mysqli->close();
    } else {
        printf("<h5 class='rouge'>Ce fichier n'existe pas.</h5>");
    }
}     
?>
      	<!-- Suppression de la base de données -->
      	<h3>// Suppression de toutes les dates</h3>
      	<form method="post" action="admin_accueil_2.php">
         	<input class="bouton admin_bouton" type="submit" name="supp_tt_date" value="Supprimer tout">
      	</form>

<?php 
if(isset($_POST["supp_tt_date"])){
    if($mysqli->connect_errno) {
        printf("Connexion impossible: %s<br/>", $mysqli->connect_error);
        exit();
    }
    if ($mysqli->query("TRUNCATE TABLE datefr")) {
        $files = glob(dirname(dirname(__FILE__))."/dateFR/*");
      
        foreach($files as $file){
            if(is_file($file)){
               unlink($file);
            }
        }
        printf("<h5 class='rouge'>Les dates ont bien été supprimées.</h5>");
    }
    if ($mysqli->errno) {
        printf("Action impossible: %s<br/>", $mysqli->error);
    }
    $mysqli->close();
}
?>
      <!-- Déconnexion -->
      	<form method="post" action="admin_check.php">
         	<p><input class="deco" type="submit" value="Déconnexion" name="logout"></p>
      	</form>

   	</fieldset>
</main>
<?php require_once dirname(dirname(__FILE__)).'/inc/footer.php';?>