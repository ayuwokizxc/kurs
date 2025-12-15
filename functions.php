<?php
function getServices($pdo) {
    $stmt = $pdo->query("SELECT * FROM services");
    return $stmt->fetchAll();
}

function getServiceById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getOrders($pdo) {
    $sql = "SELECT orders.*, services.title as service_title 
            FROM orders 
            LEFT JOIN services ON orders.service_id = services.id 
            ORDER BY created_at DESC";
    return $pdo->query($sql)->fetchAll();
}
?>