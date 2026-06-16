
// =============================================================
//  Three.js particle background + GSAP ScrollTrigger animations
// =============================================================

function createParticleCanvas(container, options = {}) {
    if (typeof THREE === 'undefined' || !container) return null;

    const {
        count = 850,
        useWindowSize = false,
    } = options;

    const canvas = document.createElement('canvas');
    canvas.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;';
    container.appendChild(canvas);

    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, 1, 0.1, 100);
    camera.position.z = 6;

    const positions  = new Float32Array(count * 3);
    const velocities = new Float32Array(count * 2);

    for (let i = 0; i < count; i++) {
        positions[i * 3]      = (Math.random() - 0.5) * 30;
        positions[i * 3 + 1]  = (Math.random() - 0.5) * 30;
        positions[i * 3 + 2]  = (Math.random() - 0.5) * 8;
        velocities[i * 2]     = (Math.random() - 0.5) * 0.004;
        velocities[i * 2 + 1] = (Math.random() - 0.5) * 0.004;
    }

    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));

    const sprite = document.createElement('canvas');
    sprite.width = sprite.height = 64;
    const ctx = sprite.getContext('2d');
    const grad = ctx.createRadialGradient(32, 32, 0, 32, 32, 32);
    grad.addColorStop(0,   'rgba(232, 216, 75, 1)');
    grad.addColorStop(0.4, 'rgba(232, 216, 75, 0.8)');
    grad.addColorStop(1,   'rgba(232, 216, 75, 0)');
    ctx.fillStyle = grad;
    ctx.beginPath();
    ctx.arc(32, 32, 32, 0, Math.PI * 2);
    ctx.fill();

    const mat = new THREE.PointsMaterial({
        map: new THREE.CanvasTexture(sprite),
        size: 0.2,
        transparent: true,
        opacity: 0.7,
        sizeAttenuation: true,
        depthWrite: false,
    });

    const cloud = new THREE.Points(geo, mat);
    scene.add(cloud);

    function getSize() {
        if (useWindowSize) {
            return { w: window.innerWidth, h: window.innerHeight };
        }
        return { w: container.clientWidth || window.innerWidth, h: container.clientHeight || window.innerHeight };
    }

    function resize() {
        const { w, h } = getSize();
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    resize();
    window.addEventListener('resize', resize);

    let tx = 0, ty = 0, cx = 0, cy = 0;
    const onMouseMove = e => {
        const { w, h } = getSize();
        tx =  (e.clientX / w - 0.5) * 1.6;
        ty = -(e.clientY / h - 0.5) * 1.6;
    };
    window.addEventListener('mousemove', onMouseMove);

    const pos = geo.attributes.position.array;
    (function loop() {
        requestAnimationFrame(loop);

        for (let i = 0; i < count; i++) {
            pos[i * 3]     += velocities[i * 2];
            pos[i * 3 + 1] += velocities[i * 2 + 1];
            if (pos[i * 3]     >  15) pos[i * 3]     = -15;
            if (pos[i * 3]     < -15) pos[i * 3]     =  15;
            if (pos[i * 3 + 1] >  15) pos[i * 3 + 1] = -15;
            if (pos[i * 3 + 1] < -15) pos[i * 3 + 1] =  15;
        }
        geo.attributes.position.needsUpdate = true;

        cx += (tx - cx) * 0.035;
        cy += (ty - cy) * 0.035;
        camera.position.x = cx;
        camera.position.y = cy;

        cloud.rotation.z += 0.0003;
        renderer.render(scene, camera);
    })();

    return { resize };
}

// ── Three.js global particle canvas (full page, fixed) ───────
function initProjectsCanvas() {
    if (typeof THREE === 'undefined') return;

    const wrapper = document.createElement('div');
    wrapper.style.cssText = 'position:fixed;top:0;left:0;width:100vw;height:100vh;pointer-events:none;z-index:-1;';
    document.body.appendChild(wrapper);
    createParticleCanvas(wrapper, { useWindowSize: true, count: 900 });
}

