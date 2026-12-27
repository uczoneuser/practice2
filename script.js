(() => {
    const body = document.body;
    const savedTheme = localStorage.getItem('list-theme');
    if (savedTheme === 'dark') body.classList.add('dark-theme');
    const updateThemeButton = () => {
        if (!themeButton) return;
        const dark = body.classList.contains('dark-theme');
        themeButton.querySelector('.theme-icon').innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' + (dark
            ? '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M19 5l-1.5 1.5M6.5 17.5L5 19"/>'
            : '<path d="M21 13A9 9 0 1 1 11 3a7 7 0 0 0 10 10z"/>') + '</svg>';
        themeButton.setAttribute('aria-label', dark ? 'Включить светлую тему' : 'Включить тёмную тему');
        themeButton.setAttribute('title', dark ? 'Включить светлую тему' : 'Включить тёмную тему');
    };

    const themeButton = document.querySelector('.theme-toggle');
    updateThemeButton();
    if (themeButton) {
        themeButton.addEventListener('click', () => {
            body.classList.toggle('dark-theme');
            localStorage.setItem('list-theme', body.classList.contains('dark-theme') ? 'dark' : 'light');
            updateThemeButton();
        });
    }

    const menuButton = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');
    if (menuButton && nav) {
        menuButton.addEventListener('click', () => {
            const opened = nav.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(opened));
        });
    }

    document.querySelectorAll('[data-book-showcase]').forEach((showcase) => {
        const track = showcase.querySelector('.book-showcase__track');
        const slides = Array.from(showcase.querySelectorAll('.book-showcase__slide'));
        const counter = showcase.querySelector('[data-book-count]');
        const previous = showcase.querySelector('[data-book-prev]');
        const next = showcase.querySelector('[data-book-next]');
        if (!track || !slides.length || !previous || !next) return;

        let current = 0;
        let timer = null;

        const show = (index) => {
            current = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${current * 100}%)`;
            slides.forEach((slide, i) => slide.setAttribute('aria-hidden', String(i !== current)));
            if (counter) counter.textContent = `${current + 1} / ${slides.length}`;
        };

        // автопрокрутка каждые 3 секунды, после клика отсчёт начинается заново
        const restart = () => {
            window.clearInterval(timer);
            timer = window.setInterval(() => show(current + 1), 3000);
        };

        previous.addEventListener('click', () => { show(current - 1); restart(); });
        next.addEventListener('click', () => { show(current + 1); restart(); });

        // пауза, пока пользователь рассматривает обложку
        const pause = () => window.clearInterval(timer);
        showcase.addEventListener('mouseenter', pause);
        showcase.addEventListener('mouseleave', restart);
        showcase.addEventListener('focusin', pause);
        showcase.addEventListener('focusout', restart);

        show(0);
        restart();
    });

    document.querySelectorAll('[data-confirm]').forEach((button) => {
        button.addEventListener('click', (event) => {
            if (!window.confirm(button.dataset.confirm)) event.preventDefault();
        });
    });
})();
