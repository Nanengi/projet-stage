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
<!-- Lecture du dossier "documentT" contenant les documents -->
<?php
$dir_nom_T = dirname(dirname(__FILE__)).'/documentT/';
$dir_T = opendir($dir_nom_T) or die('Erreur de listage : le répertoire n\'existe pas');
$fichier_T = array();

while($element_T = readdir($dir_T)) {
     if($element_T != '.' && $element_T != '..') {
          if (!is_dir($dir_nom_T.'/'.$element_T)) {$fichier_T[] = $element_T;}
          else {$dossier_T[] = $element_T;}
     }
}

closedir($dir_T);
?>
     <fieldset class="formulaire_out">
          <h1>Documents</h1>

          <!-- Ajouter un .pdf dans le dossier "documentT" -->
          <h3>// Ajout d'un pdf dans l'onglet "document"</h3>
          <form method="post" action="admin_documentT.php" enctype="multipart/form-data">
               <fieldset class="formulaire_in">
                    <label>Selectionner le fichier à ajouter</label>
                    <br/>
                    <input type="file" name="pdfFileT" value="Fichier">
               </fieldset>
               <input class="bouton admin_bouton" type="submit" name="add_docT" value="Ajouter">
          </form>
          <style>/* --- --- --- Initialisation --- --- --- */
*, *::before, *::after {
  -webkit-box-sizing: border-box;
  box-sizing: border-box;
}

html {
  width: 100vw;
  height: 100vh;
  min-width: 320px;
  max-height: 100vh;
  overflow: hidden;
}

main {
  min-width: 550px;
  min-height: 500px;
}

body {
  width: calc(100% - 60px);
  height: calc(100% - 60px);
  margin: 60px 0px 0px 60px;
  padding: 0px;
  font-family: 'Roboto', sans-serif;
  font-size: 16px;
  color: #477495;
}

/* --- Constante ---*/

#scroll {
  overflow: auto;
}

.titre {
  color: #bb3f4b;
}

.menu-home {
  color: black;
}

.urgent {
  color: green;
}

.rouge {
  margin-left: 70px;
  margin-top: 5px;
  color: red;
}

.main {
  font-size: 120%;
  color: red;
}

.hide {
  display: none;
}

.admin_bouton {
  margin: 10px 45px 20px;
}

.abso1 {
  position: absolute;
  left: 30px;
  top: 60px;
}

.abso2 {
  position: absolute;
  left: 30px;
  top: 120px;
}

.abso3 {
  position: absolute;
  left: 30px;
  top: 180px;
}

#marge {
  margin-left: 230px;
}

.bouton {
  display: inline-block;
  /*margin: 0px 0px 10px 375px;*/
  padding: 15px 32px;
  color: white;
  background-color: #477495;
  border: none;
  border-radius: 5px;
  text-align: center;
  text-decoration: none;
}

.deco {
  position: absolute;
  display: block;
  bottom: 2%;
  right: 2%;
  padding: 15px 32px;
  color: white;
  background-color: #477495;
  border: none;
  border-radius: 5px;
  text-align: center;
  text-decoration: none;
}

/* --- --- --- --- --- --- Header --- --- --- --- --- --- */

.header {
  margin: 0px;
  padding: 0px;
  outline: 0px;
}

/* --- Bandeau --- */

header {
  z-index: 7777;
  display: flex;
  justify-content: space-between;
  width: calc(100% - 60px);
  height: 60px;
  min-width: 800px;
  margin: 0px;
  padding: 0px;
  position: absolute;
  top: 0px;
  left: 60px;
  background-color: white;
  outline: 2px solid black;
}

#header-admin {
  width: 100%;
  left: 0px;
}

header img {
  height: 50px;
  margin: 5px 10px;
  position: relative;
}

header .bandeau {
  display: table;
  margin: auto;
  font-size: 1.4em;
  text-align: center;
}

header .bandeau div {
  font-size: 0.6em;
}

header .profil {
  display: inline-flex;
  justify-content: space-around;
  flex-direction: row;
  flex-wrap: nowrap;
  min-width: 250px;
  height: 60px;
  margin: 0px 10px;
}

header .profil .profil-text {
  display: flex;
  flex-direction: column;
  flex-wrap: nowrap;
  padding-left: 10px;
  align-self: center;
  border-left: 2px solid black;
}

/* --- Suivi de campagne --- */

header .profil .profil-text span a {
  text-decoration: none; 
  color: red;
}

header .profil .profil-text span a strong{
  color: blue;
  text-transform: uppercase;
  font-size: 16px;
}

/* --- Menu --- */

menu {
  z-index: 8888;
  width: 60px;
  height: 100%;
  min-height: 500px;
  margin: 0px;
  padding: 0px;
  position: absolute;
  top: 0px;
  left: 0px;
  background-color: #477495;
  overflow: hidden;
  -webkit-transition: width .1s linear;
  transition: width .1s linear;
}

menu:hover {
  width: 250px;
  overflow: hidden;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  -o-user-select: none;
  user-select: none;
}

menu ul {
  margin: 0px;
  padding: 0px;
}

