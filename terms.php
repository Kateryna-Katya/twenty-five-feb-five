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
                Terms & Conditions
            </div>
            
            <h1 class="section-title">Условия <span class="text-gradient">использования</span></h1>

            <div class="legal-content">
                <div class="strategy-card" style="margin-bottom: 40px; border-left: 4px solid var(--color-purple);">
                    <p class="lead-text" style="margin-bottom: 0;">
                        Добро пожаловать на <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                        представляют собой юридически обязывающий договор между вами и платформой <strong><?= $domainTitle ?></strong>.
                        Используя наш ресурс, вы подтверждаете свое полное согласие с данными правилами, действующими на территории Англии и ЕС.
                    </p>
                </div>

                <div class="legal-section" style="margin-bottom: 40px;">
                    <h2>1. Предмет Соглашения</h2>
                    <p>
                        Компания предоставляет Пользователю доступ к передовой цифровой инфраструктуре сайта
                        <strong><?= $fullDomain ?></strong>, включая: доступ к инновационным материалам, 
                        аналитическим статьям, AI-инструментам для карьерного роста и программам экспертного менторинга.
                    </p>
                </div>

                <div class="legal-section" style="margin-bottom: 40px;">
                    <h2>2. Обязанности и права Пользователя</h2>
                    <p>При использовании платформы <strong><?= $domainTitle ?></strong> запрещается:</p>
                    <ul class="legal-list">
                        <li>Публиковать информацию, которая может нарушить права третьих лиц в Великобритании и ЕС.</li>
                        <li>Предпринимать действия, направленные на нарушение безопасности или стабильности работы <strong><?= $fullDomain ?></strong>.</li>
                        <li>Использовать автоматизированные системы для сбора данных без официального разрешения.</li>
                        <li>Предоставлять ложные сведения при регистрации на бесплатную консультацию.</li>
                    </ul>
                </div>

                <div class="bento-item" style="margin-bottom: 40px; border-color: var(--color-carrot);">
                    <div style="display: flex; align-items: flex-start; gap: 20px;">
                        <i data-lucide="copyright" style="color: var(--color-carrot); flex-shrink: 0; width: 32px; height: 32px;"></i>
                        <div>
                            <h2 style="margin-top: 0; margin-bottom: 15px;">3. Интеллектуальная собственность</h2>
                            <p style="margin-bottom: 0; font-size: 0.95rem;">
                                Весь контент на <strong><?= $fullDomain ?></strong> — включая тексты, код, графику и уникальные методологии — является собственностью Компании. 
                                Вам предоставляется ограниченная лицензия для личного использования в целях построения карьеры. Любое копирование без согласия <strong><?= $domainTitle ?></strong> запрещено.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="legal-section" style="margin-bottom: 40px;">
                    <h2>4. Ограничение ответственности</h2>
                    <div class="warning-block" style="background: rgba(255, 112, 67, 0.05); padding: 25px; border-radius: 16px; border-right: 4px solid var(--color-carrot);">
                        <p style="margin-bottom: 0;">
                            Услуги предоставляются по принципу <strong>«как есть» (as is)</strong>. Мы не несем ответственности за косвенные убытки или решения, принятые вами на основе материалов блога. Индивидуальный успех зависит от рыночных факторов и ваших личных усилий.
                        </p>
                    </div>
                </div>

                <div class="legal-section" style="margin-bottom: 50px;">
                    <h2>5. Разрешение споров</h2>
                    <p>
                        Все споры стороны будут стремиться разрешить путем конструктивных переговоров согласно принципам экспертной поддержки. 
                        В случае невозможности мирного решения, споры подлежат рассмотрению в соответствии с законодательством Великобритании по месту регистрации Оператора в Лондоне.
                    </p>
                </div>

                <div class="contact-info-block" style="text-align: center; border-top: 1px solid var(--color-glass); padding-top: 40px;">
                    <h2 style="margin-bottom: 15px;">Остались вопросы?</h2>
                    <p style="margin-bottom: 25px;">Если у вас возникли вопросы по настоящим Условиям, наша команда готова помочь:</p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="btn btn--primary">Написать hello@<?= $fullDomain ?></a>
                    <p style="margin-top: 25px; font-size: 0.85rem; opacity: 0.5;">
                        Address: 42-44 Bishopsgate, London EC2N 4AH, United Kingdom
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