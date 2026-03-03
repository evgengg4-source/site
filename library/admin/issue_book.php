<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$user_id = $data['user_id'] ?? 0;
$book_id = $data['book_id'] ?? 0;
$days = intval($data['days'] ?? 14);

if (!$user_id || !$book_id || $days < 1) {
    echo json_encode(['error' => 'Неверные параметры']);
    exit;
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("SELECT available FROM books WHERE id = ? FOR UPDATE");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
    
    if (!$book) {
        throw new Exception('Книга не найдена');
    }
    
    if ($book['available'] <= 0) {
        throw new Exception('Нет доступных экземпляров');
    }
    
    $stmt = $pdo->prepare("UPDATE books SET available = available - 1 WHERE id = ?");
    $stmt->execute([$book_id]);
    
    $loan_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime("+$days days"));
    
    $stmt = $pdo->prepare("
        INSERT INTO loans (user_id, book_id, loan_date, due_date) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $book_id, $loan_date, $due_date]);
    
    $stmt = $pdo->prepare("
        UPDATE requests 
        SET status = 'approved' 
        WHERE user_id = ? AND book_id = ? AND status = 'pending'
    ");
    $stmt->execute([$user_id, $book_id]);
    
    $pdo->commit();
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['error' => $e->getMessage()]);
}
?>