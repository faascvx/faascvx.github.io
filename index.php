<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XFITness - Твой путь к идеальному телу</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="container header-flex">
        <a href="index.php" class="logo">XFITness</a>
        <button class="burger" id="burgerBtn">☰</button>
        <nav class="nav-menu" id="navMenu">
            <a href="#home">Главная</a>
            <a href="#programs">Программы</a>
            <a href="#trainers">Тренеры</a>
            <a href="#pricing">Абонементы</a>
            <a href="#about">О нас</a>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="btn btn-small-nav">Личный кабинет</a>
                <a href="logout.php" class="btn btn-outline-small">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-small-nav">Войти</a>
                <a href="register.php" class="btn btn-primary-small">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <!-- Hero секция -->
    <section id="home" class="hero-section">
        <div class="container hero">
            <div class="hero-content">
                <h1>ИЗМЕНИ СВОЁ <span class="accent">ТЕЛО</span></h1>
                <p class="hero-text">Присоединяйся к крупнейшему фитнес-сообществу. Современное оборудование, опытные тренеры и индивидуальный подход к каждому члену клуба.</p>
                <div class="hero-buttons">
                    <a href="#pricing" class="btn btn-primary">Выбрать абонемент</a>
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-outline">Присоединиться сейчас</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hero-image">
                <img src="image/gym.jpg" alt="Фитнес тренировка">
            </div>
        </div>
    </section>

    <!-- Программы -->
    <section id="programs" class="programs-section">
        <div class="container">
            <h2>ПРОГРАММЫ ТРЕНИРОВОК</h2>
            <p class="section-subtitle">Достигай своих целей с профессиональными программами</p>
            <div class="programs-grid">
                <div class="program-card">
                    <div class="program-img"><img src="image/strength.jpg" alt="Силовой тренинг"></div>
                    <h3>Силовой тренинг</h3>
                    <p>Набор мышечной массы, увеличение силы и выносливости. Программа для мужчин и женщин любого уровня подготовки.</p>
                    <a href="#pricing" class="program-link">Выбрать программу →</a>
                </div>
                <div class="program-card">
                    <div class="program-img"><img src="image/cardio.jpg" alt="Кардио тренировки"></div>
                    <h3>Кардио тренинг</h3>
                    <p>Сжигание жира, укрепление сердечно-сосудистой системы. Эффективные интервальные и мононагрузки.</p>
                    <a href="#pricing" class="program-link">Выбрать программу →</a>
                </div>
                <div class="program-card">
                    <div class="program-img"><img src="image/yoga.jpg" alt="Йога и стретчинг"></div>
                    <h3>Йога и стретчинг</h3>
                    <p>Гибкость, баланс, восстановление после нагрузок. Медитативные практики для тела и духа.</p>
                    <a href="#pricing" class="program-link">Выбрать программу →</a>
                </div>
                <div class="program-card">
                    <div class="program-img"><img src="image/crossfit.jpg" alt="Функциональный тренинг"></div>
                    <h3>Функциональный тренинг</h3>
                    <p>Кроссфит, воркаут, подготовка к спортивным нормативам. Универсальная физическая подготовка.</p>
                    <a href="#pricing" class="program-link">Выбрать программу →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Призыв -->
    <section class="levelup-section">
        <div class="container levelup-wrapper">
            <div class="levelup-text">
                <h2>ГОТОВ<br>ПРОКАЧАТЬ<br>СВОЁ ТЕЛО?</h2>
                <a href="#pricing" class="btn btn-primary">Начать трансформацию</a>
            </div>
            <div class="levelup-description">
                <p>Более 5000 довольных клиентов уже изменили свою жизнь с XFITness. Присоединяйся к сообществу людей, которые не боятся трудностей и стремятся к совершенству каждый день.</p>
            </div>
        </div>
    </section>

    <!-- Тренеры -->
    <section id="trainers" class="trainers-section">
        <div class="container">
            <h2>НАШИ ТРЕНЕРЫ</h2>
            <p class="section-subtitle">Профессионалы с международными сертификатами</p>
            <div class="trainers-grid">
                <div class="trainer-card">
                    <div class="trainer-img"><img src="image/couch1.jpg" alt="Алексей Смирнов"></div>
                    <h3>Алексей Смирнов</h3>
                    <p class="trainer-title">Тренер по силовой подготовке</p>
                    <p>Мастер спорта по пауэрлифтингу. Стаж 8 лет. Помогает достичь результатов даже новичкам.</p>
                </div>
                <div class="trainer-card">
                    <div class="trainer-img"><img src="image/couch2.jpg" alt="Иван Волков"></div>
                    <h3>Иван Волков</h3>
                    <p class="trainer-title">Фитнес-тренер и нутрициолог</p>
                    <p>Сертифицированный специалист по питанию. Составит идеальную программу для похудения.</p>
                </div>
                <div class="trainer-card">
                    <div class="trainer-img"><img src="image/couch3.jpg" alt="Денис Кравцов"></div>
                    <h3>Денис Кравцов</h3>
                    <p class="trainer-title">Инструктор по функциональному тренингу</p>
                    <p>Эксперт по подготовке к соревнованиям. Автор уникальных методик развития выносливости.</p>
                </div>
                <div class="trainer-card">
                    <div class="trainer-img"><img src="image/couch4.jpg" alt="Елена Соколова"></div>
                    <h3>Елена Соколова</h3>
                    <p class="trainer-title">Инструктор по йоге и пилатесу</p>
                    <p>Поможет обрести гибкость, убрать боли в спине и восстановить ментальное равновесие.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Абонементы -->
    <section id="pricing" class="pricing-section">
        <div class="container">
            <h2>АБОНЕМЕНТЫ</h2>
            <p class="section-subtitle">Выбери подходящий тариф и начни тренировки сегодня</p>
            <div class="pricing-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM memberships ORDER BY price");
                $memberships = $stmt->fetchAll();
                foreach ($memberships as $membership):
                    $features = json_decode($membership['features'], true);
                ?>
                <div class="pricing-card" style="border-top: 4px solid <?php echo $membership['color']; ?>">
                    <h3><?php echo htmlspecialchars($membership['name']); ?></h3>
                    <div class="price"><?php echo $membership['price']; ?>$ <span>/ месяц</span></div>
                    <p><?php echo htmlspecialchars($membership['description']); ?></p>
                    <ul>
                        <?php foreach ($features as $feature): ?>
                            <li>✓ <?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if (isLoggedIn()): ?>
                        <a href="buy-membership.php?id=<?php echo $membership['id']; ?>" class="btn btn-primary">Купить абонемент</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary">Зарегистрироваться</a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Почему мы -->
    <section class="whyus-section">
        <div class="container whyus-wrapper">
            <div class="whyus-image">
                <img src="image/gym2.jpg" alt="Интерьер зала">
            </div>
            <div class="whyus-content">
                <h2>ПОЧЕМУ ВЫБИРАЮТ<br>XFITness?</h2>
                <ul>
                    <li>Опытные персональные тренеры</li>
                    <li>Бесплатная консультация для новых членов</li>
                    <li>Спортивное питание и коктейль-бар</li>
                    <li>Доступ в зал 24/7 для премиум-членов</li>
                    <li>Отдельные зоны для групповых занятий</li>
                    <li>Раздевалки с хамамом и сауной</li>
                </ul>
            </div>
        </div>
    </section>
