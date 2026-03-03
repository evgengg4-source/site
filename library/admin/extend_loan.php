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
$days = intval($data['days'] ?? 14);

if (!$loan_id || $days < 1) {
    echo json_encode(['error' => 'Неверные параметры']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE loans 
        SET due_date = DATE_ADD(due_date, INTERVAL ? DAY) 
        WHERE id = ? AND return_date IS NULL
    ");
    $stmt->execute([$days, $loan_id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Запись не найдена или книга уже возвращена']);
    }
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>