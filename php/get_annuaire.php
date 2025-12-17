<?php
header('Content-Type: application/json');
require_once dirname(__FILE__).'/../inc/variable.php';

$query = $dbh->prepare('SELECT * FROM annuaire');
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

echo json_encode($results);