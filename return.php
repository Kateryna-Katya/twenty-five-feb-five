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
                Payment & Refunds
            </div>
            
            <h1 class="section-title">Политика <span class="text-gradient">возврата средств</span></h1>
            
            <div class="legal-content">
                <div class="strategy-card" style="margin-bottom: 40px; border-left: 4px solid var(--color-carrot);">
                    <p class="lead-text" style="margin-bottom: 0;">
                        Мы стремимся к максимальной прозрачности во взаимоотношениях с нашими клиентами. 
                        В <strong><?= $domainTitle ?></strong> предусмотрена четкая процедура возврата средств, 
                        основанная на качестве предоставляемых услуг и защите прав потребителей Великобритании.
                    </p>
                </div>

                <h2 style="margin-bottom: 25px;">Условия для оформления возврата</h2>
                <div class="contact-cards" style="margin-bottom: 50px;">
                    <div class="strategy-card">
                        <div class="strategy-card__icon"><i data-lucide="file-text"></i></div>
                        <h3 class="strategy-card__title">Несоответствие программе</h3>
                        <p class="strategy-card__text">Если содержание консультаций или материалов существенно отличается от заявленного на платформе <strong><?= $domainTitle ?></strong>.</p>
                        <div class="strategy-card__glow"></div>
                    </div>
                    <div class="strategy-card">
                        <div class="strategy-card__icon"><i data-lucide="shield-alert"></i></div>
                        <h3 class="strategy-card__title">Технические проблемы</h3>
                        <p class="strategy-card__text">Критические ошибки в доступе к <strong><?= $fullDomain ?></strong>, которые не были устранены нашей поддержкой в течение 48 часов.</p>
                        <div class="strategy-card__glow"></div>
                    </div>
                    <div class="strategy-card">
                        <div class="strategy-card__icon"><i data-lucide="timer"></i></div>
                        <h3 class="strategy-card__title">Период охлаждения</h3>
                        <p class="strategy-card__text">Отказ от услуг в течение 14 дней с момента оплаты (согласно законам Англии), если консультация еще не была проведена.</p>
                        <div class="strategy-card__glow"></div>
                    </div>
                </div>

                <div class="procedure-block" style="background: var(--color-glass); padding: 40px; border-radius: 30px; margin-bottom: 50px; border: 1px solid rgba(255,255,255,0.05);">
                    <h2 style="margin-bottom: 20px;">Процедура запроса на возврат</h2>
                    <p style="margin-bottom: 30px;">Чтобы инициировать процедуру на платформе <strong><?= $domainTitle ?></strong>, выполните следующие шаги:</p>
                    
                    <div class="steps-mini" style="display: grid; gap: 15px;">
                        <div class="bento-item" style="flex-direction: row; align-items: center; gap: 20px; padding: 15px 25px;">
                            <span style="background: var(--color-carrot); color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0;">1</span>
                            <span>Письмо на <a href="mailto:hello@<?= $fullDomain ?>" class="text-gradient" style="font-weight: 700;">hello@<?= $fullDomain ?></a></span>
                        </div>
                        <div class="bento-item" style="flex-direction: row; align-items: center; gap: 20px; padding: 15px 25px;">
                            <span style="background: var(--color-purple); color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0;">2</span>
                            <span>Тема: «Запрос на возврат средств — <?= $domainTitle ?>»</span>
                        </div>
                        <div class="bento-item" style="flex-direction: row; align-items: center; gap: 20px; padding: 15px 25px;">
                            <span style="background: var(--color-carrot); color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0;">3</span>
                            <span>Укажите ваши данные: ФИО, дату платежа и подробную причину запроса.</span>
                        </div>
                    </div>
                </div>

                <h2 style="margin-bottom: 25px;">Сроки и способ возврата</h2>
                <p style="margin-bottom: 40px;">
                    После одобрения запроса возврат будет произведен в течение <strong>7–14 рабочих дней</strong>. 
                    Средства возвращаются тем же способом, которым была совершена оплата. Обратите внимание, что фактический срок зачисления зависит от регламента вашего банка в Великобритании или стране вашего пребывания.
                </p>

                <div class="warning-block" style="border-top: 1px solid var(--color-glass); padding-top: 40px; margin-bottom: 50px;">
                    <h2 style="color: var(--color-carrot); margin-bottom: 25px;">Исключения и ограничения</h2>
                    <ul class="legal-list">
                        <li>Запрос подан по истечении 14 календарных дней с момента совершения транзакции.</li>
                        <li>Услуга по карьерному консультированию была оказана в полном объеме.</li>
                        <li>Вы получили доступ к цифровым материалам и использовали более 30% контента.</li>
                        <li>Нарушение правил использования платформы <strong><?= $domainTitle ?></strong>.</li>
                    </ul>
                </div>

                <div class="contact-info-block" style="text-align: center;">
                    <h2 style="margin-bottom: 15px;">Свяжитесь с нами</h2>
                    <p style="margin-bottom: 25px;">По всем вопросам, связанным с платежами и возвратами, обращайтесь в службу поддержки:</p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="btn btn--primary">Написать в Support</a>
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