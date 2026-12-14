(function () {
    'use strict';

    const bootstrapEl = document.getElementById('hc-notif-bootstrap');
    if (!bootstrapEl) {
        return;
    }

    let config = {};
    try {
        config = JSON.parse(bootstrapEl.textContent || '{}');
    } catch (e) {
        return;
    }

    const pollUrl = config.poll_url || '';
    const readAllUrl = config.read_all_url || '';
    const markReadTemplate = config.mark_read_url_template || '';
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    const POLL_INTERVAL_MS = 4000;
    const SVG_NS = 'http://www.w3.org/2000/svg';
    const seenStorageKey = 'webpkl_hc_toast_seen_' + String(config.user_id || '0');

    let pollTimerId = null;
    let isPollInFlight = false;
    let lastSignature = '';
    let toastAutoHideTimer = null;

    const bellBtn = document.getElementById('navbar-notif-btn');
    const bellBadge = document.getElementById('navbar-notif-badge');
    const bellPill = document.getElementById('navbar-notif-pill');
    const bellList = document.getElementById('navbar-notif-list');
    const markAllBtn = document.getElementById('navbar-notif-markall-btn');
    const toastRegion = document.getElementById('hc-notif-toast-region');

    function createSvgIcon(paths, size) {
        const px = String(size || 16);
        const svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('xmlns', SVG_NS);
        svg.setAttribute('width', px);
        svg.setAttribute('height', px);
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '2');
        svg.setAttribute('stroke-linecap', 'round');
        svg.setAttribute('stroke-linejoin', 'round');
        svg.setAttribute('aria-hidden', 'true');

        paths.forEach(function (spec) {
            if (typeof spec === 'string') {
                const path = document.createElementNS(SVG_NS, 'path');
                path.setAttribute('d', spec);
                svg.appendChild(path);
            } else {
                const el = document.createElementNS(SVG_NS, spec.tag);
                Object.keys(spec.attrs || {}).forEach(function (k) {
                    el.setAttribute(k, String(spec.attrs[k]));
                });
                svg.appendChild(el);
            }
        });
        return svg;
    }

    function readSeenAlertIds() {
        try {
            const raw = window.localStorage.getItem(seenStorageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function markAlertIdSeen(id) {
        if (!id) {
            return;
        }
        try {
            const existing = readSeenAlertIds().filter(function (item) {
                return item !== id;
            });
            existing.push(id);
            const trimmed = existing.slice(-30);
            window.localStorage.setItem(seenStorageKey, JSON.stringify(trimmed));
        } catch (e) {
            // Abaikan jika localStorage tidak tersedia
        }
    }

    function formatBadge(count) {
        if (!count || count <= 0) {
            return '';
        }
        return count > 9 ? '9+' : String(count);
    }

    function updateBadgeElements(hcData) {
        const role = hcData.role || config.role || '';
        const count = Number(hcData.unread_messages_count || 0);
        const badgeText = hcData.badge_text || formatBadge(count);

        if (role === 'siswa') {
            document.querySelectorAll('[data-hc-unread-badge="student"]').forEach(function (el) {
                if (count > 0) {
                    el.textContent = badgeText;
                    el.classList.remove('hc-fab-badge-hidden', 'is-empty');
                } else {
                    el.textContent = '';
                    el.classList.add(el.id === 'hc-fab-unread-badge' ? 'hc-fab-badge-hidden' : 'is-empty');
                }
            });
            document.querySelectorAll('[data-hc-unread-sr="student"]').forEach(function (el) {
                el.textContent = count > 0 ? (' (' + badgeText + ' pesan baru belum dibaca)') : '';
            });
            return;
        }

        const targets = role === 'hubin'
            ? ['hubin', 'cs', 'cs-label']
            : ['cs', 'cs-label'];

        targets.forEach(function (key) {
            document.querySelectorAll('[data-hc-unread-badge="' + key + '"]').forEach(function (el) {
                if (count > 0) {
                    el.textContent = key === 'cs-label' ? (badgeText + ' pesan baru') : badgeText;
                    el.classList.remove('is-empty', 'd-none');
                } else {
                    el.textContent = '';
                    el.classList.add(key === 'cs-label' ? 'd-none' : 'is-empty');
                }
            });
        });
    }

    function updateNavbarBell(payload) {
        const unreadCount = Number(payload.unread_bell_count || 0);
        const unreadBadge = payload.unread_bell_badge || (unreadCount > 99 ? '99+' : String(unreadCount));
        const items = Array.isArray(payload.notifications) ? payload.notifications : [];

        if (bellBtn) {
            bellBtn.setAttribute(
                'aria-label',
                unreadCount > 0 ? ('Notifikasi (' + unreadBadge + ' belum dibaca)') : 'Notifikasi'
            );
        }

        if (bellBadge) {
            if (unreadCount > 0) {
                bellBadge.textContent = unreadBadge;
                bellBadge.classList.remove('d-none');
            } else {
                bellBadge.textContent = '';
                bellBadge.classList.add('d-none');
            }
        }

        if (bellPill) {
            if (unreadCount > 0) {
                bellPill.textContent = unreadBadge + ' belum dibaca';
                bellPill.className = 'navbar-notif-count-pill';
            } else if (items.length > 0) {
                bellPill.textContent = 'Semua dibaca';
                bellPill.className = 'navbar-notif-count-pill is-read';
            } else {
                bellPill.textContent = '';
                bellPill.className = 'navbar-notif-count-pill d-none';
            }
        }

        if (markAllBtn) {
            markAllBtn.classList.toggle('is-hidden', unreadCount <= 0);
        }

        if (!bellList) {
            return;
        }

        bellList.textContent = '';

        if (!items.length) {
            const empty = document.createElement('div');
            empty.className = 'navbar-notif-empty';

            const iconBox = document.createElement('div');
            iconBox.className = 'navbar-notif-empty-icon';
            iconBox.setAttribute('aria-hidden', 'true');
            iconBox.appendChild(createSvgIcon([
                'M8.7 3A6 6 0 0 1 18 8a21.3 21.3 0 0 0 .6 5',
                'M17 17H3s3-2 3-9a4.67 4.67 0 0 1 .3-1.7',
                'M10.3 21a1.94 1.94 0 0 0 3.4 0',
                'm2 2 20 20',
            ], 20));
            empty.appendChild(iconBox);

            const title = document.createElement('p');
            title.className = 'navbar-notif-empty-title';
            title.textContent = 'Belum ada notifikasi';
            empty.appendChild(title);

            const desc = document.createElement('p');
            desc.className = 'navbar-notif-empty-desc';
            desc.textContent = 'Pemberitahuan terbaru terkait aktivitas PKL Anda akan tampil di sini.';
            empty.appendChild(desc);

            bellList.appendChild(empty);
            return;
        }

        items.forEach(function (item) {
            const href = item.open_url || item.url || '';
            const container = document.createElement(href ? 'a' : 'div');
            container.className = 'navbar-notif-item' + (item.is_unread ? ' is-unread' : '');
            if (href) {
                container.href = href;
            }
            if (item.id) {
                container.setAttribute('data-notif-id', String(item.id));
            }

            if (href && typeof window.__hcCsOpenTicketFromNotification === 'function' && item.is_help_center && item.ticket_id) {
                container.addEventListener('click', function (event) {
                    event.preventDefault();
                    markSingleNotificationRead(item.id);
                    if (bellBtn && window.bootstrap && window.bootstrap.Dropdown) {
                        const dropdownInst = window.bootstrap.Dropdown.getInstance(bellBtn);
                        if (dropdownInst) {
                            dropdownInst.hide();
                        }
                    }
                    const openAllScope = item.target_role === 'hubin_monitor' || Boolean(item.read_only);
                    window.__hcCsOpenTicketFromNotification(item.ticket_id, openAllScope);
                });
            }

            const iconWrap = document.createElement('div');
            iconWrap.className = 'navbar-notif-icon';
            iconWrap.setAttribute('aria-hidden', 'true');
            iconWrap.appendChild(createSvgIcon(
                item.is_unread
                    ? ['M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9', 'M10.3 21a1.94 1.94 0 0 0 3.4 0']
                    : ['M22 11.08V12a10 10 0 1 1-5.93-9.14', 'm9 11 3 3L22 4'],
                16
            ));
            container.appendChild(iconWrap);

            const content = document.createElement('div');
            content.className = 'navbar-notif-content';

            if (item.title) {
                const titleP = document.createElement('p');
                titleP.className = 'navbar-notif-item-title';
                titleP.textContent = item.title;
                content.appendChild(titleP);
            }

            const msgP = document.createElement('p');
            msgP.className = 'navbar-notif-item-msg';
            msgP.textContent = item.pesan || 'Notifikasi baru';
            content.appendChild(msgP);

            const meta = document.createElement('div');
            meta.className = 'navbar-notif-meta';

            if (item.created_at_human) {
                const timeSpan = document.createElement('span');
                if (item.created_at_title) {
                    timeSpan.title = item.created_at_title;
                }
                timeSpan.textContent = item.created_at_human;
                meta.appendChild(timeSpan);
            }

            if (item.is_unread) {
                const statusSpan = document.createElement('span');
                statusSpan.className = 'navbar-notif-status';
                const dot = document.createElement('span');
                dot.className = 'navbar-notif-dot';
                dot.setAttribute('aria-hidden', 'true');
                statusSpan.appendChild(dot);
                statusSpan.appendChild(document.createTextNode('Belum dibaca'));
                meta.appendChild(statusSpan);
            } else {
                const readSpan = document.createElement('span');
                readSpan.textContent = 'Sudah dibaca';
                meta.appendChild(readSpan);
            }

            content.appendChild(meta);
            container.appendChild(content);
            bellList.appendChild(container);
        });
    }

    function maybeShowToast(alertItem) {
        if (!config.show_toast || !toastRegion || !alertItem || !alertItem.id) {
            return;
        }
        if (document.body.classList.contains('modal-open') || document.body.classList.contains('swal2-shown')) {
            return;
        }
        if (typeof window.__hcCsSelectedTicketId === 'number' && window.__hcCsSelectedTicketId === Number(alertItem.ticket_id)) {
            markAlertIdSeen(alertItem.id);
            return;
        }

        const seenIds = readSeenAlertIds();
        if (seenIds.includes(alertItem.id)) {
            return;
        }

        markAlertIdSeen(alertItem.id);
        clearTimeout(toastAutoHideTimer);
        toastRegion.textContent = '';

        const card = document.createElement('div');
        card.className = 'hc-notif-toast';
        card.setAttribute('role', 'status');

        const iconWrap = document.createElement('div');
        iconWrap.className = 'hc-notif-toast-icon';
        iconWrap.setAttribute('aria-hidden', 'true');
        iconWrap.appendChild(createSvgIcon([
            'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z',
        ], 16));
        card.appendChild(iconWrap);

        const bodyBtn = document.createElement('button');
        bodyBtn.type = 'button';
        bodyBtn.className = 'hc-notif-toast-body';

        const titleEl = document.createElement('div');
        titleEl.className = 'hc-notif-toast-title';
        titleEl.textContent = alertItem.title || 'Pesan Baru Help Center';
        bodyBtn.appendChild(titleEl);

        const msgEl = document.createElement('div');
        msgEl.className = 'hc-notif-toast-msg';
        msgEl.textContent = alertItem.pesan || alertItem.snippet || 'Ada pembaruan percakapan bantuan.';
        bodyBtn.appendChild(msgEl);

        const ctaEl = document.createElement('span');
        ctaEl.className = 'hc-notif-toast-cta';
        ctaEl.textContent = alertItem.read_only ? 'Lihat monitoring tiket' : 'Buka percakapan';
        bodyBtn.appendChild(ctaEl);

        bodyBtn.addEventListener('click', function () {
            card.remove();
            if (typeof window.__hcCsOpenTicketFromNotification === 'function' && alertItem.ticket_id) {
                markSingleNotificationRead(alertItem.id);
                const useAll = alertItem.target_role === 'hubin_monitor' || Boolean(alertItem.read_only);
                window.__hcCsOpenTicketFromNotification(alertItem.ticket_id, useAll);
                return;
            }
            if (alertItem.open_url) {
                window.location.href = alertItem.open_url;
            }
        });
        card.appendChild(bodyBtn);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'hc-notif-toast-close';
        closeBtn.setAttribute('aria-label', 'Tutup pemberitahuan');
        closeBtn.appendChild(createSvgIcon(['M18 6 6 18', 'm6 6 12 12'], 14));
        closeBtn.addEventListener('click', function () {
            card.remove();
        });
        card.appendChild(closeBtn);

        toastRegion.appendChild(card);

        toastAutoHideTimer = setTimeout(function () {
            if (card.parentNode) {
                card.remove();
            }
        }, 10000);
    }

    async function markSingleNotificationRead(notifId) {
        if (!notifId || !markReadTemplate) {
            return;
        }
        const url = markReadTemplate.replace('__NOTIF_ID__', encodeURIComponent(String(notifId)));
        try {
            const response = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({}),
            });
            const payload = await response.json();
            if (response.ok && payload && payload.ok && payload.data) {
                applyPayload(payload.data, { skipToast: true });
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }

    async function markAllNotificationsRead() {
        if (!readAllUrl) {
            return;
        }
        try {
            const response = await fetch(readAllUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({}),
            });
            const payload = await response.json();
            if (response.ok && payload && payload.ok && payload.data) {
                applyPayload(payload.data, { skipToast: true });
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }

    function applyPayload(data, options) {
        if (!data || typeof data !== 'object') {
            return;
        }

        const opts = Object.assign({ skipToast: false }, options || {});
        const hcData = data.help_center || {};

        updateBadgeElements(hcData);
        updateNavbarBell(data);

        const nextSig = [
            data.unread_bell_count || 0,
            hcData.unread_messages_count || 0,
            hcData.latest_alert ? hcData.latest_alert.id : '',
        ].join(':');

        const changed = lastSignature !== '' && lastSignature !== nextSig;
        lastSignature = nextSig;

        if (!opts.skipToast && hcData.latest_alert) {
            maybeShowToast(hcData.latest_alert);
        }

        if (changed) {
            window.dispatchEvent(new CustomEvent('webpkl:help-notif-updated', { detail: data }));
        }
    }

    async function syncHelpNotifications(skipToast) {
        if (!pollUrl || isPollInFlight) {
            return;
        }

        isPollInFlight = true;
        try {
            const response = await fetch(pollUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!response.ok) {
                return;
            }
            const payload = await response.json();
            if (payload && payload.ok && payload.data) {
                applyPayload(payload.data, { skipToast: Boolean(skipToast) });
            }
        } catch (e) {
            // Abaikan kegagalan jaringan sementara pada polling latar
        } finally {
            isPollInFlight = false;
        }
    }

    function syncPolling() {
        if (document.hidden) {
            if (pollTimerId !== null) {
                clearInterval(pollTimerId);
                pollTimerId = null;
            }
            return;
        }

        if (pollTimerId !== null) {
            return;
        }

        pollTimerId = setInterval(function () {
            if (!document.hidden) {
                syncHelpNotifications(false);
            }
        }, POLL_INTERVAL_MS);
    }

    if (markAllBtn) {
        markAllBtn.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            markAllNotificationsRead();
        });
    }

    if (bellBtn) {
        bellBtn.addEventListener('click', function () {
            syncHelpNotifications(true);
        });
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            syncHelpNotifications(false);
        }
        syncPolling();
    });

    window.addEventListener('focus', function () {
        if (!document.hidden) {
            syncHelpNotifications(true);
        }
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            syncHelpNotifications(true);
            syncPolling();
        }
    });

    window.webpklSyncHelpNotifications = function () {
        return syncHelpNotifications(true);
    };

    if (config.initial_payload) {
        applyPayload(config.initial_payload, { skipToast: false });
    }

    syncPolling();
})();
