<?php
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = 'Verit@s93';
$dbname = 'intranet';

try {
    $dbh = new PDO('mysql:host='.$dbhost.';dbname='.$dbname.';charset=utf8',$dbuser,$dbpass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_WARNING);
    $dbh->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_OBJ);
    
    // Test de connexion
    $stmt = $dbh->query("SELECT 1");
    if ($stmt !== false) {
        echo "Connexion à la base de données réussie!";
    } else {
        echo "Erreur lors de la connexion";
    }
    
} catch (PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}

// ...
?>