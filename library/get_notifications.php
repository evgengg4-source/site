<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['count' => 0]);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM loans 
    WHERE user_id = ? AND due_date < CURDATE() AND return_date IS NULL
");
$stmt->execute([$user_id]);
$count = $stmt->fetchColumn();

echo json_encode(['count' => (int)$count]);
?>