<?php require_once '../includes/config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

include '../includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    if (empty($title) || empty($author)) {
        $error = 'Название и автор обязательны для заполнения';
    } elseif ($quantity < 1) {
        $error = 'Количество должно быть не меньше 1';
    } else {
        $available = $quantity;
        
        $stmt = $pdo->prepare("
            INSERT INTO books (title, author, isbn, year, quantity, available) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$title, $author, $isbn, $year ?: null, $quantity, $available])) {
            $success = 'Книга успешно добавлена!';
        } else {
            $error = 'Ошибка при добавлении книги';
        }
    }
}
?>

<div class="admin-page">
    <h2>Добавить новую книгу</h2>
    
    <?php if ($success): ?>
        <div class="success-message"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="post" class="admin-form">
        <div class="form-group">
            <label for="title">Название *</label>
            <input type="text" id="title" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="author">Автор *</label>
            <input type="text" id="author" name="author" required value="<?= htmlspecialchars($_POST['author'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="year">Год издания</label>
            <input type="number" id="year" name="year" value="<?= htmlspecialchars($_POST['year'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="quantity">Количество *</label>
            <input type="number" id="quantity" name="quantity" min="1" value="<?= htmlspecialchars($_POST['quantity'] ?? 1) ?>" required>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn-primary">Добавить книгу</button>
            <a href="../index.php" class="btn-secondary">Отмена</a>
        </div>
    </form>
</div>

<style>
.btn-secondary {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    background: #95a5a6;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    margin-left: 1rem;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.admin-form {
    background: #fff;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    max-width: 600px;
}
</style>

<?php include '../includes/footer.php'; ?>