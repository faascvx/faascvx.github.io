<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = getUser($pdo, $_SESSION['user_id']);
$active_membership = getActiveMembership($pdo, $_SESSION['user_id']);

// История покупок
$stmt = $pdo->prepare("
    SELECT um.*, m.name as membership_name, m.price 
    FROM user_memberships um
    JOIN memberships m ON um.membership_id = m.id
    WHERE um.user_id = ?
    ORDER BY um.purchase_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$purchases = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | XFITness</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="container header-flex">
        <a href="index.php" class="logo">XFITness</a>
        <button class="burger" id="burgerBtn">☰</button>
        <nav class="nav-menu" id="navMenu">
            <a href="index.php#home">Главная</a>
            <a href="index.php#programs">Программы</a>
            <a href="index.php#pricing">Абонементы</a>
            <a href="dashboard.php" class="active">Личный кабинет</a>
            <a href="logout.php" class="btn btn-outline-small">Выйти</a>
        </nav>
    </div>
</header>

<main>
    <section class="dashboard-section">
        <div class="container">
            <h1>Личный кабинет</h1>
            <p class="section-subtitle">Добро пожаловать, <?php echo htmlspecialchars($user['full_name']); ?>!</p>

            <div class="dashboard-grid">
                <!-- Информация о пользователе -->
                <div class="dashboard-card">
                    <h3>Информация о профиле</h3>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Телефон:</span>
                        <span><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : 'Не указан'; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Возраст:</span>
                        <span><?php echo $user['age'] ? $user['age'] . ' лет' : 'Не указан'; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Пол:</span>
                        <span><?php 
                            $genders = ['male' => 'Мужской', 'female' => 'Женский'];
                            echo isset($genders[$user['gender']]) ? $genders[$user['gender']] : 'Не указан';
                        ?></span>
                    </div>
                </div>

                <!-- Активный абонемент -->
                <div class="dashboard-card">
                    <h3>Мой абонемент</h3>
                    <?php if ($active_membership): ?>
                        <div class="active-membership">
                            <div class="membership-name"><?php echo htmlspecialchars($active_membership['name']); ?></div>
                            <div class="membership-price"><?php echo $active_membership['price']; ?>$ / месяц</div>
                            <div class="membership-dates">
                                <div>Активирован: <?php echo date('d.m.Y', strtotime($active_membership['purchase_date'])); ?></div>
                                <div>Действует до: <?php echo date('d.m.Y', strtotime($active_membership['expiry_date'])); ?></div>
                            </div>
                            <div class="days-left">
                                <?php 
                                $days_left = (strtotime($active_membership['expiry_date']) - time()) / 86400;
                                $days_left = round($days_left);
                                if ($days_left > 0):
                                ?>
                                    Осталось дней: <strong><?php echo $days_left; ?></strong>
                                <?php else: ?>
                                    <span class="expired">Абонемент истёк</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p>У вас нет активного абонемента.</p>
                        <a href="index.php#pricing" class="btn btn-primary" style="margin-top: 16px;">Купить абонемент</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- История покупок -->
            <div class="dashboard-card full-width">
                <h3>История покупок</h3>
                <?php if (count($purchases) > 0): ?>
                    <table class="purchases-table">
                        <tr>
                            <th>Абонемент</th>
                            <th>Цена</th>
                            <th>Дата покупки</th>
                            <th>Действует до</th>
                            <th>Статус</th>
                        </tr>
                        <?php foreach ($purchases as $purchase): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($purchase['membership_name']); ?></td>
                                <td><?php echo $purchase['price']; ?>$</td>
                                <td><?php echo date('d.m.Y', strtotime($purchase['purchase_date'])); ?></td>
                                <td><?php echo date('d.m.Y', strtotime($purchase['expiry_date'])); ?></td>
                                <td>
                                    <?php if ($purchase['status'] === 'active' && strtotime($purchase['expiry_date']) > time()): ?>
                                        <span class="status-active">Активен</span>
                                    <?php else: ?>
                                        <span class="status-expired">Истёк</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>У вас пока нет покупок.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script src="script.js"></script>
</body>
</html>