<?php require_once 'includes/config.php';
include 'includes/header.php';

$results = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $search_performed = true;
    $title = $_GET['title'] ?? '';
    $author = $_GET['author'] ?? '';
    $year = $_GET['year'] ?? '';
    
    $sql = "SELECT * FROM books WHERE 1=1";
    $params = [];
    
    if (!empty($title)) {
        $sql .= " AND title LIKE ?";
        $params[] = "%$title%";
    }
    if (!empty($author)) {
        $sql .= " AND author LIKE ?";
        $params[] = "%$author%";
    }
    if (!empty($year) && is_numeric($year)) {
        $sql .= " AND year = ?";
        $params[] = $year;
    }
    
    $sql .= " ORDER BY title";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}
?>

<div class="search-page">
    <h2>Расширенный поиск книг</h2>
    
    <form method="get" class="search-form">
        <div class="form-group">
            <label for="title">Название:</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($_GET['title'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="author">Автор:</label>
            <input type="text" id="author" name="author" value="<?= htmlspecialchars($_GET['author'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="year">Год издания:</label>
            <input type="number" id="year" name="year" value="<?= htmlspecialchars($_GET['year'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <button type="submit" name="search" class="btn-primary">Искать</button>
        </div>
    </form>

    <?php if ($search_performed): ?>
        <h3>Результаты поиска <?= count($results) > 0 ? '(найдено: ' . count($results) . ')' : '' ?></h3>
        
        <?php if (count($results) == 0): ?>
            <p class="info-message">По вашему запросу ничего не найдено.</p>
        <?php else: ?>
            <div class="book-list">
            <?php foreach ($results as $book): ?>
                <div class="book-card">
                    <h3><?= htmlspecialchars($book['title']) ?></h3>
                    <p><strong>Автор:</strong> <?= htmlspecialchars($book['author']) ?></p>
                    <p><strong>Год:</strong> <?= htmlspecialchars($book['year']) ?></p>
                    <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn'] ?? '—') ?></p>
                    <p><strong>Доступно:</strong> <?= $book['available'] ?>/<?= $book['quantity'] ?></p>
                    <?php if (isLoggedIn()): ?>
                        <?php if ($book['available'] > 0): ?>
                            <button class="request-btn" data-book="<?= $book['id'] ?>">Запросить выдачу</button>
                        <?php else: ?>
                            <button class="request-btn disabled" disabled>Нет в наличии</button>
                        <?php endif; ?>
                    <?php else: ?>
                        <p><a href="login.php">Войдите</a>, чтобы запросить</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>