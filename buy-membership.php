<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$membership_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM memberships WHERE id = ?");
$stmt->execute([$membership_id]);
$membership = $stmt->fetch();

if (!$membership) {
    header('Location: index.php#pricing');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? 'card';
    $purchase_date = date('Y-m-d');
    $expiry_date = date('Y-m-d', strtotime("+{$membership['duration_days']} days"));

    $stmt = $pdo->prepare("
        INSERT INTO user_memberships (user_id, membership_id, purchase_date, expiry_date, status, payment_method) 
        VALUES (?, ?, ?, ?, 'active', ?)
    ");
    
    if ($stmt->execute([$_SESSION['user_id'], $membership_id, $purchase_date, $expiry_date, $payment_method])) {
        $success = 'Абонемент успешно приобретён! Перенаправление в личный кабинет...';
        header('refresh:2;url=dashboard.php');
    } else {
        $error = 'Ошибка при покупке абонемента';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление абонемента | XFITness</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="container header-flex">
        <a href="index.php" class="logo">XFITness</a>
        <nav class="nav-menu">
            <a href="index.php#home">Главная</a>
            <a href="dashboard.php">Личный кабинет</a>
        </nav>
    </div>
</header>

<main>
    <section class="checkout-section">
        <div class="container">
            <div class="checkout-container">
                <h1>Оформление абонемента</h1>
                
                <div class="checkout-membership">
                    <h2><?php echo htmlspecialchars($membership['name']); ?></h2>
                    <div class="price"><?php echo $membership['price']; ?>$ <span>/ месяц</span></div>
                    <p><?php echo htmlspecialchars($membership['description']); ?></p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if (!$success): ?>
                <form method="POST" class="checkout-form">
                    <h3>Способ оплаты</h3>
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card" checked>
                            <span>💳 Банковская карта</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="online">
                            <span>📱 Онлайн-платежи (ЮMoney)</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cash">
                            <span>🏦 Наличные в клубе</span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Оплатить <?php echo $membership['price']; ?>$</button>
                </form>
                <?php endif; ?>
                
                <a href="index.php#pricing" class="back-link">← Вернуться к выбору абонементов</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>