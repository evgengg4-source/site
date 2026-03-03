<?php require_once '../includes/config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

include '../includes/header.php';

$user_id = $_GET['user_id'] ?? 0;

$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo '<div class="error-message">Пользователь не найден</div>';
    include '../includes/footer.php';
    exit;
}

$loans = $pdo->prepare("
    SELECT loans.*, books.title, books.author 
    FROM loans 
    JOIN books ON loans.book_id = books.id 
    WHERE loans.user_id = ? AND loans.return_date IS NULL
    ORDER BY loans.due_date
");
$loans->execute([$user_id]);

$history = $pdo->prepare("
    SELECT loans.*, books.title, books.author 
    FROM loans 
    JOIN books ON loans.book_id = books.id 
    WHERE loans.user_id = ? AND loans.return_date IS NOT NULL
    ORDER BY loans.return_date DESC
    LIMIT 20
");
$history->execute([$user_id]);
?>

<div class="admin-page">
    <h2>Книги пользователя: <?= htmlspecialchars($user['name']) ?></h2>
    <p>Email: <?= htmlspecialchars($user['email']) ?></p>
    
    <h3>Книги на руках</h3>
    <?php if ($loans->rowCount() == 0): ?>
        <p class="info-message">У читателя нет книг на руках.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Книга</th>
                    <th>Автор</th>
                    <th>Дата выдачи</th>
                    <th>Срок возврата</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($loan = $loans->fetch()): 
                $today = new DateTime();
                $due = new DateTime($loan['due_date']);
                $is_overdue = $today > $due;
            ?>
                <tr class="<?= $is_overdue ? 'overdue' : '' ?>">
                    <td><?= htmlspecialchars($loan['title']) ?></td>
                    <td><?= htmlspecialchars($loan['author']) ?></td>
                    <td><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                    <td><?= date('d.m.Y', strtotime($loan['due_date'])) ?></td>
                    <td>
                        <?php if ($is_overdue): ?>
                            <span class="status overdue">Просрочена</span>
                        <?php else: ?>
                            <span class="status normal">В норме</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button onclick="returnBook(<?= $loan['id'] ?>)" class="btn-small btn-success">Принять</button>
                        <button onclick="extendLoan(<?= $loan['id'] ?>)" class="btn-small btn-info">Продлить</button>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <h3>История выдач</h3>
    <?php if ($history->rowCount() == 0): ?>
        <p class="info-message">История выдач пуста.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Книга</th>
                    <th>Автор</th>
                    <th>Дата выдачи</th>
                    <th>Срок возврата</th>
                    <th>Дата возврата</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($loan = $history->fetch()): ?>
                <tr>
                    <td><?= htmlspecialchars($loan['title']) ?></td>
                    <td><?= htmlspecialchars($loan['author']) ?></td>
                    <td><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                    <td><?= date('d.m.Y', strtotime($loan['due_date'])) ?></td>
                    <td><?= date('d.m.Y', strtotime($loan['return_date'])) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <div class="form-group">
        <a href="manage_users.php" class="btn-secondary">← Назад к списку читателей</a>
    </div>
</div>

<style>
.btn-small {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    margin: 0 0.25rem;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    font-size: 0.85rem;
}

.btn-success {
    background: #27ae60;
    color: white;
}

.btn-success:hover {
    background: #229954;
}

.btn-info {
    background: #3498db;
    color: white;
}

.btn-info:hover {
    background: #2980b9;
}

.btn-secondary {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    background: #95a5a6;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    margin-top: 1rem;
}

.btn-secondary:hover {
    background: #7f8c8d;
}
</style>

<script>
function returnBook(loanId) {
    if (confirm('Подтвердить возврат книги?')) {
        fetch('return_book.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({loan_id: loanId})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Книга успешно возвращена');
                location.reload();
            } else {
                alert('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ошибка соединения с сервером');
        });
    }
}

function extendLoan(loanId) {
    let days = prompt('Введите количество дней для продления:', '14');
    if (days && !isNaN(days) && days > 0) {
        fetch('extend_loan.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                loan_id: loanId,
                days: parseInt(days)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Срок возврата успешно продлен');
                location.reload();
            } else {
                alert('Ошибка при продлении');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ошибка соединения с сервером');
        });
    }
}
</script>

<?php include '../includes/footer.php'; ?>