function initMobileNavParticles() {
    const container = document.getElementById('mobile-nav-particles');
    if (!container) return;

    const scene = createParticleCanvas(container, { count: 900 });
    const hamburgerBtn = document.getElementById('hamburger-btn');

    if (hamburgerBtn && scene) {
        hamburgerBtn.addEventListener('click', () => {
            requestAnimationFrame(() => scene.resize());
        });
    }
}

// ── GSAP ScrollTrigger + hover tilt ──────────────────────────
function initGSAP() {
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
    gsap.registerPlugin(ScrollTrigger);

    // Section title bounce-in
    gsap.fromTo('.project',
        { y: -40, opacity: 0 },
        {
            scrollTrigger: { trigger: '#work', start: 'top 82%' },
            y: 0, opacity: 1,
            duration: 0.9,
            ease: 'power3.out',
        }
    );

    // Subtitle fade-up
    gsap.fromTo('.project-sub-title',
        { y: 22, opacity: 0 },
        {
            scrollTrigger: { trigger: '#work', start: 'top 82%' },
            y: 0, opacity: 1,
            duration: 0.75,
            delay: 0.22,
            ease: 'power2.out',
        }
    );

    // ── Inject dark curtain + pre-hide body per card, then trigger each individually
    document.querySelectorAll('.project-card').forEach(card => {
        // Add curtain
        const curtain = document.createElement('div');
        curtain.className = 'card-curtain';
        card.appendChild(curtain);

        // Pre-hide body
        const body = card.querySelector('.project-card-body');
        gsap.set(body, { opacity: 0, y: 18 });

        // Each card gets its own ScrollTrigger — fires only when THAT card enters view
        ScrollTrigger.create({
            trigger: card,
            start: 'top 90%',
            once: true,
            onEnter: () => {
                const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

                // Phase 1 — card rises from depth
                tl.fromTo(card,
                    { opacity: 0, scale: 0.68, z: -220, transformPerspective: 1000 },
                    { opacity: 1, scale: 1, z: 0, duration: 1.1 }
                );

                // Phase 2 — dark curtain wipes upward revealing the image
                tl.to(curtain,
                    { scaleY: 0, transformOrigin: 'bottom center',
                      duration: 0.7, ease: 'power2.inOut' },
                    '-=0.5'
                );

                // Phase 3 — text slides up into place
                tl.fromTo(body,
                    { opacity: 0, y: 18 },
                    { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' },
                    '-=0.35'
                );
            }
        });
    });

    // Hover: 3-D tilt + scale
    document.querySelectorAll('.project-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                scale: 1.03,
                duration: 0.3,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        });

        card.addEventListener('mousemove', e => {
            const r    = card.getBoundingClientRect();
            const rotY =  ((e.clientX - r.left) / r.width  - 0.5) * 15;
            const rotX = -((e.clientY - r.top)  / r.height - 0.5) * 15;
            gsap.to(card, {
                rotateX: rotX,
                rotateY: rotY,
                transformPerspective: 900,
                duration: 0.4,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        });

        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                rotateX: 0,
                rotateY: 0,
                scale: 1,
                duration: 0.6,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        });
    });
}

// ── Education & Experience card scroll animation ──────────────
function initEduCards() {
    if (typeof ScrollTrigger === 'undefined') return;

    document.querySelectorAll('.edu-and-exp').forEach((card, i) => {
        ScrollTrigger.create({
            trigger: card,
            start: 'top 88%',
            once: true,
            onEnter: () => {
                // Stagger each card slightly so they don't all fire at once
                setTimeout(() => {
                    card.classList.add('edu-scrolled');
                    // Revert after 1.8s so hover still works normally
                    setTimeout(() => card.classList.remove('edu-scrolled'), 1800);
                }, i * 160);
            }
        });
    });
}

// ── Boot ─────────────────────────────────────────────────────
window.addEventListener('DOMContentLoaded', () => {
    initProjectsCanvas();
    initMobileNavParticles();
    initGSAP();
    initEduCards();
});
