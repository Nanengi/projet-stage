<?php require_once "head.php";?> 
<main>

<?php 
$ok = '0';
$ko_1 = "Vous n'avez pas les droits pour faire ça!";
$ko_2 = "Un probleme est survenu, impossible d'effectuer l'action!";
$username = 'admin';//'admin';
$password = 'Intranet_bob93';//'Intranet_bob93';
$hash = password_hash($password, PASSWORD_DEFAULT);

$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=intranet';

if($ok == '1'){
	$query = 'INSERT INTO admin(pseudo, pass) VALUES (:pseudo, :pass)';
	$values = [':pseudo' => $username, ':pass' => $hash];
	try {
		$res = $dbh->prepare($query);
		$res->execute($values);
	} catch (PDOException $e) {
		echo $ko_2;
		die();
	}
} else {
	echo $ko_1;
}
?>

</main>
<?php require_once "inc/footer.php"?>