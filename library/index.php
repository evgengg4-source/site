<?php require_once 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<h1>Каталог книг</h1>
<div class="book-list">
<?php
$stmt = $pdo->query("SELECT * FROM books ORDER BY title");
while ($book = $stmt->fetch()) {
    echo '<div class="book-card">';
    echo '<h3>' . htmlspecialchars($book['title']) . '</h3>';
    echo '<p><strong>Автор:</strong> ' . htmlspecialchars($book['author']) . '</p>';
    echo '<p><strong>Год:</strong> ' . htmlspecialchars($book['year']) . '</p>';
    echo '<p><strong>ISBN:</strong> ' . htmlspecialchars($book['isbn'] ?? '—') . '</p>';
    echo '<p><strong>Доступно:</strong> <span class="available-count">' . $book['available'] . '</span>/' . $book['quantity'] . '</p>';
    if (isLoggedIn()) {
        if ($book['available'] > 0) {
            echo '<button class="request-btn" data-book="' . $book['id'] . '">Запросить выдачу</button>';
        } else {
            echo '<button class="request-btn disabled" disabled>Нет в наличии</button>';
        }
    } else {
        echo '<p><a href="login.php">Войдите</a>, чтобы запросить</p>';
    }
    echo '</div>';
}
?>
</div>

<?php include 'includes/footer.php'; ?>