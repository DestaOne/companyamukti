import Alpine from 'alpinejs';
import './sortable-gallery';
import './mail-redirect';
import './file-upload';
import './flash-message';

window.Alpine = Alpine;
Alpine.start();

const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

toggle?.addEventListener('click', () => {
    const open = menu.classList.toggle('hidden') === false;
    toggle.setAttribute('aria-expanded', String(open));
});

document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const SPEED = 80; // px per detik
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Kartu digandakan beberapa set agar putaran tanpa ujung
    const originals = [...track.children];
    const addSet = () => originals.forEach((card) => {
        const clone = card.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.querySelectorAll('a, button').forEach((el) => { el.tabIndex = -1; });
        track.append(clone);
    });
    addSet();

    // Posisi scroll selalu dijaga di rentang [setWidth, 2 * setWidth)
    let setWidth = 0;
    const measure = () => {
        setWidth = track.children[originals.length].offsetLeft - track.children[0].offsetLeft;
        // Batas 10 set untuk jaga-jaga bila ukuran belum valid
        for (let i = 0; setWidth > 0 && i < 10 && track.scrollWidth < 2 * setWidth + track.clientWidth; i++) addSet();
    };
    const normalize = (x) => {
        if (setWidth <= 0) return x; // belum terukur
        return setWidth + (((x - setWidth) % setWidth) + setWidth) % setWidth;
    };
    const step = () => track.children[1].offsetLeft - track.children[0].offsetLeft;

    let pos = 0;
    let hovering = false;
    let dragging = false;
    let holdUntil = 0;
    let tween = null;
    let last = performance.now();

    const frame = (now) => {
        const dt = Math.min(now - last, 64) / 1000;
        last = now;

        if (!dragging) {
            if (tween) {
                const t = Math.min((now - tween.start) / tween.duration, 1);
                pos = tween.from + tween.delta * (1 - Math.pow(1 - t, 3));
                if (t === 1) tween = null;
            } else if (reduceMotion || hovering || now < holdUntil) {
                pos = track.scrollLeft; // ikuti scroll manual (sentuhan)
            } else {
                pos += SPEED * dt;
            }

            pos = normalize(pos);
            if (Math.abs(track.scrollLeft - pos) > 0.5) track.scrollLeft = pos;
        }
        requestAnimationFrame(frame);
    };

    // Tombol panah
    const slide = (direction) => {
        tween = { start: performance.now(), from: track.scrollLeft, delta: direction * step(), duration: 450 };
    };
    carousel.querySelector('[data-carousel-next]').addEventListener('click', () => slide(1));
    carousel.querySelector('[data-carousel-prev]').addEventListener('click', () => slide(-1));

    // Drag dengan mouse (sentuhan memakai scroll bawaan browser)
    let startX = 0;
    let startScroll = 0;
    let moved = false;

    track.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse' || e.button !== 0) {
            holdUntil = performance.now() + 2000;
            return;
        }
        dragging = true;
        moved = false;
        tween = null;
        startX = e.clientX;
        startScroll = track.scrollLeft;
    });

    window.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        const dx = e.clientX - startX;
        if (!moved && Math.abs(dx) > 5) {
            moved = true;
            track.classList.add('cursor-grabbing');
        }
        if (moved) {
            track.scrollLeft = normalize(startScroll - dx);
            startScroll = track.scrollLeft + dx;
        }
    });

    const endDrag = () => {
        if (!dragging) return;
        dragging = false;
        pos = track.scrollLeft;
        track.classList.remove('cursor-grabbing');
    };
    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    // Cegah klik link setelah drag
    track.addEventListener('click', (e) => {
        if (moved) {
            e.preventDefault();
            e.stopPropagation();
            moved = false;
        }
    }, true);
    track.addEventListener('dragstart', (e) => e.preventDefault());

    carousel.addEventListener('mouseenter', () => { hovering = true; });
    carousel.addEventListener('mouseleave', () => { hovering = false; });
    track.addEventListener('touchend', () => { holdUntil = performance.now() + 1500; });

    // Ukur ulang saat ukuran berubah (breakpoint, font selesai dimuat)
    let ready = false;
    new ResizeObserver(() => {
        const ratio = ready && setWidth ? (track.scrollLeft - setWidth) / setWidth : 0;
        measure();
        pos = setWidth * (1 + ratio);
        track.scrollLeft = pos;
        ready = true;
    }).observe(track);

    requestAnimationFrame(frame);
});