menu ul hr {
  border-color: black;
}

menu ul li {
  display: block;
  width: 250px;
  position: relative;
}

menu ul li #home {
  border: 1px 0px 0px 0px;
  margin: 10px 0px;
}

menu ul li a {
  display: table;
  position: relative;
  color: lightgray;
  border-collapse: collapse;
  border-spacing: 0px;
  text-decoration: none;
}

menu ul li a:hover {
  color: #bb3f4b;
  background-color: lightgray;
  text-decoration: none;
}

/* --- Menu deroulant --- */
menu ul li ul {
  display: none;
  margin: 0px 5px 5px 30px;
}

menu ul li ul li .menu-text {
  width: 220px;
  height: 30px;
  padding: 0px 0px 0px 10px;
}

menu ul li:hover ul {
  display: block;
}

/* --- Admin  --- */
menu ul .menu-admin {
  position: absolute;
  bottom: 0px;
  left: 0px;
}

menu ul .menu-admin a:hover {
  color: black;
}

/* --- Icon-Text Sidebar Menu --- */
.fas {
  display: table-cell;
  width: 60px;
  height: 40px;
  padding: 5px 0px;
  position: relative;
  text-align: center;
  font-size: 25px;
}

.menu-text {
  display: table-cell;
  width: 190px;
  position: relative;
  vertical-align: middle;
}

/* --- --- --- --- --- --- Main --- --- --- --- --- --- */
main {
  width: 100%;
  height: 100%;
}

/* --- --- --- --- --- --- Index --- --- --- --- --- --- */
main .index {
  display: inline-flex;
  width: 100%;
  height: 100%;
}

main .index .sous-index {
  display: flex;
  flex-flow: row wrap;
  margin: 0px;
  width: 66%;
}

/* --- flexbox --- */
main .index .sous-index > div {
  background-color: white;
}

main .index .sous-index > div {
  height: 50%;
  /*overflow-y: auto;*/
}

main .index .sous-index .div-1 {
  width: 100%;
  border-bottom: 2px solid black;
}

main .index .sous-index .div-2 {
  width: 50%;
  /*60%*/
  border-right: 2px solid black;
}

main .index .sous-index .div-3 {
  width: 50%;
}

main .index .sous-index-2 {
  width: 34%;
  background-color: #477495;
  border-left: 2px solid black;
  /*overflow-y: auto;*/
}

/* --- News/Problemes ---*/
main .index .sous-index div div span {
  display: block;
  padding: 20px 15px 0px 15px;
  /*text-transform: capitalize;*/
  font-weight: bold;
  font-size: 20px;
}

main .index .sous-index div div span i {
  text-transform: capitalize;
  font-size: 16px;
  padding: 0px 0px 0px 30px;
}

main .index .sous-index div div article {
  width: 90%;
  margin: 0px 5%;
  text-indent: 20px;
  text-align: justify;
}

.titre strong {
  font-size: 30px;
  vertical-align: sub;
}

/* --- Nouveaux Arrivant/Deperts --- */
main .index .sous-index div div time {
  display: block;
  padding: 10px 30px;
  text-align: center;
  font-weight: bold;
  font-size: 20px;
}

main .index .sous-index div .nouveauxAD ul {
  margin: 5px 0px;
  font-size: 14px;
}

/* --- Annuaire --- */

.search-bar {
  margin-top: 10px;
  background: #fff;
  padding: 5px;
  width: 90%;
  border-radius: 10em;
}

.contacts-info-table {
  width: calc(100% - 20px);
  border-collapse: collapse;
  border: 1px solid black;
  background-color: white;
  margin: 15px 10px;
}

.sous-index-2 thead {
  border-bottom: 2px solid black;
}

.sous-index-2 th {
  padding: 20px 0;
  font-size: 18px;
}

.sous-index-2 tr {
  text-align: center;
}

.appartenance {
  border-bottom: 1px solid black;
  background-color: #477495;
  color: white;
}

.role {
  background-color: #b9bc24;
  color: black;
}

/* --- --- --- --- --- --- Admin --- --- --- --- --- ---*/
/* --- Login Admin --- */
.main-login {
  background-color: lightgray;
}

.main-login .login {
  width: 400px;
  height: 350px;
  position: fixed;
  top: calc(50% + 30px);
  left: calc(50% + 30px);
  border: 1px solid black;
  border-radius: 50px;
  background-color: #477495;
  transform: translate(-50%, -50%);
}

.main-login .login .login-header {
  text-align: center;
  margin: 20px 0px 40px 0px;
  color: #bb3f4b;
  text-shadow: 2px 0 0 white, -2px 0 0 white, 0 2px 0 white, 0 -2px 0 white, 1px 1px white, 1px -1px 0 white, -1px 1px 0 white, -1px -1px 0 white;
}

.main-login .login .login-container input {
  display: block;
  width: 80%;
  margin: 20px 10%;
  border: 1px outset black;
  padding: 15px;
}

.main-login .login .login-container [type="text"]:focus,
.main-login .login .login-container [type="password"]:focus {
  border: none;
  outline: 3px solid #bb3f4b;
}

