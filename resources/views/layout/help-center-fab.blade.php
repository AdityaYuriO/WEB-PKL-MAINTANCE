@php
    $hcFabIsPublic = !empty($hcFabIsPublic);
    $hcFabShowBadge = $hcFabShowBadge ?? ! $hcFabIsPublic;
    $hcFabHref = $hcFabHref ?? route('help-center.index');
    $hcFabAriaLabel = $hcFabAriaLabel ?? ($hcFabIsPublic ? 'Buka Pusat Bantuan WebPKL' : 'Buka Help Center Siswa');

    $hcFabUnreadCount = 0;
    if ($hcFabShowBadge && ! $hcFabIsPublic) {
        $hcFabUnreadCount = (int) ($navbarHelpUnreadSummary['unread_messages_count'] ?? 0);
        if ($hcFabUnreadCount === 0 && !isset($navbarHelpUnreadSummary) && auth()->check() && auth()->user()->role === 'siswa') {
            try {
                $hcFabUnreadCount = app(\App\Services\HelpCenter\HelpWebNotificationService::class)
                    ->getUnreadIncomingCountForStudent(auth()->user());
            } catch (\Throwable $e) {
                $hcFabUnreadCount = 0;
            }
        }
    }
    $hcFabBadgeText = $hcFabUnreadCount > 9 ? '9+' : ($hcFabUnreadCount > 0 ? (string) $hcFabUnreadCount : '');
@endphp
<div id="hc-fab-root" class="hc-fab-root{{ $hcFabIsPublic ? ' hc-fab-public' : '' }}" data-hc-fab-root>
    <a href="{{ $hcFabHref }}"
       id="hc-fab-link"
       class="hc-fab-link"
       aria-label="{{ $hcFabAriaLabel }}"
       title="Pusat Bantuan">
        <span id="hc-fab-unread-badge"
              class="hc-fab-unread-badge{{ $hcFabUnreadCount > 0 ? '' : ' hc-fab-badge-hidden' }}"
              data-hc-unread-badge="{{ $hcFabIsPublic ? 'public' : 'student' }}"
              aria-hidden="true">{{ $hcFabBadgeText }}</span>
        <span class="visually-hidden" data-hc-unread-sr="{{ $hcFabIsPublic ? 'public' : 'student' }}">{{ $hcFabUnreadCount > 0 ? " ({$hcFabBadgeText} pesan baru belum dibaca)" : '' }}</span>
        <span class="hc-fab-icon" aria-hidden="true">
            {{-- Ilustrasi 3D Customer Support / Help Center berlapis --}}
            <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" fill="none">
                {{-- Bayangan dasar 3D --}}
                <ellipse cx="24" cy="43" rx="14" ry="2.6" fill="#dbeafe"/>

                {{-- Lingkaran badge kedalaman --}}
                <circle cx="24" cy="24.5" r="18" fill="#dbeafe"/>
                <circle cx="24" cy="22.5" r="17.5" fill="#eff6ff" stroke="#bfdbfe" stroke-width="1.2"/>

                {{-- Bando headset (lapisan kedalaman & depan 3D) --}}
                <path d="M11 24v-2a13 13 0 1 1 26 0v2" stroke="#1e40af" stroke-width="5" stroke-linecap="round"/>
                <path d="M11 22.2v-1.2a13 13 0 1 1 26 0v1.2" stroke="#2563eb" stroke-width="4.4" stroke-linecap="round"/>
                <path d="M13.5 17.5a11.5 11.5 0 0 1 21 0" stroke="#93c5fd" stroke-width="1.8" stroke-linecap="round"/>

                {{-- Siluet tengah agen support 3D ringan --}}
                <circle cx="24" cy="20.5" r="5.4" fill="#1d4ed8"/>
                <circle cx="24" cy="19.5" r="5" fill="#3b82f6"/>
                <circle cx="22.3" cy="18" r="1.4" fill="#bfdbfe"/>
                <path d="M15.8 32.5c0-3.9 3.6-6.8 8.2-6.8s8.2 2.9 8.2 6.8v1.2H15.8v-1.2Z" fill="#1e40af"/>
                <path d="M15.8 31.3c0-3.7 3.6-6.4 8.2-6.4s8.2 2.7 8.2 6.4v1.1H15.8v-1.1Z" fill="#2563eb"/>

                {{-- Bantalan telinga kiri 3D --}}
                <rect x="6.5" y="21.5" width="7.2" height="12.5" rx="3.6" fill="#1e3a8a"/>
                <rect x="6.5" y="19.8" width="7.2" height="12.5" rx="3.6" fill="#2563eb"/>
                <rect x="8.1" y="21.6" width="2.2" height="7" rx="1.1" fill="#93c5fd"/>

                {{-- Bantalan telinga kanan 3D --}}
                <rect x="34.3" y="21.5" width="7.2" height="12.5" rx="3.6" fill="#1e3a8a"/>
                <rect x="34.3" y="19.8" width="7.2" height="12.5" rx="3.6" fill="#2563eb"/>
                <rect x="35.9" y="21.6" width="2.2" height="7" rx="1.1" fill="#93c5fd"/>

                {{-- Boom mikrofon & indikator aktif --}}
                <path d="M36 32.5v2.3a4.7 4.7 0 0 1-4.7 4.7H27" stroke="#0f172a" stroke-width="2.6" stroke-linecap="round"/>
                <rect x="22.5" y="37.2" width="5.8" height="3.8" rx="1.9" fill="#15803d"/>
                <rect x="22.5" y="36.2" width="5.8" height="3.8" rx="1.9" fill="#22c55e"/>
            </svg>
        </span>
        <span class="hc-fab-tooltip" aria-hidden="true">Pusat Bantuan</span>
    </a>
