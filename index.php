<?php
require 'config/db.php';
require 'functions.php';
$services = getServices($pdo);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Праздник Детям - Организация мероприятий</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container">
        <h1>🎈 KidsParty</h1>
        <nav>
            <a href="#catalog">Услуги</a>
            <a href="#contacts">Контакты</a>
            <a href="admin.php" class="btn-admin">Вход для администратора</a>
        </nav>
    </div>
</header>

<main class="container">
    <section id="hero">
        <h2>Лучшие детские праздники у вас дома!</h2>
        <p>Аниматоры, шоу-программы и декорации.</p>
    </section>

    <section id="catalog">
        <h3>Наши услуги</h3>
        <div class="services-grid">
            <?php foreach($services as $service): ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                    <div class="card-body">
                        <h4><?= htmlspecialchars($service['title']) ?></h4>
                        <p><?= nl2br(htmlspecialchars($service['description'])) ?></p>
                        <span class="price"><?= number_format($service['price'], 0, ',', ' ') ?> руб.</span>
                        <button class="btn-order" onclick="openModal(<?= $service['id'] ?>)">Заказать</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Оформление заявки</h3>
        <form id="orderForm">
            <input type="hidden" name="service_id" id="modalServiceId">
            <label>Ваше имя:</label>
            <input type="text" name="name" required>
            <label>Телефон:</label>
            <input type="text" name="phone" required placeholder="+375 (хх) ххх хх хх">
            <label>Дата праздника:</label>
            <input type="date" name="date" required>
            <button type="submit">Отправить заявку</button>
        </form>
        <div id="msg"></div>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>