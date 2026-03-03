<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$request_id = $data['request_id'] ?? 0;

if (!$request_id) {
    echo json_encode(['error' => 'Не указана заявка']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE requests SET status = 'rejected' WHERE id = ? AND status = 'pending'");
    $stmt->execute([$request_id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Заявка не найдена или уже обработана']);
    }
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>