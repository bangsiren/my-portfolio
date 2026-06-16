
const iDoThingsBox = document.querySelector('.i-do-things-box');
const thingsIDo = document.querySelector('.things-i-do');
let scrollY = window.scrollY;
let fontSize = parseFloat(getComputedStyle(thingsIDo).fontSize);
let originalFontSize = fontSize; // Store the original font size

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
        submitBtn.textContent = 'Sending...';
    });
}

document.addEventListener('DOMContentLoaded', initContactForm);