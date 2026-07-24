<?php
require 'config.php';

try {
    $sql = "SELECT name, review, created_at FROM reviews ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $reviews = $stmt->fetchAll();
    
    if (empty($reviews)) {
        echo '<div class="no-reviews">Пока нет отзывов. Станьте первым!</div>';
    } else {
        foreach ($reviews as $row) {
            $date = date('d.m.Y H:i', strtotime($row['created_at']));
            echo '<div class="review-item">';
            echo '<span class="review-name">' . htmlspecialchars($row['name']) . '</span>';
            echo '<span class="review-date">' . $date . '</span>';
            echo '<div class="review-text">' . nl2br(htmlspecialchars($row['review'])) . '</div>';
            echo '</div>';
        }
    }
} catch (PDOException $e) {
    echo '<div class="no-reviews">Ошибка загрузки отзывов</div>';
}
?>