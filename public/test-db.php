<?php
// Test de connexion MySQL simple
$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'gienergy_backoffice';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
    echo "✅ Connexion MySQL réussie !<br>";
    
    // Test une requête simple
    $result = $pdo->query("SELECT COUNT(*) as count FROM pages");
    $row = $result->fetch(PDO::FETCH_ASSOC);
    echo "Nombre de pages: " . $row['count'] . "<br>";
    
} catch (Exception $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "<br>";
}
?>
