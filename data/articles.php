<?php
// Include the database connection
require_once __DIR__ . '/../db.php';

function getArticles(): array {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM articles");
    return $stmt->fetchAll();
}

function getArticleById(int $id): ?array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    return $article ? $article : null;
}
?>