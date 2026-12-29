const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ------------------------------------------------------------------
 | Header
 ------------------------------------------------------------------ */
const header = document.querySelector('[data-header]');

const updateHeader = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 24);
};

updateHeader();
window.addEventListener('scroll', updateHeader, { passive: true });

/* ------------------------------------------------------------------
 | Mobile menu
 ------------------------------------------------------------------ */
const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');
const menuIconOpen = document.querySelector('[data-menu-icon-open]');
const menuIconClose = document.querySelector('[data-menu-icon-close]');
let menuOpen = false;

const syncScrollLock = () => {
    const locked = menuOpen || isLightboxOpen() || isVideoOpen();
    document.body.classList.toggle('overflow-hidden', locked);
};

const setMenu = (open) => {
    if (!menuToggle || !mobileMenu) return;

    menuOpen = open;
    mobileMenu.classList.toggle('hidden', !open);
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menuIconOpen?.classList.toggle('hidden', open);
    menuIconClose?.classList.toggle('hidden', !open);
    syncScrollLock();
};

menuToggle?.addEventListener('click', () => setMenu(!menuOpen));

document.querySelectorAll('[data-mobile-link]').forEach((link) => {
    link.addEventListener('click', () => setMenu(false));
});

window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024 && menuOpen) setMenu(false);
});

/* ------------------------------------------------------------------
  | Reveal on scroll
  ------------------------------------------------------------------ */
const revealElements = [...document.querySelectorAll('[data-reveal]')];

if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                entry.target.classList.add('is-revealed');
                revealObserver.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -50px 0px' },
    );

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add('is-revealed'));
}

/* ------------------------------------------------------------------
 | Lightbox
 ------------------------------------------------------------------ */
const lightbox = document.querySelector('[data-lightbox-modal]');
const lightboxImage = document.querySelector('[data-lightbox-image]');
const lightboxCategory = document.querySelector('[data-lightbox-category]');
const lightboxTitle = document.querySelector('[data-lightbox-title]');
const lightboxCaption = document.querySelector('[data-lightbox-caption]');
const lightboxCount = document.querySelector('[data-lightbox-count]');

let lightboxTriggers = [];
let lightboxIndex = 0;
let lightboxReturnFocus = null;
let lightboxIsOpen = false;

function isLightboxOpen() {
    return lightboxIsOpen;
}

const visibleLightboxTriggers = () =>
    [...document.querySelectorAll('[data-lightbox]')].filter((trigger) => trigger.offsetParent !== null);

const fillInterest = (modal, { title, category, type }) => {
    if (!modal) return;

    const values = { title, category, type };

    Object.entries(values).forEach(([name, value]) => {
        modal.querySelectorAll(`[data-interest-field="${name}"]`).forEach((field) => {
            field.value = value ?? '';
        });
    });

    const label = modal.querySelector('[data-interest-label]');
    if (label) {
        label.textContent = title
            ? `Enter your email and phone number if you are interested in “${title}”.`
            : 'Enter your email and phone number and our team will get in touch.';
    }
};

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const recordView = (trigger) => {
    const url = trigger?.dataset.viewUrl;
    if (!url) return;

    fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: '{}',
        keepalive: true,
    })
        .then((response) => (response.ok ? response.json() : null))
        .then((data) => {
            if (!data || typeof data.views !== 'number') return;

            trigger.querySelectorAll('[data-view-count]').forEach((node) => {
                node.textContent = Number(data.views).toLocaleString();
            });
        })
        .catch(() => {});
};

