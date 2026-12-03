/**
 * Parallex · tracking cliente.
 * Captura clicks, posición (heatmap), tiempo en página y scroll depth.
 * Se envía todo a rutas `web` para que compartan sesión con la app.
 */
(function () {
    const meta = document.querySelector('meta[name="csrf-token"]');
    const csrf = meta ? meta.getAttribute('content') : null;
    if (!csrf) { return; }

    const ENDPOINT_EVENT = '/track/event';
    const ENDPOINT_HEARTBEAT = '/track/heartbeat';

    const headers = {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
    };

    const sendBeacon = (url, payload) => {
        try {
            const body = JSON.stringify(payload);
            if (navigator.sendBeacon) {
                const blob = new Blob([body], { type: 'application/json' });
                if (navigator.sendBeacon(url, blob)) { return; }
            }
            fetch(url, { method: 'POST', headers, body, keepalive: true }).catch(() => {});
        } catch (_) { /* no-op */ }
    };

    const send = (event, metadata) => {
        sendBeacon(ENDPOINT_EVENT, {
            event,
            url: location.href,
            metadata: metadata || {},
        });
    };

    // === Click + heatmap global ===========================================
    const describeTarget = (el) => {
        if (!el || el === document) { return null; }
        const tag = (el.tagName || '').toLowerCase();
        const id = el.id ? '#' + el.id : '';
        const cls = el.className && typeof el.className === 'string'
            ? '.' + el.className.trim().split(/\s+/).slice(0, 2).join('.')
            : '';
        const text = (el.innerText || el.textContent || '').trim().slice(0, 40);
        return { tag, id, cls, text };
    };

    document.addEventListener('click', (e) => {
        const vw = Math.max(1, window.innerWidth);
        const vh = Math.max(1, window.innerHeight);

        const target = describeTarget(e.target);
        const link = e.target instanceof HTMLElement ? e.target.closest('a[href]') : null;

        send('heatmap_click', {
            x: e.pageX,
            y: e.pageY,
            vx: e.clientX,
            vy: e.clientY,
            viewport_width: vw,
            viewport_height: vh,
            page_width: document.documentElement.scrollWidth,
            page_height: document.documentElement.scrollHeight,
            rel_x: +(e.clientX / vw).toFixed(4),
            rel_y: +(e.clientY / vh).toFixed(4),
            target,
        });

        send('click', {
            target,
            href: link ? link.getAttribute('href') : null,
        });

        if (link && link.hostname && link.hostname !== location.hostname) {
            send('outbound_click', { href: link.href });
        }
    }, { passive: true });

    // === Scroll depth =====================================================
    let maxScroll = 0;
    let scrollDepthReported = new Set();
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY + window.innerHeight;
        const height = document.documentElement.scrollHeight;
        const pct = Math.min(1, scrolled / Math.max(1, height));
        maxScroll = Math.max(maxScroll, pct);

        [0.25, 0.5, 0.75, 1].forEach((bucket) => {
            if (maxScroll >= bucket && !scrollDepthReported.has(bucket)) {
                scrollDepthReported.add(bucket);
                send('scroll_depth', { depth: bucket });
            }
        });
    }, { passive: true });

    // === Form focus =======================================================
    document.addEventListener('focusin', (e) => {
        const el = e.target;
        if (el && (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT')) {
            send('form_focus', { name: el.name || null, type: el.type || el.tagName });
        }
    }, { passive: true });

    // === Heartbeat de sesión + time on page ==============================
    const startedAt = Date.now();
    const heartbeat = () => {
        sendBeacon(ENDPOINT_HEARTBEAT, { url: location.href });
    };

    heartbeat();
    const heartbeatInterval = setInterval(heartbeat, 15000);

    window.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') {
            const duration = Math.round((Date.now() - startedAt) / 1000);
            send('time_on_page', { duration, max_scroll: +maxScroll.toFixed(2) });
        } else {
            heartbeat();
        }
    });

    window.addEventListener('pagehide', () => {
        clearInterval(heartbeatInterval);
        const duration = Math.round((Date.now() - startedAt) / 1000);
        send('time_on_page', { duration, max_scroll: +maxScroll.toFixed(2) });
    });
})();
