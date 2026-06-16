
const iDoThingsBox = document.querySelector('.i-do-things-box');
const thingsIDo = document.querySelector('.things-i-do');
let scrollY = window.scrollY;
let fontSize = thingsIDo ? parseFloat(getComputedStyle(thingsIDo).fontSize) : 16;
let originalFontSize = fontSize;

if (iDoThingsBox && thingsIDo) {
window.addEventListener('scroll', () => {
    const newScrollY = window.scrollY;
    
    // Check the screen width
    const screenWidth = window.innerWidth;

    if (screenWidth >= 1160) {
        // Move to the right and increase font size when scrolling down
        if (newScrollY > scrollY) {
            iDoThingsBox.style.transform = 'translateX(100px)';
            fontSize += 0.5;
            thingsIDo.style.fontSize = fontSize + 'px';
        }

        // Move back and reduce font size when scrolling up
        if (newScrollY < scrollY) {
            iDoThingsBox.style.transform = 'translateX(0)';
            fontSize -= 4;
            thingsIDo.style.fontSize = fontSize + 'px';
        }

        // Reset font size to the original size when it's smaller
        if (fontSize < originalFontSize) {
            fontSize = originalFontSize;
            thingsIDo.style.fontSize = fontSize + 'px';
        }
    }

    scrollY = newScrollY;
});
}

// Me Content — fade up while scrolling down, restore when stopped or scrolling up
const meContent = document.querySelector('.me-content');

if (meContent) {
    let lastScrollY = window.scrollY;
    let meScrollTimer = null;

    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        const scrollingDown = currentScrollY > lastScrollY + 1;

        if (scrollingDown) {
            meContent.classList.add('is-scrolling');
        } else if (currentScrollY < lastScrollY - 1) {
            meContent.classList.remove('is-scrolling');
        }

        clearTimeout(meScrollTimer);
        meScrollTimer = setTimeout(() => {
            meContent.classList.remove('is-scrolling');
        }, 220);

        lastScrollY = currentScrollY;
    }, { passive: true });
}


// About me Section
const aboutMeSection = document.querySelector('.about-me-section');

if (aboutMeSection) {
function checkAboutMeSlide() {
    const elementRect = aboutMeSection.getBoundingClientRect();
    const inViewport = (elementRect.top < window.innerHeight && elementRect.bottom >= 0);

    if (inViewport) {
        aboutMeSection.classList.add('slide-in-about');
        window.removeEventListener('scroll', checkAboutMeSlide);
    }
}

window.addEventListener('scroll', checkAboutMeSlide);
window.addEventListener('resize', checkAboutMeSlide);
}

// EXP SECTION 
document.addEventListener("DOMContentLoaded", function () {
    const expSection = document.querySelector('.exp-section');

    function handleExpSectionSlide() {
        const elementRect = expSection.getBoundingClientRect();
        const inViewport = elementRect.top < window.innerHeight && elementRect.bottom >= 0;

        if (inViewport) {
            expSection.classList.add('slide-in-exp');
            window.removeEventListener('scroll', handleExpSectionSlide);
        }
    }

    window.addEventListener('scroll', handleExpSectionSlide);
});

// CONTACT SECTION 
document.addEventListener("DOMContentLoaded", function () {
    const contactSection = document.querySelector('.contact-section');

    function handleContactSectionSlide() {
        const elementRect = contactSection.getBoundingClientRect();
        const inViewport = elementRect.top < window.innerHeight && elementRect.bottom >= 0;

        if (inViewport) {
            contactSection.classList.add('slide-in-contact');
            window.removeEventListener('scroll', handleContactSectionSlide);
        }
    }

    window.addEventListener('scroll', handleContactSectionSlide);

    // Manually trigger the animation on page load
    handleContactSectionSlide();
});

