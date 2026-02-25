<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Recupera tutte le categorie per i filtri
 */
function getCategories()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nome ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Recupera i lavori (opzionale: filtrati per categoria)
 */
function getWorks($categoryId = null)
{
    global $pdo;

    if ($categoryId) {
        $stmt = $pdo->prepare("
            SELECT w.*, c.nome AS category_name 
            FROM works w
            JOIN categories c ON w.category_id = c.id
            WHERE w.category_id = ?
            ORDER BY w.created_at DESC
        ");
        $stmt->execute([$categoryId]);
    } else {
        $stmt = $pdo->query("
            SELECT w.*, c.nome AS category_name 
            FROM works w
            JOIN categories c ON w.category_id = c.id
            ORDER BY w.created_at DESC
        ");
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Recupera un singolo lavoro tramite slug
 */
function getWorkBySlug($slug)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT w.*, c.nome AS category_name 
        FROM works w
        JOIN categories c ON w.category_id = c.id
        WHERE w.slug = ?
        LIMIT 1
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Recupera tutti i lavori per il portfolio (con paginazione opzionale)
 */
function getAllWorks($limit = null, $offset = 0)
{
    global $pdo;

    $query = "
        SELECT w.*, c.nome AS category_name 
        FROM works w
        JOIN categories c ON w.category_id = c.id
        ORDER BY w.created_at DESC
    ";

    if ($limit) {
        $query .= " LIMIT ? OFFSET ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$limit, $offset]);
    } else {
        $stmt = $pdo->query($query);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>