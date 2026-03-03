<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$loan_id = $data['loan_id'] ?? 0;

if (!$loan_id) {
    echo json_encode(['error' => 'Не указана запись о выдаче']);
    exit;
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("SELECT book_id FROM loans WHERE id = ? AND return_date IS NULL");
    $stmt->execute([$loan_id]);
    $loan = $stmt->fetch();
    
    if (!$loan) {
        throw new Exception('Запись не найдена или книга уже возвращена');
    }
    
    $stmt = $pdo->prepare("UPDATE loans SET return_date = CURDATE() WHERE id = ?");
    $stmt->execute([$loan_id]);
    
    $stmt = $pdo->prepare("UPDATE books SET available = available + 1 WHERE id = ?");
    $stmt->execute([$loan['book_id']]);
    
    $pdo->commit();
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['error' => $e->getMessage()]);
}
?>