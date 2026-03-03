<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(403);
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$book_id = $data['book_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$book_id) {
    echo json_encode(['error' => 'Не указана книга']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, available FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book) {
    echo json_encode(['error' => 'Книга не найдена']);
    exit;
}

if ($book['available'] <= 0) {
    echo json_encode(['error' => 'Книга временно недоступна']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM requests WHERE user_id = ? AND book_id = ? AND status = 'pending'");
$stmt->execute([$user_id, $book_id]);
if ($stmt->fetch()) {
    echo json_encode(['error' => 'Заявка на эту книгу уже отправлена']);
    exit;
}

$stmt = $pdo->prepare("
    SELECT id FROM loans 
    WHERE user_id = ? AND book_id = ? AND return_date IS NULL
");
$stmt->execute([$user_id, $book_id]);
if ($stmt->fetch()) {
    echo json_encode(['error' => 'Эта книга уже у вас на руках']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO requests (user_id, book_id) VALUES (?, ?)");
if ($stmt->execute([$user_id, $book_id])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Ошибка при создании заявки']);
}
?>