</div>

<script>
(function () {
    'use strict';

    var fabRoot = document.getElementById('hc-fab-root');
    if (!fabRoot) {
        return;
    }

    function syncRateHubSafeOffset() {
        var candidates = document.querySelectorAll(
            '[id*="ratehub" i], [class*="ratehub" i], [data-ratehub], iframe[src*="ratehub" i]'
        );
        var hasBottomRightConflict = false;
        var fabRect = fabRoot.getBoundingClientRect();

        for (var i = 0; i < candidates.length; i++) {
            var el = candidates[i];
            if (el.tagName === 'SCRIPT') {
                continue;
            }

            var style = window.getComputedStyle(el);
            if (style.position !== 'fixed' || style.display === 'none' || style.visibility === 'hidden') {
                continue;
            }

            var rect = el.getBoundingClientRect();
            if (rect.width <= 0 || rect.height <= 0) {
                continue;
            }

            var nearRightEdge = rect.right >= window.innerWidth - 110;
            var nearBottomCorner = rect.bottom >= window.innerHeight - 160;
            var horizontalOverlap = !(rect.right < fabRect.left - 8 || rect.left > fabRect.right + 8);
            var verticalOverlap = !(rect.bottom < fabRect.top - 8 || rect.top > fabRect.bottom + 8);

            if ((nearRightEdge && nearBottomCorner) || (horizontalOverlap && verticalOverlap)) {
                hasBottomRightConflict = true;
                break;
            }
        }

        fabRoot.classList.toggle('hc-fab-offset-ratehub', hasBottomRightConflict);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncRateHubSafeOffset);
    } else {
        syncRateHubSafeOffset();
    }

    window.addEventListener('load', function () {
        syncRateHubSafeOffset();
        setTimeout(syncRateHubSafeOffset, 800);
        setTimeout(syncRateHubSafeOffset, 2500);
    });
    window.addEventListener('resize', syncRateHubSafeOffset, { passive: true });
    @if ($hcFabIsPublic)

    var publicTicketsUrl = @json(route('public.help-center.tickets.index'));
    var badgeEl = document.getElementById('hc-fab-unread-badge');
    var srEl = fabRoot.querySelector('[data-hc-unread-sr="public"]');
    var publicPollTimer = null;

    function readStoredPublicRefs() {
        try {
            var raw = window.localStorage.getItem('webpkl_hc_anon_v1');
            if (!raw) {
                return null;
            }
            var parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== 'object') {
                return null;
            }
            var sid = typeof parsed.anonymous_session_id === 'string' ? parsed.anonymous_session_id : '';
            var tickets = Array.isArray(parsed.tickets) ? parsed.tickets : [];
            if (!/^[A-Za-z0-9\-_]{16,64}$/.test(sid) || tickets.length === 0) {
                return null;
            }
            var pairs = [];
            for (var i = 0; i < tickets.length && pairs.length < 50; i++) {
                var item = tickets[i];
                if (item && Number.isInteger(Number(item.id)) && Number(item.id) > 0 && typeof item.token === 'string' && /^[a-f0-9]{64}$/i.test(item.token)) {
                    pairs.push(Number(item.id) + ':' + item.token.toLowerCase());
                }
            }
            if (pairs.length === 0) {
                return null;
            }
            return { sessionId: sid, ticketsHeader: pairs.join(',') };
        } catch (e) {
            return null;
        }
    }

    function syncPublicUnreadBadge() {
        var refs = readStoredPublicRefs();
        if (!refs || !badgeEl || document.hidden) {
            return;
        }
        fetch(publicTicketsUrl + '?limit=50', {
            method: 'GET',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-Help-Anonymous-Session': refs.sessionId,
                'X-Help-Anonymous-Tickets': refs.ticketsHeader,
            },
        })
            .then(function (res) {
                return res.ok ? res.json() : null;
            })
            .then(function (payload) {
                if (!payload || !payload.meta) {
                    return;
                }
                var count = Number(payload.meta.unread_messages_count || 0);
                var text = count > 9 ? '9+' : (count > 0 ? String(count) : '');
                badgeEl.textContent = text;
                badgeEl.classList.toggle('hc-fab-badge-hidden', count <= 0);
                if (srEl) {
                    srEl.textContent = count > 0 ? ' (' + text + ' pesan baru belum dibaca)' : '';
                }
            })
            .catch(function () {});
    }

    if (readStoredPublicRefs()) {
        syncPublicUnreadBadge();
        publicPollTimer = window.setInterval(function () {
            if (!document.hidden && readStoredPublicRefs()) {
                syncPublicUnreadBadge();
            }
        }, 10000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                syncPublicUnreadBadge();
            }
        });
    }
    @endif
})();
</script>
