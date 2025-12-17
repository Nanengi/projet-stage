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
    <a class="bouton admin_bouton abso1" href="admin_accueil_1.php">Flash News</a>

    <a class="bouton admin_bouton abso2" href="admin_accueil_2.php">Formation/Reunion</a>

   <fieldset class="formulaire_out" id="marge">

      <h1>Accueil (News CSE)</h1>

      <!-- Ajout d'une news -->
      <h3>// Ajout d'une news</h3>
      <form method="post" action="admin_accueil_3.php" enctype="multipart/form-data">
         <fieldset class="formulaire_in">
            <label>Saisir le titre de la news</label>
            <input type="text" name="news_cse_titre" autocomplete="off" required>
            <br/>
            <label>Saisir le corps de texte de la news</label>
            <textarea style="width: 400px; height: 200px;" name="news_cse_corps" autocomplete="off" required></textarea>
            <label>Saisir le documents .pdf (optionnel)</label>
            <input type="file" name="pdfFile_cse" value="Fichier">
         </fieldset>
         <input class="bouton admin_bouton" type="submit" name="add_cse_news" value="Ajouter">
      </form>
<?php
if(isset($_POST["add_cse_news"])) {
    $html_cse_titre = htmlspecialchars($_POST['news_cse_titre'], ENT_QUOTES);
    $html_cse_corps = htmlspecialchars($_POST['news_cse_corps'], ENT_QUOTES);

    if($_FILES["pdfFile_cse"]['type'] == NULL) {
        $add_cse_news = "INSERT INTO `cse`(`titre_cse`, `corps`) VALUES ('".$html_cse_titre."','".$html_cse_corps."')";
        
        if($mysqli->connect_errno) {
            printf("Connexion impossible: %s<br />", $mysqli->connect_error);
            exit();
        }
        if($mysqli->query($add_cse_news)) {
        	printf("<h5 class='rouge'>La news a bien été ajouté.</h5>");
        }
        if ($mysqli->errno) {
            printf("Action impossible: %s<br/>", $mysqli->error);
        }
        $mysqli->close();
    } else {
        if($_FILES["pdfFile_cse"]['type'] != "application/pdf" AND $_FILES["pdfFile_cse"]['type'] != NULL) {
        	printf("<h5 class='rouge'>Vous ne pouvez mettre en ligne que des .pdf!</h5>");
        } else {
            if(copy($_FILES['pdfFile_cse']['tmp_name'], dirname(dirname(__FILE__)).'/documentA/cse/'.$_FILES['pdfFile_cse']['name'])) {
               $filename_cse = pathinfo($_FILES['pdfFile_cse']['name'], PATHINFO_FILENAME);
               $add_cse_news = "INSERT INTO `cse`(`titre_cse`, `corps`, `lien`) VALUES ('".$html_cse_titre."','".$html_cse_corps."','".$_FILES['pdfFile_cse']['name']."')";

                if($mysqli->connect_errno) {
                    printf("Connexion impossible: %s<br />", $mysqli->connect_error);
                    exit();
                }
                if($mysqli->query($add_cse_news)) {
                    printf("<h5 class='rouge'>La news a bien été ajouté.</h5>");
                }
                if ($mysqli->errno) {
                    printf("Action impossible: %s<br/>", $mysqli->error);
                }
                $mysqli->close();
            }
        }
    }
}
?>
      <!-- Suppression d'une news -->
      <h3>// Suppression d'une flash news</h3>
      <form method="post" action="admin_accueil_3.php" enctype="multipart/form-data">
         <fieldset class="formulaire_in">
            <label>Selectionner le nom de la news à supprimer :</label>
            <br/>
            <select class="info" name="titre">
<?php
$data_cse = $dbh->prepare('SELECT id_cse,titre_cse FROM cse');
$data_cse->execute();
$data_supp_cse = $data_cse->fetchAll();

foreach ($data_supp_cse as $event) {
    $id_cse = $event->id_cse;
    $titre_cse = $event->titre_cse;
    echo "<option value=".$id_cse.">$titre_cse</option>";
}
?>
            </select>
            <br/>
         </fieldset>
         <input class="bouton admin_bouton" type="submit" name="supp_cse" value="Supprimer">
      </form>
<?php
if(isset($_POST["supp_cse"])) {
    $delete_news = "DELETE FROM cse WHERE id_cse='".$_POST["titre"]."'";
    $data_file = $dbh->prepare("SELECT lien FROM cse WHERE id_cse='".$_POST["titre"]."'");
    $data_file->execute();
    $data_supp_file = $data_file->fetchAll();

    foreach ($data_supp_file as $event) {
        $lien = $event->lien;
    
        if($mysqli->connect_errno) {
            printf("Connexion impossible: %s<br/>", $mysqli->connect_error);
            exit();
        }
        if($lien == NULL) {
            if($mysqli->query($delete_news)) {
                printf("<h5 class='rouge'>La news a bien été supprimée.</h5>");
            } else {
                printf("<h5 class='rouge'>Cette news n'existe pas.</h5>");
            }
        } else {
            if($mysqli->query($delete_news)) {
                unlink(dirname(dirname(__FILE__))."/documentA/cse/".$lien);
                printf("<h5 class='rouge'>La news a bien été supprimée.</h5>");
            } else {
                printf("<h5 class='rouge'>Cette news n'existe pas.</h5>");
            }
        }
        if ($mysqli->errno) {
            printf("Action impossible: %s<br/>", $mysqli->error);
        }
        $mysqli->close();
    }
}     
?>
      <!-- Suppression de la base de données -->
      <h3>// Suppression de toutes les flash news</h3>
      <form method="post" action="admin_accueil_3.php">
         <input class="bouton admin_bouton" type="submit" name="supp_tt_cse" value="Supprimer tout">
      </form>

<?php 
if(isset($_POST["supp_tt_cse"])){
    if($mysqli->connect_errno) {
        printf("Connexion impossible: %s<br/>", $mysqli->connect_error);
        exit();
    }
    if ($mysqli->query("TRUNCATE TABLE cse")) {
        $files = glob(dirname(dirname(__FILE__))."/documentA/cse/*");
      
        foreach($files as $file){
            if(is_file($file)){
               unlink($file);
            }
        }
        printf("<h5 class='rouge'>Les news du CSE ont bien été supprimées.</h5>");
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