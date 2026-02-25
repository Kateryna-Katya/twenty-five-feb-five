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
                Privacy Policy
            </div>
            
            <h1 class="section-title">Политика <span class="text-gradient">конфиденциальности</span></h1>

            <div class="legal-content">
                <div class="strategy-card" style="margin-bottom: 30px; border-left: 4px solid var(--color-purple);">
                    <p class="lead-text" style="margin-bottom: 0;">
                        Настоящая политика конфиденциальности распространяется на персональные данные,
                        предоставляемые клиентами <strong><?= $domainTitle ?></strong>, как для оказания услуг по карьерному консультированию, так и для других взаимодействий в рамках нашей передовой цифровой инфраструктуры.
                    </p>
                </div>

                <div class="policy-notice" style="opacity: 0.8; font-size: 0.95rem; margin-bottom: 40px;">
                    <p>
                        <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения в положения Политики. Обратите внимание, что наши ресурсы могут содержать ссылки на сторонние сайты. Предоставляя свои данные для «программ пассивного дохода» или «стратегий роста», вы даете согласие на их обработку способами, предусмотренными настоящей Политикой.
                    </p>
                </div>

                <h2 style="margin-bottom: 25px;">Порядок сбора, хранения и уничтожения</h2>
                <div class="contact-cards" style="margin-bottom: 40px; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                    <div class="bento-item" style="flex-direction: row; align-items: center; gap: 20px;">
                        <i data-lucide="clock" style="color: var(--color-carrot); flex-shrink: 0;"></i>
                        <div>
                            <span style="display: block; font-size: 0.8rem; opacity: 0.5;">Срок хранения</span>
                            <strong>До 75 лет</strong>
                        </div>
                    </div>
                    <div class="bento-item" style="flex-direction: row; align-items: center; gap: 20px;">
                        <i data-lucide="user-check" style="color: var(--color-purple); flex-shrink: 0;"></i>
                        <div>
                            <span style="display: block; font-size: 0.8rem; opacity: 0.5;">Основание</span>
                            <strong>Ваше согласие</strong>
                        </div>
                    </div>
                </div>
                
                <p style="margin-bottom: 40px;">
                    Для предотвращения утечки данных мы используем экспертную поддержку и комплекс мер безопасности. Уничтожение или блокирование данных осуществляется по запросу клиента или при достижении целей сбора в рамках законодательства Англии.
                </p>

                <div class="bento-grid" style="grid-template-rows: auto; margin-bottom: 50px;">
                    <div class="bento-item bento-item--main" style="grid-column: span 1; grid-row: span 1; min-height: auto;">
                        <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                            <i data-lucide="cpu" style="color: var(--color-carrot);"></i> Техническая информация
                        </h3>
                        <ul class="legal-list">
                            <li>IP-адрес и время доступа к платформе</li>
                            <li>Источники перехода на <strong><?= $fullDomain ?></strong></li>
                            <li>Данные браузера и AI-аналитика просмотров блоков</li>
                        </ul>
                    </div>
                    <div class="bento-item" style="border-color: var(--color-purple);">
                        <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                            <i data-lucide="fingerprint" style="color: var(--color-purple);"></i> Персонализация
                        </h3>
                        <ul class="legal-list">
                            <li>Имя пользователя</li>
                            <li>E-mail и контактный телефон</li>
                            <li>История запросов на карьерный апгрейд</li>
                        </ul>
                    </div>
                </div>

                <h2 style="margin-bottom: 25px;">Цели обработки персональных данных</h2>
                <ul class="legal-list" style="margin-bottom: 40px;">
                    <li>Предоставление доступа к инновационной платформе карьерного роста.</li>
                    <li>Учет пожеланий при разработке новых AI-инструментов.</li>
                    <li>Информирование о практиках, применимых уже сегодня, и материалах блога.</li>
                    <li>Обеспечение экспертной обратной связи по всем вопросам.</li>
                </ul>

                <h2 style="margin-bottom: 25px;">Использование Cookies</h2>
                <p style="margin-bottom: 40px;">
                    Файлы cookie позволяют нам анализировать трафик в Великобритании и Европе, сохраняя ваши предпочтения (например, настройки региона Англия). Это делает использование <strong><?= $fullDomain ?></strong> более удобным и персонализированным.
                </p>

                <div class="contact-info-block" style="text-align: center; background: linear-gradient(135deg, rgba(126, 87, 194, 0.1), rgba(255, 112, 67, 0.1)); border: 1px solid var(--color-glass);">
                    <h2 style="margin-bottom: 15px;">Ваши права</h2>
                    <p style="margin-bottom: 25px;">
                        Если вы хотите отредактировать свои данные или отозвать согласие, свяжитесь с поддержкой <strong><?= $domainTitle ?></strong>:
                    </p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="btn btn--primary">hello@<?= $fullDomain ?></a>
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