// Nav active state — highlights current section while scrolling
function initNavActiveState() {
    const sections = document.querySelectorAll('#work, #about, #expertise, #contact');
    const navLinks = document.querySelectorAll('.nav-links a[href^="#"], .mobile-nav a[href^="#"]');

    if (!sections.length || !navLinks.length) return;

    function setActive(id) {
        navLinks.forEach(link => {
            link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
        });
    }

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            const id = link.getAttribute('href')?.slice(1);
            if (id) setActive(id);
        });
    });

    const observer = new IntersectionObserver((entries) => {
        const visible = entries
            .filter(entry => entry.isIntersecting)
            .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

        if (visible.length) {
            setActive(visible[0].target.id);
        }
    }, {
        rootMargin: '-25% 0px -55% 0px',
        threshold: [0, 0.15, 0.35, 0.55, 0.75, 1],
    });

    sections.forEach(section => observer.observe(section));
}

document.addEventListener('DOMContentLoaded', initNavActiveState);

function initContactForm() {
    const form = document.getElementById('contact-form');
    const submitBtn = document.getElementById('contact-submit-btn');
    const alerts = document.getElementById('contact-alerts');

    if (alerts && alerts.children.length > 0) {
        setTimeout(() => {
            alerts.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 150);
    }

    if (!form || !submitBtn) return;

    form.addEventListener('submit', () => {
        if (!form.checkValidity()) return;

        submitBtn.disabled = true;
        submitBtn.classList.add('is-loading');
        submitBtn.textContent = submitBtn.dataset.sending || 'Sending...';
    });
}

document.addEventListener('DOMContentLoaded', initContactForm);

function initMobileNav() {
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const mobileNav = document.getElementById('mobile-nav');

    if (!hamburgerBtn || !mobileNav) return;

    function setMenuOpen(isOpen) {
        hamburgerBtn.classList.toggle('active', isOpen);
        mobileNav.classList.toggle('open', isOpen);
        hamburgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    hamburgerBtn.addEventListener('click', () => {
        setMenuOpen(!mobileNav.classList.contains('open'));
    });

    mobileNav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => setMenuOpen(false));
    });
}

document.addEventListener('DOMContentLoaded', initMobileNav);

function initLangSwitcher() {
    const switchers = document.querySelectorAll('[data-lang-switcher]');

    switchers.forEach(switcher => {
        switcher.addEventListener('toggle', () => {
            if (!switcher.open) return;

            switchers.forEach(other => {
                if (other !== switcher) {
                    other.open = false;
                }
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-lang-switcher]')) return;

        switchers.forEach(switcher => {
            switcher.open = false;
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;

        switchers.forEach(switcher => {
            switcher.open = false;
        });
    });
}

document.addEventListener('DOMContentLoaded', initLangSwitcher);

const THEME_STORAGE_KEY = 'portfolio-theme';

function getCurrentTheme() {
    const theme = document.documentElement.getAttribute('data-theme');
    return theme === 'light' ? 'light' : 'dark';
}

function updateThemeToggleLabels() {
    const theme = getCurrentTheme();
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const label = theme === 'dark'
            ? button.dataset.labelLight
            : button.dataset.labelDark;
        if (label) {
            button.setAttribute('aria-label', label);
        }
    });
}

function applyTheme(theme, withTransition = false) {
    const root = document.documentElement;

    if (withTransition) {
        root.classList.add('theme-transition');
    }

    root.setAttribute('data-theme', theme);

    try {
        localStorage.setItem(THEME_STORAGE_KEY, theme);
    } catch (_) {}

    updateThemeToggleLabels();

    if (withTransition) {
        window.setTimeout(() => root.classList.remove('theme-transition'), 300);
    }
}

function initThemeToggle() {
    if (!document.documentElement.getAttribute('data-theme')) {
        document.documentElement.setAttribute('data-theme', 'dark');
    }

    updateThemeToggleLabels();

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = getCurrentTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme, true);
        });
    });
}

document.addEventListener('DOMContentLoaded', initThemeToggle);

function initCvDownload() {
    const btn = document.getElementById('cv-download-btn');
    if (!btn) return;

    const viewUrl = btn.dataset.viewUrl;
    const isMobile = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent);

    if (!isMobile || !viewUrl) return;

    btn.addEventListener('click', (e) => {
        e.preventDefault();
        window.open(viewUrl, '_blank', 'noopener,noreferrer');
    });
}

document.addEventListener('DOMContentLoaded', initCvDownload);
