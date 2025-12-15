<?php
session_start();
require 'config/db.php';
require 'functions.php';

if (isset($_GET['do']) && $_GET['do'] === 'logout') {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (!isset($_SESSION['admin_id'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = $_POST['login'];
        $password = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE login = ?");
        $stmt->execute([$login]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: admin.php");
            exit;
        } else {
            $error = "Неверный логин или пароль";
        }
    }
    ?>
    <!DOCTYPE html>
    <head><link rel="stylesheet" href="css/style.css"></head>
    <body class="admin-login-body">
        <form method="POST" class="login-form">
            <h2>Вход в админку</h2>
            <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
            <p><small>admin / admin123</small></p>
        </form>
    </body>
    <?php
    exit;
}


$action = $_GET['action'] ?? 'dashboard';

if ($action === 'delete_service' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin.php?action=services");
    exit;
}

if ($action === 'update_order' && isset($_POST['order_id'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
    header("Location: admin.php?action=orders");
    exit;
}

if (($action === 'add_service' || $action === 'edit_service') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $id = $_POST['id'] ?? null;
    
    $imagePath = $_POST['current_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'uploads/';
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName);
        $imagePath = $fileName;
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, price=?, image=? WHERE id=?");
        $stmt->execute([$title, $desc, $price, $imagePath, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO services (title, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $desc, $price, $imagePath]);
    }
    header("Location: admin.php?action=services");
    exit;
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-nav { background: #333; padding: 10px; }
        .admin-nav a { color: white; margin-right: 15px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="admin-nav">
    <a href="admin.php?action=orders">Заказы</a>
    <a href="admin.php?action=services">Услуги</a>
    <a href="index.php" target="_blank">На сайт</a>
    <a href="admin.php?do=logout" style="float:right; color: #ff6b6b;">Выход</a>
</div>

<div class="container">
    
    <?php if ($action === 'orders' || $action === 'dashboard'): ?>
        <h2>Заявки клиентов</h2>
        <table>
            <tr>
                <th>ID</th><th>Клиент</th><th>Телефон</th><th>Услуга</th><th>Дата</th><th>Статус</th><th>Действие</th>
            </tr>
            <?php foreach(getOrders($pdo) as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['client_name']) ?></td>
                <td><?= htmlspecialchars($order['phone']) ?></td>
                <td><?= htmlspecialchars($order['service_title'] ?? 'Удалена') ?></td>
                <td><?= $order['event_date'] ?></td>
                <td>
                    <form method="POST" action="admin.php?action=update_order">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <select name="status" onchange="this.form.submit()">
                            <option value="new" <?= $order['status']=='new'?'selected':'' ?>>Новый</option>
                            <option value="approved" <?= $order['status']=='approved'?'selected':'' ?>>Подтвержден</option>
                            <option value="completed" <?= $order['status']=='completed'?'selected':'' ?>>Выполнен</option>
                            <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Отменен</option>
                        </select>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

    <?php elseif ($action === 'services'): ?>
        <h2>Управление услугами <a href="admin.php?action=add_service_form" class="btn-order" style="font-size:14px;">+ Добавить</a></h2>
        <table>
            <tr>
                <th>Фото</th><th>Название</th><th>Цена</th><th>Действия</th>
            </tr>
            <?php foreach(getServices($pdo) as $srv): ?>
            <tr>
                <td><img src="uploads/<?= $srv['image'] ?>" width="50"></td>
                <td><?= htmlspecialchars($srv['title']) ?></td>
                <td><?= $srv['price'] ?></td>
                <td>
                    <a href="admin.php?action=edit_service_form&id=<?= $srv['id'] ?>">Ред.</a> | 
                    <a href="admin.php?action=delete_service&id=<?= $srv['id'] ?>" onclick="return confirm('Удалить?')" style="color:red;">Удалить</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

    <?php elseif ($action === 'add_service_form' || $action === 'edit_service_form'): 
        $srv = null;
        if (isset($_GET['id'])) $srv = getServiceById($pdo, $_GET['id']);
    ?>
        <h2><?= $srv ? 'Редактировать услугу' : 'Новая услуга' ?></h2>
        <form method="POST" action="admin.php?action=<?= $srv ? 'edit_service' : 'add_service' ?>" enctype="multipart/form-data">
            <?php if($srv): ?>
                <input type="hidden" name="id" value="<?= $srv['id'] ?>">
                <input type="hidden" name="current_image" value="<?= $srv['image'] ?>">
            <?php endif; ?>
            
            <label>Название:</label><br>
            <input type="text" name="title" value="<?= $srv['title'] ?? '' ?>" required><br><br>
            
            <label>Описание:</label><br>
            <textarea name="description" required><?= $srv['description'] ?? '' ?></textarea><br><br>
            
            <label>Цена:</label><br>
            <input type="number" name="price" value="<?= $srv['price'] ?? '' ?>" required><br><br>
            
            <label>Изображение:</label><br>
            <?php if($srv && $srv['image']): ?><img src="uploads/<?= $srv['image'] ?>" width="100"><br><?php endif; ?>
            <input type="file" name="image" <?= $srv ? '' : 'required' ?>><br><br>
            
            <button type="submit">Сохранить</button>
        </form>
    <?php endif; ?>

</div>

</body>
</html>