const navbar = document.querySelector('[data-navbar-transparent]');
if (navbar) {
    const update = () => { navbar.dataset.state = window.scrollY > 10 ? 'scrolled' : 'top'; };
    update();
    window.addEventListener('scroll', update, { passive: true });
}

// Deskripsi hero tidak boleh lebih panjang dari baris terpanjang judul
const fitHeroDescriptions = () => {
    document.querySelectorAll('[data-hero-title]').forEach((title) => {
        const description = title.closest('section').querySelector('[data-hero-description]');
        if (!description) return;

        const range = document.createRange();
        range.selectNodeContents(title);
        const right = Math.max(...[...range.getClientRects()].map((rect) => rect.right));

        description.style.maxWidth = '';
        description.style.maxWidth = `${Math.ceil(right - description.getBoundingClientRect().left)}px`;
    });
};

fitHeroDescriptions();
document.fonts?.ready.then(fitHeroDescriptions);
window.addEventListener('resize', fitHeroDescriptions);

// Pratinjau foto galeri: zoom 100-300%, geser dengan drag
const lightbox = document.querySelector('[data-lightbox]');
if (lightbox) {
    const triggers = [...document.querySelectorAll('[data-lightbox-trigger]')];
    const stage = lightbox.querySelector('[data-lightbox-stage]');
    const img = lightbox.querySelector('[data-lightbox-img]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const closeBtn = lightbox.querySelector('[data-lightbox-close]');

    const MIN = 1;
    const MAX = 3;
    const clamp = (v, lo, hi) => Math.min(hi, Math.max(lo, v));

    let index = 0;
    let scale = 1;
    let tx = 0;
    let ty = 0;
    let dragging = false;
    let moved = false;
    let lastTrigger = null;

    // Foto tidak boleh digeser keluar dari layar
    const apply = (animate = true) => {
        const maxX = Math.max(0, (img.offsetWidth * scale - stage.clientWidth) / 2);
        const maxY = Math.max(0, (img.offsetHeight * scale - stage.clientHeight) / 2);
        tx = clamp(tx, -maxX, maxX);
        ty = clamp(ty, -maxY, maxY);

        img.style.transition = animate ? 'transform 150ms ease-out' : 'none';
        img.style.transform = `translate(${tx}px, ${ty}px) scale(${scale})`;
        stage.style.cursor = scale > 1 ? (dragging ? 'grabbing' : 'grab') : 'zoom-in';
    };

    // cx, cy: titik fokus zoom relatif terhadap pusat layar
    const zoomTo = (next, cx = 0, cy = 0, animate = true) => {
        next = clamp(next, MIN, MAX);
        const k = next / scale;
        tx = cx - (cx - tx) * k;
        ty = cy - (cy - ty) * k;
        scale = next;
        if (scale === MIN) { tx = 0; ty = 0; }
        apply(animate);
    };

    const focusPoint = (e) => {
        const r = stage.getBoundingClientRect();
        return [e.clientX - r.left - r.width / 2, e.clientY - r.top - r.height / 2];
    };

    const show = (i) => {
        index = (i + triggers.length) % triggers.length;
        const trigger = triggers[index];
        const full = trigger.dataset.full;

        scale = 1; tx = 0; ty = 0;
        img.alt = trigger.dataset.title;
        img.src = trigger.querySelector('img').currentSrc; // thumbnail dulu, versi besar menyusul
        caption.textContent = trigger.dataset.title;
        apply(false);

        const current = index;
        const big = new Image();
        big.onload = () => { if (index === current) img.src = full; };
        big.src = full;
    };

    const open = (i, trigger) => {
        lastTrigger = trigger;
        lightbox.classList.remove('hidden');
        document.documentElement.classList.add('overflow-hidden');
        show(i);
        closeBtn.focus();
    };

    const close = () => {
        lightbox.classList.add('hidden');
        document.documentElement.classList.remove('overflow-hidden');
        lastTrigger?.focus();
    };

    triggers.forEach((trigger, i) => trigger.addEventListener('click', () => open(i, trigger)));
    closeBtn.addEventListener('click', close);
    lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
    lightbox.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));

    // Roda mouse: zoom ke arah kursor
    stage.addEventListener('wheel', (e) => {
        e.preventDefault();
        zoomTo(scale * Math.exp(-e.deltaY * 0.0015), ...focusPoint(e), false);
    }, { passive: false });

    stage.addEventListener('dblclick', (e) => {
        if (e.target !== img) return;
        scale > MIN ? zoomTo(MIN) : zoomTo(2, ...focusPoint(e));
    });

    // Drag untuk menggeser (mouse) dan cubit untuk zoom (sentuhan)
    const pointers = new Map();
    let start = null;
    let pinchDistance = 0;

    const distance = () => {
        const [a, b] = [...pointers.values()];
        return Math.hypot(a.x - b.x, a.y - b.y);
    };

    stage.addEventListener('pointerdown', (e) => {
        pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });
        moved = false;
        if (pointers.size === 1) {
            dragging = true;
            start = { x: e.clientX, y: e.clientY, tx, ty };
        } else if (pointers.size === 2) {
            pinchDistance = distance();
        }
        apply(false);
    });

    window.addEventListener('pointermove', (e) => {
        if (!pointers.has(e.pointerId)) return;
        pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });

        if (pointers.size === 2) {
            const next = distance();
            const [a, b] = [...pointers.values()];
            const r = stage.getBoundingClientRect();
            zoomTo(scale * (next / pinchDistance), (a.x + b.x) / 2 - r.left - r.width / 2, (a.y + b.y) / 2 - r.top - r.height / 2, false);
            pinchDistance = next;
            moved = true;
        } else if (dragging && start) {
            const dx = e.clientX - start.x;
            const dy = e.clientY - start.y;
            if (!moved && Math.hypot(dx, dy) > 4) moved = true;
            if (moved && scale > MIN) {
                tx = start.tx + dx;
                ty = start.ty + dy;
                apply(false);
            }
        }
    });

    const release = (e) => {
        pointers.delete(e.pointerId);
        if (pointers.size === 1) {
            const [p] = [...pointers.values()];
            start = { x: p.x, y: p.y, tx, ty };
        }
        if (pointers.size === 0) {
            dragging = false;
            start = null;
            apply(false);
        }
    };
    window.addEventListener('pointerup', release);
    window.addEventListener('pointercancel', release);

    // Klik di area gelap (bukan foto) menutup pratinjau
    stage.addEventListener('click', (e) => {
        if (moved) { moved = false; return; }
        if (e.target === stage) close();
    });
    img.addEventListener('dragstart', (e) => e.preventDefault());

    document.addEventListener('keydown', (e) => {
        if (lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') close();
        else if (e.key === 'ArrowLeft') show(index - 1);
        else if (e.key === 'ArrowRight') show(index + 1);
        else if (e.key === '+' || e.key === '=') zoomTo(scale + 0.5);
        else if (e.key === '-') zoomTo(scale - 0.5);
    });

    window.addEventListener('resize', () => apply(false));
}

