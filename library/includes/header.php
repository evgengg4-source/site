<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">📚 Библиотека</div>
    <nav>
        <a href="index.php">Главная</a>
        <a href="search.php">Поиск</a>
        <?php if (isLoggedIn()): ?>
            <a href="profile.php">Мои книги</a>
            <?php if (isAdmin()): ?>
                <a href="admin/manage_users.php">Управление читателями</a>
                <a href="admin/add_book.php">Добавить книгу</a>
            <?php endif; ?>
            <a href="logout.php">Выйти (<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>)</a>
            <span id="notifications" class="notification-badge" style="display:none;">0</span>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>
<main>