<?php require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

include 'includes/header.php';

$user_id = $_SESSION['user_id'];
?>

<h2>Мой профиль</h2>

<h3>Книги на руках</h3>
<?php
$loans = $pdo->prepare("
    SELECT books.*, loans.loan_date, loans.due_date 
    FROM loans 
    JOIN books ON loans.book_id = books.id 
    WHERE loans.user_id = ? AND loans.return_date IS NULL 
    ORDER BY due_date
");
$loans->execute([$user_id]);

if ($loans->rowCount() == 0): ?>
    <p class="info-message">У вас нет книг на руках.</p>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Название</th>
                <th>Автор</th>
                <th>Дата выдачи</th>
                <th>Срок возврата</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($loan = $loans->fetch()): 
            $today = new DateTime();
            $due = new DateTime($loan['due_date']);
            $days_left = $today->diff($due)->days;
            $is_overdue = $today > $due;
        ?>
            <tr class="<?= $is_overdue ? 'overdue' : '' ?>">
                <td><?= htmlspecialchars($loan['title']) ?></td>
                <td><?= htmlspecialchars($loan['author']) ?></td>
                <td><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                <td><?= date('d.m.Y', strtotime($loan['due_date'])) ?></td>
                <td>
                    <?php if ($is_overdue): ?>
                        <span class="status overdue">Просрочена на <?= $days_left ?> дн.</span>
                    <?php else: ?>
                        <span class="status normal">Осталось <?= $days_left ?> дн.</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3>Мои заявки</h3>
<?php
$requests = $pdo->prepare("
    SELECT books.*, requests.request_date, requests.status 
    FROM requests 
    JOIN books ON requests.book_id = books.id 
    WHERE requests.user_id = ? 
    ORDER BY requests.request_date DESC
");
$requests->execute([$user_id]);

if ($requests->rowCount() == 0): ?>
    <p class="info-message">У вас нет заявок.</p>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Название</th>
                <th>Автор</th>
                <th>Дата заявки</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($req = $requests->fetch()): ?>
            <tr>
                <td><?= htmlspecialchars($req['title']) ?></td>
                <td><?= htmlspecialchars($req['author']) ?></td>
                <td><?= date('d.m.Y H:i', strtotime($req['request_date'])) ?></td>
                <td>
                    <?php
                    $status_class = '';
                    $status_text = '';
                    switch ($req['status']) {
                        case 'pending':
                            $status_class = 'pending';
                            $status_text = 'Ожидает';
                            break;
                        case 'approved':
                            $status_class = 'approved';
                            $status_text = 'Одобрена';
                            break;
                        case 'rejected':
                            $status_class = 'rejected';
                            $status_text = 'Отклонена';
                            break;
                    }
                    ?>
                    <span class="status <?= $status_class ?>"><?= $status_text ?></span>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>