// Halaman layanan: semua layanan tampil secara default; pilih klasifikasi untuk menyaring, tekan lagi untuk kembali ke semua
const serviceTabs = [...document.querySelectorAll('[data-service-tab]')];
if (serviceTabs.length) {
    const panels = [...document.querySelectorAll('[data-service-panel]')];

    const select = (slug) => {
        serviceTabs.forEach((tab) => tab.setAttribute('aria-selected', String(tab.dataset.serviceTab === slug)));
        panels.forEach((panel) => { panel.hidden = slug !== null && panel.dataset.servicePanel !== slug; });
    };

    serviceTabs.forEach((tab) => tab.addEventListener('click', () => {
        const slug = tab.getAttribute('aria-selected') === 'true' ? null : tab.dataset.serviceTab;
        select(slug);
        // Di mobile kotak kategori memenuhi layar, jadi arahkan ke daftar layanannya
        if (slug && window.matchMedia('(max-width: 767px)').matches) {
            document.getElementById(`panel-${slug}`).scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        history.replaceState(null, '', slug ? `#${slug}` : location.pathname);
    }));

    const fromHash = location.hash.slice(1);
    if (serviceTabs.some((tab) => tab.dataset.serviceTab === fromHash)) select(fromHash);

    const tablist = document.querySelector('[data-service-tablist]');
    const start = document.querySelector('[data-services-start]');
    const toTop = document.querySelector('[data-services-top]');
    if (tablist && start && toTop) {
        new IntersectionObserver(([entry]) => {
            const away = !entry.isIntersecting && entry.boundingClientRect.bottom < 0;
            toTop.dataset.visible = String(away);
            toTop.tabIndex = away ? 0 : -1;
        }).observe(tablist);

        toTop.addEventListener('click', () => {
            start.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }
}

// Halaman login: tampilkan/sembunyikan kata sandi
document.querySelector('[data-password-toggle]')?.addEventListener('click', (e) => {
    const input = document.getElementById('password');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    e.currentTarget.setAttribute('aria-pressed', show);
    e.currentTarget.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    e.currentTarget.querySelector('[data-eye-off]').classList.toggle('hidden', !show);
});
