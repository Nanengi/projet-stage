<?php
// filepath: c:\xampp\htdocs\annuaire\php\admin\upload-json.php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['filename']) || !isset($input['content'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Données invalides']);
    exit;
}

$jsonFile = __DIR__ . '/../documentA/annuaire.json';

if (file_exists($jsonFile)) {
    $current = json_decode(file_get_contents($jsonFile), true);
    if (!is_array($current)) $current = [];
} else {
    $current = [];
}

if (is_array($input['content'])) {
    $current = array_merge($current, $input['content']);
} else {
    $current[] = [
        'filename' => $input['filename'],
        'content' => $input['content']
    ];
}

file_put_contents($jsonFile, json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['message' => 'Fichier ajouté à annuaire.json']);