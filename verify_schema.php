<?php
require_once 'config/database.php';
try {
    $stmt = $pdo->query("DESCRIBE section_contents");
    $columns = $stmt->fetchAll();
    echo "--- section_contents ---\n";
    echo json_encode($columns, JSON_PRETTY_PRINT) . "\n\n";
    
    $stmt = $pdo->query("DESCRIBE site_settings");
    $columns = $stmt->fetchAll();
    echo "--- site_settings ---\n";
    echo json_encode($columns, JSON_PRETTY_PRINT) . "\n\n";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
