<?php
require_once __DIR__ . '/../db.php';

function getSpecialties(): array {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM specialties");
    return $stmt->fetchAll();
}
?>