const renderLightbox = (index) => {
    if (!lightboxImage || !lightboxTriggers.length) return;

    lightboxIndex = (index + lightboxTriggers.length) % lightboxTriggers.length;
    const trigger = lightboxTriggers[lightboxIndex];
    const thumbnail = trigger.querySelector('img');

    lightboxImage.src = trigger.dataset.src;
    lightboxImage.alt = trigger.dataset.title || thumbnail?.alt || '';

    if (lightboxCategory) lightboxCategory.textContent = trigger.dataset.category ?? '';
    if (lightboxTitle) lightboxTitle.textContent = trigger.dataset.title ?? '';
    if (lightboxCaption) lightboxCaption.textContent = trigger.dataset.caption ?? '';
    if (lightboxCount) {
        lightboxCount.textContent = `${String(lightboxIndex + 1).padStart(2, '0')} / ${String(lightboxTriggers.length).padStart(2, '0')}`;
    }

    fillInterest(lightbox, {
        title: trigger.dataset.interestTitle || trigger.dataset.title || '',
        category: trigger.dataset.interestCategory || trigger.dataset.category || '',
        type: 'image',
    });

    recordView(trigger);
};

const openLightbox = (trigger) => {
    if (!lightbox) return;

    lightboxTriggers = visibleLightboxTriggers();
    const index = lightboxTriggers.indexOf(trigger);

    lightboxReturnFocus = document.activeElement;
    lightboxIsOpen = true;
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    lightbox.setAttribute('aria-hidden', 'false');
    renderLightbox(index >= 0 ? index : 0);
    syncScrollLock();

    lightbox.querySelector('[data-lightbox-close]')?.focus();
};

const closeLightbox = () => {
    if (!lightbox || !lightboxIsOpen) return;

    lightboxIsOpen = false;
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    lightbox.setAttribute('aria-hidden', 'true');
    syncScrollLock();
    lightboxReturnFocus?.focus();
};

document.querySelectorAll('[data-lightbox]').forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
        event.preventDefault();
        openLightbox(trigger);
    });
});

lightbox?.querySelector('[data-lightbox-close]')?.addEventListener('click', closeLightbox);
lightbox?.querySelector('[data-lightbox-prev]')?.addEventListener('click', () => renderLightbox(lightboxIndex - 1));
lightbox?.querySelector('[data-lightbox-next]')?.addEventListener('click', () => renderLightbox(lightboxIndex + 1));

/* ------------------------------------------------------------------
 | Video modal
 ------------------------------------------------------------------ */
const videoModal = document.querySelector('[data-video-modal]');
const videoPlayer = document.querySelector('[data-video-player]');
const videoSource = document.querySelector('[data-video-source]');
const videoTitle = document.querySelector('[data-video-title]');
const videoCaption = document.querySelector('[data-video-caption]');
const defaultVideoSrc = videoSource?.getAttribute('src') ?? '';
const defaultVideoTitle = videoTitle?.textContent ?? '';
const defaultVideoCaption = videoCaption?.textContent ?? '';
const defaultVideoPoster = videoPlayer?.getAttribute('poster') ?? '';
let videoReturnFocus = null;
let videoIsOpen = false;

function isVideoOpen() {
    return videoIsOpen;
}

const openVideo = (trigger) => {
    if (!videoModal || !videoPlayer) return;

    const src = trigger?.dataset.videoSrc || defaultVideoSrc;
    const title = trigger?.dataset.videoTitle || defaultVideoTitle;
    const caption = trigger?.dataset.videoCaption || defaultVideoCaption;
    const poster = trigger?.dataset.videoPoster || (src === defaultVideoSrc ? defaultVideoPoster : '');

    if (videoSource && src && videoSource.getAttribute('src') !== src) {
        videoSource.setAttribute('src', src);
        videoPlayer.load();
    }

    if (poster) {
        videoPlayer.setAttribute('poster', poster);
    } else {
        videoPlayer.removeAttribute('poster');
    }

    if (videoTitle) videoTitle.textContent = title;
    if (videoCaption) videoCaption.textContent = caption;

    fillInterest(videoModal, {
        title: trigger?.dataset.interestTitle || trigger?.dataset.videoTitle || title,
        category: trigger?.dataset.interestCategory || '',
        type: 'video',
    });

    recordView(trigger);

    videoReturnFocus = document.activeElement;
    videoIsOpen = true;
    videoModal.classList.remove('hidden');
    videoModal.classList.add('flex');
    videoModal.setAttribute('aria-hidden', 'false');
    syncScrollLock();

    videoPlayer.play().catch(() => {});

    videoModal.querySelector('[data-video-close]')?.focus();
};

