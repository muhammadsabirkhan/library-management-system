<?php
session_start();
require_once dirname(__DIR__, 2) . '/config/database.php';

// Check auth
if (!isset($_SESSION['staff_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $book_id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM book WHERE book_id = :id");
        $stmt->execute(['id' => $book_id]);
        
        header("Location: index.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        die("Error deleting book: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>