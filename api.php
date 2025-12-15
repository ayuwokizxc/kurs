<?php
require 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['date'] ?? '';
    $service_id = $_POST['service_id'] ?? 0;

    if (empty($name) || empty($phone) || empty($date)) {
        echo json_encode(['status' => 'error', 'message' => 'Заполните все поля']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO orders (client_name, phone, event_date, service_id) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $phone, $date, $service_id])) {
        echo json_encode(['status' => 'success', 'message' => 'Заявка успешно отправлена!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Ошибка сохранения']);
    }
}
?>