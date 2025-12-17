<?php require_once dirname(dirname(__FILE__)).'/head.php';?> 
<?php require_once dirname(dirname(__FILE__)).'/inc/header_admin.php';?>

<main class="admin_formulaire" id ="scroll">

<!-- Connection à la session -->
<?php 
session_start();
   
if(!isset($_SESSION['log'])) {
   header('Location: ../admin.php');
   exit;
}
?>
   <fieldset class="formulaire_out">
      <h1>Annuaires</h1>
      
      <!-- Ajouter l'annuaire des référents à la base de données -->
      <h3>// Ajout de l'annuaire des référents par étage</h3>
      <form method="post" action="admin_annuaire.php" enctype="multipart/form-data">
         <fieldset class="formulaire_in">
            <label>Fichier Json (Lien de la conversion CSV vers JSON : <a target="_blank" href="https://www.convertcsv.com/csv-to-json.htm">ICI</a>)</label>
            <input type="file" name="jsonFileET" value="Fichier">
            <br/>
         </fieldset>
         <input class="bouton admin_bouton" type="submit" name="addET" value="Ajouter">
      </form>
      <style>
         /* --- --- --- Initialisation --- --- --- */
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
}
      </style>
<?php
if(isset($_POST['addET'])) {
   $fichierET_json = dirname(dirname(__FILE__)).'/documentA/annuaire_medecin.json';
   $fichierET_backup = dirname(dirname(__FILE__)).'/backup/annuaire_medecin.json';

   if($_FILES['jsonFileET']['type'] != "application/json") {
          printf("<h5 class='rouge'>Vous ne pouvez mettre en ligne que des .json!</h5>");
   } else {
      if($mysqli->connect_errno) {
         printf("Connexion impossible: %s<br />", $mysqli->connect_error);
         exit();
      }
      if ($mysqli->query("TRUNCATE TABLE annuaire_medecin")) {
         copy($_FILES['jsonFileET']['tmp_name'], $fichierET_json);
         $data = file_get_contents($fichierET_json);
         $json_data = json_decode($data);

         foreach ($json_data as $user_data) {
            $sql = $dbh->prepare('INSERT INTO annuaire_medecin(etage, role, nom, prenom, numero) VALUES(:etage, :role, :nom, :prenom, :numero)');
            $sql->bindValue('etage', $user_data->etage);
            $sql->bindValue('role', $user_data->role);
            $sql->bindValue('nom', $user_data->nom);
            $sql->bindValue('prenom', $user_data->prenom);
            $sql->bindValue('numero', $user_data->numero);
            if(!$sql->execute()) {
               $mysqli->query("TRUNCATE TABLE annuaire_medecin");
               $dataET_backup = file_get_contents($fichierET_backup);
               $jsonET_backup = json_decode($dataET_backup);
               foreach ($jsonET_backup as $userET_backup) {
                  $sql = $dbh->prepare('INSERT INTO annuaire_medecin(etage, role, nom, prenom, numero) VALUES(:etage, :role, :nom, :prenom, :numero)');
                  $sql->bindValue('etage', $userET_backup->etage);
                  $sql->bindValue('role', $userET_backup->role);
                  $sql->bindValue('nom', $userET_backup->nom);
                  $sql->bindValue('prenom', $userET_backup->prenom);
                  $sql->bindValue('numero', $userET_backup->numero);
                  $sql->execute();
               }
               printf("<h5 class='rouge'>Erreur : Les données rentrées ne sont pas correctes. Veuillez verifier votre document!</h5>");
               die();
            }
         }
         copy($_FILES['jsonFileET']['tmp_name'], $fichierET_backup);
         printf("<h5 class='rouge'>L'annuaire a bien été ajouté.</h5>");
      }
      if ($mysqli->errno) {
         printf("Action impossible: %s<br />", $mysqli->error);
      }
   }
   $mysqli->close();
}
?>
      <!-- Ajouter l'annuaire de la base de données -->
      <h3>// Ajout de l'annuaire interne</h3>
      <form method="post" action="admin_annuaire.php" enctype="multipart/form-data">
         <fieldset class="formulaire_in">
            <label>Fichier Json (Lien de la conversion CSV vers JSON : <a target="_blank" href="https://www.convertcsv.com/csv-to-json.htm">ICI</a>)</label>
            <input type="file" name="jsonFileIN" value="Fichier">
            <br/>
         </fieldset>
         <input class="bouton admin_bouton" type="submit" name="addIN" value="Ajouter">
      </form>
<?php
if(isset($_POST['addIN'])) {
   $fichierIN_json = dirname(dirname(__FILE__)).'/documentA/annuaire.json';
   $fichierIN_backup = dirname(dirname(__FILE__)).'/backup/annuaire.json';
   
   if($_FILES['jsonFileIN']['type'] != "application/json") {
          printf("<h5 class='rouge'>Vous ne pouvez mettre en ligne que des .json!</h5>");
   } else {
      if($mysqli->connect_errno) {
         printf("Connexion impossible: %s<br />", $mysqli->connect_error);
         exit();
      }
      if ($mysqli->query("TRUNCATE TABLE annuaire")) {
         copy($_FILES['jsonFileIN']['tmp_name'], $fichierIN_json);
         $data = file_get_contents($fichierIN_json);
         $json_data = json_decode($data);
      
         foreach ($json_data as $user_data) {
            $sql = $dbh->prepare('INSERT INTO annuaire(appartenance, role, nom, prenom, numero) VALUES(:appartenance, :role, :nom, :prenom, :numero)');
            $sql->bindValue('appartenance', $user_data->appartenance);
            $sql->bindValue('role', $user_data->role);
            $sql->bindValue('nom', $user_data->nom);
            $sql->bindValue('prenom', $user_data->prenom);
            $sql->bindValue('numero', $user_data->numero);
            if (!$sql->execute()) {
               $mysqli->query("TRUNCATE TABLE annuaire");
               $dataIN_backup = file_get_contents($fichierIN_backup);
               $jsonIN_backup = json_decode($dataIN_backup);
               foreach ($jsonIN_backup as $userIN_backup) {
                  $sql = $dbh->prepare('INSERT INTO annuaire(appartenance, role, nom, prenom, numero) VALUES(:appartenance, :role, :nom, :prenom, :numero)');
                  $sql->bindValue('appartenance', $userIN_backup->appartenance);
                  $sql->bindValue('role', $userIN_backup->role);
                  $sql->bindValue('nom', $userIN_backup->nom);
                  $sql->bindValue('prenom', $userIN_backup->prenom);
                  $sql->bindValue('numero', $userIN_backup->numero);
                  $sql->execute();
               }
               printf("<h5 class='rouge'>Erreur : Les données rentrées ne sont pas correctes. Veuillez verifier votre document!</h5>");
               die();
            }
         }
         copy($_FILES['jsonFileIN']['tmp_name'], $fichierIN_backup);
         printf("<h5 class='rouge'>L'annuaire a bien été ajouté.</h5>");
      }
      if ($mysqli->errno) {
         printf("Action impossible: %s<br />", $mysqli->error);
      }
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