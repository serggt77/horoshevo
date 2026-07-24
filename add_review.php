<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $review = trim($_POST['review']);
    
    if (empty($name) || empty($review)) {
        echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
        exit();
    }
    
    try {
        $sql = "INSERT INTO reviews (name, review) VALUES (:name, :review)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':review' => $review
        ]);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
}
?>