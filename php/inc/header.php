<!-- Lecture du dossier "Suivi de Campagne" contenant les documents -->
<?php
$dir_nom_camp = dirname(dirname(__FILE__)).'documentA/campagne/';
$dir_camp = opendir($dir_nom_camp) or die('Erreur de listage : le répertoire n\'existe pas');
$fichier_camp = array();

while($element_camp = readdir($dir_camp)) {
     if($element_camp != '.' && $element_camp != '..') {
          if (!is_dir($dir_nom_camp.'/'.$element_camp)) {$fichier_camp[] = $element_camp;}
          else {$dossier_camp[] = $element_camp;}
     }
}
?>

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
<?php
if(!empty($fichier_camp)){
?>
			<div class="profil-text">
				<span class="titre">
					<a href="./campagne.php">
						<strong>
							<i>Suivi de campagne en cours</i>
							<i class="fas fa-exclamation"></i>
						</strong>
					</a>
				</span>
				<span>
					<a href="./campagne.php">
						<i>cliquez dessus pour accéder à la page</i>
					</a>
				</span>
			</div>
<?php
}
?>
		</div>
	</header>

	<!-- Menu Coulissant -->
	<menu>
		<ul>
			<!-- Index -->
			<li>
				<a id="home" href="./index.php">
					<i class="fas fa-home menu-home"></i>
					<span class="menu-text">ACCUEIL</span></a></li>
			<hr>
			<!-- Menu Deroulant -->
			<!-- AppliDis -->
			<li>
				<a href="#">
					<i class="fas fa-font"></i>
					<span class="menu-text">APPLIDIS</span></a>
				<ul>
					<li><a href="https://applidis.fondationcos.org/AppliDisPool3/cloud/" target="_blank" class="menu-text">• AppliDis - lien web</a></li>
					<li><a href="https://applidis.fondationcos.org/AppliDisPool1/cloud/?ChangePassword" target="_blank" class="menu-text">• Modifier le mot de passe Applidis / Outlook</a></li>
				</ul>
			</li>
			<!-- BlueMedi -->
			<li>
				<a class="menu-deroulant" href="https://app.bluekango.com/cos-reeducation-00483/app/intranet/home/index" target="_blank">
					<i class="fas fa-bold"></i>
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
					<i class="fas fa-file-alt"></i>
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
					<i class="fas fa-bookmark"></i>
					<span class="menu-text">DOCUMENTS IMPORTANTS<br/>& ACTUS</span></a>
				<ul>
					<li><a href="./documentMV/astreintes.php" class="menu-text">• Astreintes</a></li>
					<li><a href="./documentMV/cosNews.php" class="menu-text">• COS News</a></li>
					<li><a href="./documentMV/menuCantine.php" class="menu-text">• Menu Cantine</a></li>
				</ul>
			</li>
			<!-- Liens Externes -->
			<li>
				<a class="menu-deroulant" href="#">
					<i class="fas fa-angle-double-right"></i>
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
					<i class="fas fa-file"></i>
					<span class="menu-text">DOCUMENTATION GÉNÉRALE</span></a></li>
			<!-- Numeros Externes -->
			<li>
				<a href="./numero.php">
					<i class="fas fa-phone"></i>
					<span class="menu-text">NUMEROS EXTERNES</span></a></li>
			<!-- Site du COS -->
			<li>
				<a href="https://fondationcos.org/centre-de-medecine-physique-et-de-readaptation-cmpr-cos" target="_blank">
					<i class="fas fa-info-circle"></i>
					<span class="menu-text">SITE WEB DU COS - CMPR</span></a></li>
			<!-- Admin -->
			<li class="menu-admin">
				<a href="./admin.php">
					<i class="fas fa-user-cog"></i>
					<span class="menu-text">ADMIN</span></a></li>
		</ul>
	</menu>
</div>