.main-login .login .login-container [type="submit"] {
  width: 50%;
  margin: 50px 25% 20px;
  border-radius: 20px;
}

/* --- formulaire Admin --- */

.admin_formulaire .formulaire_out {
  position: relative;
  width: 850px;
  margin: 10px;
  border: 3px solid #477495;
  border-radius: 20px;
}

.admin_formulaire .formulaire_out h1 {
  margin: 10px 10px;
}

.admin_formulaire .formulaire_out h3 {
  margin-left: 20px;
  margin-top: 5px;
}

.admin_formulaire .formulaire_out form .formulaire_in {
  width: 500px;
  margin: 10px;
  padding: 10px;
  background-color: lightgray;
  border: 3px solid #477495;
  border-radius: 20px;
}

.admin_formulaire .formulaire_out form .formulaire_in label {
  display: table-row;
  padding: 5px;
  width: 150px;
}

/* --- Mdp oublié Applidis --- */

.main_formulaire h1 {
  margin: 80px 40px 0px;
}

.main_formulaire h3 {
  margin-left: 60px;
  margin-top: 5px;
}

.main_formulaire form .formulaire {
  width: 500px;
  margin: 10px;
  padding: 10px;
  background-color: lightgray;
  border: 3px solid #477495;
  border-radius: 20px;
}

.main_formulaire form .formulaire label {
  display: inline-block;
  padding: 5px;
  width: 200px;
}

/* --- Index Admin --- */

.index_admin {
  width: calc(100% + 60px);
  margin: 0px 0px 0px -60px;
  background-color: lightgray;
}

.index_admin .choix_page {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  width: calc(80% - 100px);
  margin: auto;
  height: 50%;
}

.index_admin a {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 170px;
  height: 170px;
  background-color: white;
  color: #477495;
  border: solid 3px #bb3f4b;
  border-radius: 10px;
  text-transform: uppercase;
  text-decoration: none;
  transition: all .1s ease-in-out; 
}

.index_admin a .choix {
  font-size: 1.3em;
  font-weight: 600; 
}

.index_admin a:hover, .index_admin a:active {
  width: 180px;
  height: 180px;
  background-color: white; 
}

/* --- Documents --- */
.formulaire_out ul li {
  margin-bottom: 5px;
}
.formulaire_out ul li a {
  text-decoration: none;
  color: #477495;
  font-size: 1.2em;
}</style>
<?php
if(isset($_POST['add_docT'])) {
     if($_FILES['pdfFileT']['type'] != "application/pdf") {
          printf("<h5 class='rouge'>Vous ne pouvez mettre en ligne que des .pdf!</h5>");
     } else {
          if (copy($_FILES['pdfFileT']['tmp_name'], dirname(dirname(__FILE__)).'/documentT/'.$_FILES['pdfFileT']['name'])) {
               printf("<h5 class='rouge'>Le document a bien été ajouté.</h5>");
          }
     }
}
?>
          <!-- Supprimer un .pdf dans le dossier "documentT" -->
          <h3>// Suppression d'un pdf dans l'onglet "document"</h3>
          <form method="post" action="admin_documentT.php" enctype="multipart/form-data">
               <fieldset class="formulaire_in">
                    <label>Selectionner le nom du pdf à supprimer :</label>
                    <br/>
                    <select class="info" name="filedocT">
<?php
if(!empty($fichier_T)){
     foreach($fichier_T as $lien) {
          echo "<option>$lien</option>";
     }
}
?>
                    </select>
                    <br/>
               </fieldset>
               <input class="bouton admin_bouton" type="submit" name="supp_docT" value="Supprimer">
          </form>
<?php
if(isset($_POST['supp_docT'])) {
     $fichier_doc_T = dirname(dirname(__FILE__)).'/documentT/'.$_POST['filedocT'];
     if(file_exists($fichier_doc_T)){
          unlink($fichier_doc_T);
          printf("<h5 class='rouge'>Le document a bien été supprimée.</h5>");
     } else {
          printf("<h5 class='rouge'>Ce fichier n'existe pas.</h5>");
     }
}     
/* [supprimer cette ligne (83eme) et la 98eme afin de débloquer la suppression totale des documents]
?>
          <!-- Supprimer tout les .pdf dans le dossier "documentT" -->
          <h3>// Suppression de tout les documents</h3>
          <form method="post" action="admin_documentT.php" enctype="multipart/form-data">
               <input class="bouton admin_bouton" type="submit" name="supp_docTt" value="Tout supprimer">
          </form>
<?php
if(isset($_POST['supp_docTt'])) {
     if(!empty($fichier_T)){
          foreach($fichier_T as $file_supp) {
               unlink(dirname(dirname(__FILE__)).'/documentT/'.$file_supp);
          }
     }
}
*/
?>
          <!-- Déconnexion -->
          <form method="post" action="admin_check.php">
               <p><input class="deco" type="submit" value="Déconnexion" name="logout"></p>
          </form>

     </fieldset>
</main>
<?php require_once dirname(dirname(__FILE__)).'/inc/footer.php';?>