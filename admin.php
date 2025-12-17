<!-- Connection à la session avant l'import des fichiers(head et header) -->
<!DOCTYPE html>
<html lang="fr">
<head>
 <title>Intranet COS CMPR</title>
	<meta charset="UTF-8">
	<meta name="author" content="Amine FARASSI">
	<meta name="description" content="La plateforme intranet du COS CMPR de Bobigny">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="robots" content="noindex, nofollow">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="shortcut icon" href="/image/favicon-cos.png">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&amp;display=swap" rel="stylesheet"> 
	<script src="https://kit.fontawesome.com/b786decfd3.js" crossorigin="anonymous"></script>
  <style media="all" id="fa-v4-font-face"></style>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script type="text/javascript" src="./js/script.js"></script>
  <script type="text/javascript" src="./js/annuaire.js"></script>

</head>
<body> 
<!-- Lecture du dossier "Suivi de Campagne" contenant les documents -->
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
<!-- -- -- header -- -- -->
<div class="header">

	<!-- Bandeau CMPR -->
	<header>
		<img src="./image/banniere-cos.png">
		<div class="bandeau">
			<strong class="titre">INTRANET</strong>
			<div>CMPR DE BOBIGNY</div>
		</div>
		<div class="profil">
			<div class="profil-text">
				<span class="titre">
					<a href="./campagne.php">
						<strong>
							<i>Suivi de campagne en cours</i>
							<i class="fas fa-exclamation" aria-hidden="true"></i>
						</strong>
					</a>
				</span>
				<span>
					<a href="./campagne.php">
						<i>cliquez dessus pour accéder à la page</i>
					</a>
				</span>
			</div>
		</div>
	</header>

	<!-- Menu Coulissant -->
	<menu>
		<ul>
			<!-- Index -->
			<li>
				<a id="home" href="./index.php">
					<i class="fas fa-home menu-home" aria-hidden="true"></i>
					<span class="menu-text">ACCUEIL</span></a></li>
			<hr>
			<!-- Menu Deroulant -->
			<!-- AppliDis -->
			<li>
				<a href="#">
					<i class="fas fa-font" aria-hidden="true"></i>
					<span class="menu-text">APPLIDIS</span></a>
				<ul>
					<li><a href="https://applidis.fondationcos.org/AppliDisPool3/cloud/" target="_blank" class="menu-text">• AppliDis - lien web</a></li>
					<li><a href="https://applidis.fondationcos.org/AppliDisPool1/cloud/?ChangePassword" target="_blank" class="menu-text">• Modifier le mot de passe Applidis / Outlook</a></li>
				</ul>
			</li>
			<!-- BlueMedi -->
			<li>
				<a class="menu-deroulant" href="https://app.bluekango.com/cos-reeducation-00483/app/intranet/home/index" target="_blank">
					<i class="fas fa-bold" aria-hidden="true"></i>
					<span class="menu-text">BLUE MEDI</span></a>
				<!--ul>
					<li><a href="#" target="_blank" class="menu-text">• Fiche de déclaration d'erreurs medicamenteuses (FDEM)</a></li>
					<li><a href="#" target="_blank" class="menu-text">• Fiche d'evenement indésirable (FEI)</a></li>
					<li><a href="#" target="_blank" class="menu-text">• Demande d'intervention Osiris (DIO)</a></li>
					<li><a href="#" target="_blank" class="menu-text">• Fiche d'intervention informatique (FII)</a></li>
					<li><a href="#" target="_blank" class="menu-text">• Fiche d'intervention maintenance (FIM)</a></li>
				</ul-->
			</li>
			<!-- Documents Modifiables -->
			<li>
				<a class="menu-deroulant" href="#">
					<i class="fas fa-file-alt" aria-hidden="true"></i>
					<span class="menu-text">FORMULAIRES</span></a>
				<ul>
					<li><a href="./documentMV/noteDeFrais.php" class="menu-text">• Note de frais</a></li>
					<li><a href="./documentMV/ordreMission.php" class="menu-text">• Ordre de Mission</a></li>
					<li><a href="./documentMV/absence.php" class="menu-text">• Demande d'absence</a></li>
					<li><a href="./documentMV/radiation.php" class="menu-text">• Formulaire de radiation</a></li>
					<li><a href="./documentMV/sortieT.php" class="menu-text">• Permission sortie thérapeutique</a></li>
					<li><a href="./documentMV/sortieNonT.php" class="menu-text">• Permission de sortie<br>non thérapeutique</a></li>		
				</ul>
			</li>
			<!-- Documents Visionnables -->
			<li>
				<a class="menu-deroulant" href="#">
					<i class="fas fa-bookmark" aria-hidden="true"></i>
					<span class="menu-text">DOCUMENTS IMPORTANTS<br>&amp; ACTUS</span></a>
				<ul>
					<li><a href="./documentMV/astreintes.php" class="menu-text">• Astreintes</a></li>
					<li><a href="./documentMV/cosNews.php" class="menu-text">• COS News</a></li>
					<li><a href="./documentMV/menuCantine.php" class="menu-text">• Menu Cantine</a></li>
				</ul>
			</li>
			<!-- Liens Externes -->
			<li>
				<a class="menu-deroulant" href="#">
					<i class="fas fa-angle-double-right" aria-hidden="true"></i>
					<span class="menu-text">LIENS EXTERNES</span></a>
				<ul>
					<li><a href="#" class="menu-text">• IMPF</a></li>
					<li><a href="http://oscar" target="_blank" class="menu-text">• Oscar</a></li>
				</ul>
			</li>
			<!-- Menu Simple -->
			<!-- Documents -->
			<li>
				<a href="./documentT.php">
					<i class="fas fa-file" aria-hidden="true"></i>
					<span class="menu-text">DOCUMENTATION GÉNÉRALE</span></a></li>
			<!-- Numeros Externes -->
			<li>
				<a href="./numero.php">
					<i class="fas fa-phone" aria-hidden="true"></i>
					<span class="menu-text">NUMEROS EXTERNES</span></a></li>
			<!-- Site du COS -->
			<li>
				<a href="https://fondationcos.org/centre-de-medecine-physique-et-de-readaptation-cmpr-cos" target="_blank">
					<i class="fas fa-info-circle" aria-hidden="true"></i>
					<span class="menu-text">SITE WEB DU COS - CMPR</span></a></li>
			<!-- Admin -->
			<li class="menu-admin">
				<a href="./admin.php">
					<i class="fas fa-user-cog" aria-hidden="true"></i>
					<span class="menu-text">ADMIN</span></a></li>
		</ul>
	</menu>
</div>
<main class="main-login">
	
	<!-- Identification de l'admin -->
	<div class="login">
		<h2 class="login-header">Admin Login</h2>  	
		<form class="login-container" method="post" action="php/admin/admin_check.php">
			<p><input type="text" placeholder="User" name="user" autocomplete="off"></p>
			<p><input type="password" placeholder="Password" name="password" autocomplete="off"></p>
			<p><input type="submit" value="Log in" name="login"></p>
		</form>
	</div>

</main>
<div class="footer">
</div>


</body>