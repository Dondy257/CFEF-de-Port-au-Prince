<?php
require_once('include.php');

// On envoie le type de contenu JSON
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
$q = trim($q);

// Si la chaîne de recherche est assez longue
if (strlen($q) >= 2) {
    // On prépare la requête
    $stmt = $DB->prepare("SELECT DISTINCT titre FROM actualites WHERE LOWER(titre) LIKE LOWER(:q) ORDER BY date_creation DESC LIMIT 10");
    $stmt->execute(['q' => '%' . $q . '%']);
    
    // On récupère les titres
    $titres = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // On retourne les résultats en JSON
    echo json_encode($titres);
} else {
    echo json_encode([]);
}