const closeVideo = () => {
    if (!videoModal || !videoIsOpen) return;

    videoIsOpen = false;
    videoModal.classList.add('hidden');
    videoModal.classList.remove('flex');
    videoModal.setAttribute('aria-hidden', 'true');

    if (videoPlayer) {
        videoPlayer.pause();
        videoPlayer.currentTime = 0;
    }

    syncScrollLock();
    videoReturnFocus?.focus();
};

document.querySelectorAll('[data-video-open]').forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
        event.preventDefault();
        openVideo(trigger);
    });
});

videoModal?.querySelector('[data-video-close]')?.addEventListener('click', closeVideo);
videoModal?.querySelector('[data-video-cta]')?.addEventListener('click', closeVideo);
videoModal?.addEventListener('click', (event) => {
    if (event.target === videoModal) closeVideo();
});

/* ------------------------------------------------------------------
 | Keyboard controls
 ------------------------------------------------------------------ */
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        if (isVideoOpen()) {
            closeVideo();
        } else if (isLightboxOpen()) {
            closeLightbox();
        } else if (menuOpen) {
            setMenu(false);
        }
    }

    if (!isLightboxOpen()) return;

    if (event.key === 'ArrowRight') {
        event.preventDefault();
        renderLightbox(lightboxIndex + 1);
    }

    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        renderLightbox(lightboxIndex - 1);
    }
});

/* Keep focus inside an open modal */
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Tab') return;

    const modal = isVideoOpen() ? videoModal : isLightboxOpen() ? lightbox : null;
    if (!modal) return;

    const focusable = [
        ...modal.querySelectorAll(
            'a[href], button:not([disabled]), video[controls], input, select, textarea, [tabindex]:not([tabindex="-1"])',
        ),
    ].filter((element) => element.offsetParent !== null);

    if (!focusable.length) return;

    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
});

/* ------------------------------------------------------------------
 | Hero video
 ------------------------------------------------------------------ */
const heroVideo = document.querySelector('[data-hero-video]');

if (heroVideo) {
    if (prefersReducedMotion) {
        heroVideo.pause();
    } else {
        heroVideo.play().catch(() => {});
    }

    document.addEventListener('visibilitychange', () => {
        if (prefersReducedMotion) return;

        if (document.hidden) {
            heroVideo.pause();
        } else {
            heroVideo.play().catch(() => {});
        }
    });
}

/* ------------------------------------------------------------------
 | Contact form submit state
 ------------------------------------------------------------------ */
document.querySelectorAll('[data-contact-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('[data-submit-button]');
        const label = form.querySelector('[data-submit-label]');

        if (!button || button.disabled) return;

        button.disabled = true;
        button.classList.add('cursor-wait', 'opacity-70');
        if (label) label.textContent = 'Sending…';
    });
});

/* ------------------------------------------------------------------
  | Album gallery filters
  ------------------------------------------------------------------ */
const albumFilters = [...document.querySelectorAll('[data-album-filter]')];
const albumItems = [...document.querySelectorAll('[data-album-item]')];
const albumEmpty = document.querySelector('[data-album-empty]');

const applyAlbumFilter = (album) => {
    let visible = 0;

    albumItems.forEach((item) => {
        const matches = album === 'all' || item.dataset.albumItem === album;
        item.classList.toggle('hidden', !matches);
        if (matches) visible++;
    });

    albumFilters.forEach((filter) => {
        const active = filter.dataset.albumFilter === album;
        filter.classList.toggle('is-active', active);
        filter.setAttribute('aria-pressed', String(active));
    });

    albumEmpty?.classList.toggle('hidden', visible > 0);
};

albumFilters.forEach((filter) => {
    filter.addEventListener('click', () => applyAlbumFilter(filter.dataset.albumFilter));
});