</main>

<!-- Футер -->
<footer id="about">
    <div class="container footer-grid">
        <div class="footer-col">
            <div class="logo">XFITness</div>
            <p>Твой путь к идеальному телу начинается здесь. Тренируйся с удовольствием, достигай результатов с профессионалами.</p>
        </div>
        <div class="footer-col">
            <h4>Программы</h4>
            <ul>
                <li><a href="#programs">Силовой тренинг</a></li>
                <li><a href="#programs">Кардио тренинг</a></li>
                <li><a href="#programs">Йога и стретчинг</a></li>
                <li><a href="#programs">Функциональный тренинг</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>О нас</h4>
            <ul>
                <li><a href="#trainers">Наши тренеры</a></li>
                <li><a href="#pricing">Абонементы</a></li>
                <li><a href="#">Отзывы</a></li>
                <li><a href="#">Вакансии</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Контакты</h4>
            <ul>
                <li>+7 (495) 123-45-67</li>
                <li>info@xfitness.ru</li>
                <li>г. Ижевск, ул. Спортивная, 15</li>
                <li>Ежедневно с 8:00 до 23:00</li>
            </ul>
        </div>
    </div>
    <div class="copyright">
        <p>&copy; <?php echo date('Y'); ?> XFITness. Все права защищены.</p>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>