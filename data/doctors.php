<?php
// Include the database connection
require_once __DIR__ . '/../db.php';

function getDoctors(): array {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM doctors");
    $doctors = $stmt->fetchAll();

    // Decode JSON columns so they act like your old PHP arrays
    foreach ($doctors as &$d) {
        $d['education'] = json_decode($d['education'], true) ?? [];
        $d['skills']    = json_decode($d['skills'], true) ?? [];
        $d['reviews']   = json_decode($d['reviews'], true) ?? [];
        // Convert 1/0 back to true/false for your HTML checks
        $d['available'] = (bool)$d['available']; 
    }
    return $doctors;
}

function getDoctorById(int $id): ?array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    $d = $stmt->fetch();
    
    if ($d) {
        $d['education'] = json_decode($d['education'], true) ?? [];
        $d['skills']    = json_decode($d['skills'], true) ?? [];
        $d['reviews']   = json_decode($d['reviews'], true) ?? [];
        $d['available'] = (bool)$d['available'];
        return $d;
    }
    return null;
}

function getSpecialtyList(): array {
    global $pdo;
    $stmt = $pdo->query("SELECT DISTINCT specialty FROM doctors ORDER BY specialty ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getCityList(): array {
    global $pdo;
    $stmt = $pdo->query("SELECT DISTINCT city FROM doctors ORDER BY city ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>