<?php require_once '../includes/config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

include '../includes/header.php';

$users = $pdo->query("
    SELECT * FROM users 
    WHERE role = 'reader' 
    ORDER BY name
")->fetchAll();

$requests = $pdo->query("
    SELECT requests.*, users.name as user_name, users.email, books.title as book_title 
    FROM requests 
    JOIN users ON requests.user_id = users.id 
    JOIN books ON requests.book_id = books.id 
    WHERE requests.status = 'pending'
    ORDER BY requests.request_date DESC
")->fetchAll();
?>

<div class="admin-page">
    <h2>Управление читателями и заявками</h2>
    
    <h3>Активные заявки на выдачу книг</h3>
    <?php if (count($requests) == 0): ?>
        <p class="info-message">Нет новых заявок.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Читатель</th>
                    <th>Email</th>
                    <th>Книга</th>
                    <th>Дата заявки</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($requests as $req): ?>
                <tr>
                    <td><?= htmlspecialchars($req['user_name']) ?></td>
                    <td><?= htmlspecialchars($req['email']) ?></td>
                    <td><?= htmlspecialchars($req['book_title']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($req['request_date'])) ?></td>
                    <td>
                        <button onclick="issueBook(<?= $req['user_id'] ?>, <?= $req['book_id'] ?>)" class="btn-small btn-success">Выдать</button>
                        <button onclick="rejectRequest(<?= $req['id'] ?>)" class="btn-small btn-danger">Отклонить</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <h3>Список читателей</h3>
    <?php if (count($users) == 0): ?>
        <p class="info-message">Нет зарегистрированных читателей.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Дата регистрации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <a href="user_loans.php?user_id=<?= $user['id'] ?>" class="btn-small btn-info">Книги на руках</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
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
    text-decoration: none;
    color: white;
}

.btn-success {
    background: #27ae60;
}

.btn-success:hover {
    background: #229954;
}

.btn-danger {
    background: #e74c3c;
}

.btn-danger:hover {
    background: #c0392b;
}

.btn-info {
    background: #3498db;
}

.btn-info:hover {
    background: #2980b9;
}
</style>

<script>
function issueBook(userId, bookId) {
    let days = prompt("Введите срок выдачи (дней):", "14");
    if (days && !isNaN(days) && days > 0) {
        fetch('issue_book.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                user_id: userId,
                book_id: bookId,
                days: parseInt(days)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Книга успешно выдана');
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

function rejectRequest(requestId) {
    if (confirm('Вы уверены, что хотите отклонить заявку?')) {
        fetch('reject_request.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({request_id: requestId})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Заявка отклонена');
                location.reload();
            } else {
                alert('Ошибка при отклонении заявки');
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