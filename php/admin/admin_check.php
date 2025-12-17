<?php require_once dirname(dirname(__FILE__)).'/inc/alpha.php';?>

<?php
if(isset($_POST['login'])){
	$user = $_POST['user'];
	$password = $_POST['password'];
	$sql = $dbh->prepare('SELECT * FROM admin');
	$sql->execute();
	$sql_admin = $sql->fetchAll();
	
	foreach ($sql_admin as $admin) {
		$username = $admin->pseudo;
		$hash = $admin->pass;
	}
	if (password_verify($password, $hash) && ($user == $username)) {
		session_start();
		$_SESSION['log'] = TRUE;
		header('location: index_admin.php');
	} else {
		$_SESSION['log'] = FALSE;
		header('location: ../admin.php');   
	}
}
if(isset($_POST['logout'])){
	session_start();
	$_SESSION['log'] = FALSE;
	session_destroy();
	header('location: ../admin.php');
	exit;
}
?>