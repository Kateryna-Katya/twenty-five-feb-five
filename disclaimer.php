<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Карьерный апгрейд и инновационные стратегии роста</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><defs><linearGradient id='g' x1='0%' y1='0%' x2='100%' y2='100%'><stop offset='0%' style='stop-color:%23FF7043'/><stop offset='100%' style='stop-color:%237E57C2'/></linearGradient></defs><rect x='4' y='18' width='6' height='10' rx='2' fill='url(%23g)'/><rect x='13' y='12' width='6' height='16' rx='2' fill='url(%23g)'/><rect x='22' y='4' width='6' height='24' rx='2' fill='url(%23g)'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Manrope:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <canvas id="hero-canvas"></canvas>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>
            
            <nav class="nav" id="main-nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#strategies" class="nav__link">Стратегии</a></li>
                    <li><a href="./#ai-tools" class="nav__link">AI-Инструменты</a></li>
                    <li><a href="./#mentoring" class="nav__link">Менторинг</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--primary">Связаться</a>
                <button class="burger" id="burger-menu" aria-label="Menu">
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <div class="hero__badge">
                <span class="hero__badge-dot"></span>
                Risk Disclosure
            </div>
            
            <div class="legal-header" style="display: flex; align-items: center; gap: 20px; margin-bottom: 40px;">
                <i data-lucide="alert-triangle" style="color: var(--color-carrot); width: 40px; height: 40px;"></i>
                <h1 class="section-title" style="margin-bottom: 0;">Отказ от <span class="text-gradient">ответственности</span></h1>
            </div>

            <div class="legal-content">
                <div class="legal-block" style="background: var(--color-glass); padding: 30px; border-radius: 20px; border-left: 4px solid var(--color-carrot); margin-bottom: 30px;">
                    <p>
                        <strong>Общая информация:</strong> Все материалы, экспертные статьи и сведения,
                        опубликованные на платформе <strong><?= $domainTitle ?></strong>, носят исключительно
                        информационно-ознакомительный характер. Они не являются и не должны
                        рассматриваться как персональная инвестиционная рекомендация,
                        профессиональный юридический совет или стратегия, гарантирующая результат. 
                        Решения, которые меняют правила игры, требуют индивидуального подхода.
                    </p>
                </div>

                <div class="legal-block" style="margin-bottom: 30px;">
                    <p>
                        <strong>Отсутствие гарантий:</strong> Команда <strong><?= $domainTitle ?></strong> не дает никаких гарантий
                        относительно точности или актуальности представленной информации. Любые упоминания 
                        «программ пассивного дохода» или «стратегий роста на базе инноваций» являются 
                        методологиями, доказавшими эффективность в прошлом, но не гарантируют аналогичных 
                        результатов в будущем. Ваш карьерный апгрейд зависит от ваших действий и рыночной конъюнктуры в Англии и ЕС.
                    </p>
                </div>

                <div class="legal-block" style="margin-bottom: 30px;">
                    <p>
                        <strong>Ограничение ответственности:</strong> Администрация сайта <strong><?= $fullDomain ?></strong>,
                        его владельцы и эксперты не несут ответственности за любые прямые или косвенные убытки, 
                        возникшие в результате использования контента. Вся ответственность за применение наших 
                        AI-инструментов и пошаговых путей лежит исключительно на пользователе.
                    </p>
                </div>

                <div class="legal-block risk-warning" style="background: rgba(126, 87, 194, 0.1); padding: 30px; border-radius: 20px; border: 1px solid var(--color-purple); margin-bottom: 30px;">
                    <p>
                        <strong>Предупреждение о рисках:</strong> Любая передовая цифровая инфраструктура и 
                        изменение профессионального статуса сопряжены с определенным уровнем риска. 
                        Прежде чем внедрять практики, применимые уже сегодня, мы настоятельно рекомендуем 
                        проконсультироваться с независимым специалистом в вашей юрисдикции.
                    </p>
                </div>

                <div class="legal-block agreement" style="opacity: 0.7; font-size: 0.9rem;">
                    <p>
                        <strong>Подтверждение пользователя:</strong> Используя сайт <strong><?= $domainTitle ?></strong>, 
                        вы подтверждаете, что действуете по собственной воле, полностью осознаете и принимаете 
                        все условия данного дисклеймера. Платформа уже доступна в Европе и работает согласно 
                        местному законодательству.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#hero" class="logo logo--footer">
                    <span class="logo__dot"></span>
                    <span class="logo__text"><?= $domainTitle ?></span>
                </a>
                <p class="footer__description">
                    Технологии нового поколения для вашего профессионального восхождения. Переосмыслите подход к развитию вместе с нами.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Навигация</h4>
                <ul class="footer__links">
                    <li><a href="./#hero">Главная</a></li>
                    <li><a href="./#strategies">Стратегии роста</a></li>
                    <li><a href="./#ai-tools">AI-инструменты</a></li>
                    <li><a href="./#blog">Статьи</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Документы</h4>
                <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contact-info">
                    <li>
                        <i data-lucide="map-pin"></i>
                        <span>42-44 Bishopsgate, London EC2N 4AH, United Kingdom</span>
                    </li>
                    <li>
                        <i data-lucide="phone"></i>
                        <a href="tel:+442063871916">+44 20 6387 1916</a>
                    </li>
                    <li>
                        <i data-lucide="mail"></i>
                        <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="container footer__bottom">
            <p>&copy; <?= date('Y') ?> <?= $domainTitle ?>. Платформа уже доступна в Европе.</p>
        </div>
    </footer>
            
    <div class="mobile-menu" id="mobile-overlay">
        <button class="mobile-menu__close" id="close-menu"><i data-lucide="x"></i></button>
        <nav class="mobile-nav">
            <a href="./#hero" class="mobile-link">Главная</a>
            <a href="./#strategies" class="mobile-link">Стратегии</a>
            <a href="./#ai-tools" class="mobile-link">AI-Инструменты</a>
            <a href="./#mentoring" class="mobile-link">Менторинг</a>
            <a href="./#blog" class="mobile-link">Блог</a>
            <a href="./#contact" class="mobile-link btn btn--primary">Запросить доступ</a>
        </nav>
    </div>
    
    <div id="cookie-popup" class="cookie-popup">
        <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
        <button id="accept-cookies" class="btn btn--primary">Принять</button>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="script.js"></script>
</body>
</html>