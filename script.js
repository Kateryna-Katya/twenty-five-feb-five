/**
 * Site: twenty-five-feb-five
 * Final Integrated Script: Three.js + GSAP + Canvas + Forms
 */

// 1. Регистрация плагина ScrollTrigger (сразу при загрузке файла)
if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
}

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 2. Инициализация иконок Lucide ---
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // --- 3. Глобальный Canvas Фон (Морковные и фиолетовые частицы) ---
    const initCanvas = () => {
        const canvas = document.getElementById('hero-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let particles = [];
        
        const resize = () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        };

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = Math.random() * 0.4 - 0.2;
                this.speedY = Math.random() * 0.4 - 0.2;
                this.color = Math.random() > 0.5 ? '#FF7043' : '#7E57C2';
                this.opacity = Math.random() * 0.4;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.reset();
            }
            draw() {
                ctx.globalAlpha = this.opacity;
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        for (let i = 0; i < 60; i++) particles.push(new Particle());

        const animate = () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => { p.update(); p.draw(); });
            requestAnimationFrame(animate);
        };

        window.addEventListener('resize', resize);
        resize();
        animate();
    };

    // --- 4. Three.js Hero Сфера (Интерактивная сеть) ---
    const initThree = () => {
        const container = document.getElementById('three-container');
        if (!container || typeof THREE === 'undefined') return;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        
        renderer.setSize(container.clientWidth, container.clientHeight);
        container.appendChild(renderer.domElement);

        const group = new THREE.Group();
        scene.add(group);

        const geometry = new THREE.IcosahedronGeometry(2, 2);
        const material = new THREE.MeshBasicMaterial({ color: 0x7E57C2, wireframe: true, transparent: true, opacity: 0.25 });
        const sphere = new THREE.Mesh(geometry, material);
        group.add(sphere);

        const pointsGeom = new THREE.IcosahedronGeometry(2.1, 2);
        const pointsMat = new THREE.PointsMaterial({ color: 0xFF7043, size: 0.07 });
        const dots = new THREE.Points(pointsGeom, pointsMat);
        group.add(dots);

        camera.position.z = 5;

        let mouseX = 0, mouseY = 0;
        document.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth) - 0.5;
            mouseY = (e.clientY / window.innerHeight) - 0.5;
        });

        const animate = () => {
            requestAnimationFrame(animate);
            group.rotation.y += 0.002;
            group.rotation.x += (mouseY * 0.3 - group.rotation.x) * 0.05;
            group.rotation.y += (mouseX * 0.3 - group.rotation.y) * 0.05;
            renderer.render(scene, camera);
        };
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = container.clientWidth / container.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.clientWidth, container.clientHeight);
        });
    };

    // --- 5. ФИКС GSAP: Анимация появления всех секций ---
    const initAnimations = () => {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

        const appearanceHelper = (selector, triggerSelector, xMove = 0, yMove = 50) => {
            const elements = document.querySelectorAll(selector);
            if (!elements.length) return;

            gsap.fromTo(elements, 
                { 
                    autoAlpha: 0, 
                    y: yMove, 
                    x: xMove 
                }, 
                {
                    scrollTrigger: {
                        trigger: triggerSelector,
                        start: "top 85%",
                        toggleActions: "play none none reverse"
                    },
                    autoAlpha: 1,
                    y: 0,
                    x: 0,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: "power2.out",
                    overwrite: "auto"
                }
            );
        };

        // Запуск для каждой секции
        appearanceHelper(".hero__content > *", ".hero", 0, 30);
        appearanceHelper(".strategy-card", ".strategies__grid");
        appearanceHelper(".bento-item", ".bento-grid");
        appearanceHelper(".blog-card", ".blog__grid");
        
        // Roadmap анимируем по одному
        document.querySelectorAll('.roadmap-step').forEach((step, i) => {
            gsap.fromTo(step, 
                { autoAlpha: 0, x: i % 2 === 0 ? -40 : 40 }, 
                {
                    scrollTrigger: { trigger: step, start: "top 90%" },
                    autoAlpha: 1, x: 0, duration: 1, ease: "power2.out"
                }
            );
        });
    };

    // --- 6. Контакты, Капча и Валидация ---
    const initContactLogic = () => {
        const form = document.getElementById('ajax-form');
        const phone = document.getElementById('phone-input');
        const captchaLabel = document.getElementById('captcha-question');
        const status = document.getElementById('form-status');

        if (!form) return;

        // Математическая капча
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 10) + 1;
        const sum = n1 + n2;
        if (captchaLabel) captchaLabel.textContent = `${n1} + ${n2} = `;

        // Фильтр только цифр для телефона
        phone?.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^\d+]/g, '');
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const userAnswer = parseInt(document.getElementById('captcha-answer').value);

            if (userAnswer !== sum) {
                alert("Ошибка! Проверьте сумму в капче.");
                return;
            }

            status.style.display = "block";
            status.className = "form-status success";
            status.textContent = "Ваше сообщение отправлено! Мы свяжемся с вами в ближайшее время.";
            form.reset();
        });
    };

    // --- 7. UI: Мобильное меню и Cookies ---
    const initUI = () => {
        const burger = document.getElementById('burger-menu');
        const overlay = document.getElementById('mobile-overlay');
        const close = document.getElementById('close-menu');
        const links = document.querySelectorAll('.mobile-link');

        const toggleMenu = () => overlay.classList.toggle('active');
        burger?.addEventListener('click', toggleMenu);
        close?.addEventListener('click', toggleMenu);
        links.forEach(l => l.addEventListener('click', toggleMenu));

        // Cookies
        const cookiePopup = document.getElementById('cookie-popup');
        const acceptBtn = document.getElementById('accept-cookies');
        if (!localStorage.getItem('cookies-accepted') && cookiePopup) {
            setTimeout(() => cookiePopup.classList.add('show'), 3000);
        }
        acceptBtn?.addEventListener('click', () => {
            localStorage.setItem('cookies-accepted', 'true');
            cookiePopup.classList.remove('show');
        });
    };

    // --- Запуск всех систем ---
    initCanvas();
    initThree();
    initAnimations();
    initContactLogic();
    initUI();
});