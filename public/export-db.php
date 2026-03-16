<?php
// Export de la base de données
$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'gienergy_backoffice';

try {
    $pdo = new PDO("mysql:host=$host", $user, $password);
    
    // Obtenir toutes les tables
    $tables = $pdo->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '$database'")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Début de l'export SQL...<br><br>";
    
    $sql = "-- Export de la base $database\n";
    $sql .= "-- Date: " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($tables as $table) {
        echo "Exporting table: $table<br>";
        
        // CREATE TABLE
        $createTable = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
        $sql .= "\n" . $createTable['Create Table'] . ";\n\n";
        
        // INSERT DATA
        $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $values = array_map(function($v) use ($pdo) {
                return is_null($v) ? 'NULL' : $pdo->quote($v);
            }, $row);
            $sql .= "INSERT INTO `$table` VALUES (" . implode(",", $values) . ");\n";
        }
    }
    
    // Sauvegarder dans un fichier
    file_put_contents('/tmp/gienergy_backoffice.sql', $sql);
    
    echo "<br><strong>✅ Export terminé ! Fichier créé.</strong><br>";
    echo "Taille: " . filesize('/tmp/gienergy_backoffice.sql') . " bytes<br>";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "<br>";
}
?>
