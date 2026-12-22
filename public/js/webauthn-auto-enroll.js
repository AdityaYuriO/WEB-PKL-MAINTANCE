(function (window, document) {
    'use strict';

    if (window.WebAuthnAutoEnroll) {
        return;
    }

    var STORAGE_KEY = 'webpkl_passkey_ids';
    var STYLE_ID = 'wa-help-dialog-styles';
    var DIALOG_ID = 'wa-help-dialog';
    var ANDROID_CREDENTIAL_SETTINGS_INTENT = 'intent:#Intent;action=android.settings.CREDENTIAL_PROVIDER;package=com.android.settings;end';
    var createInFlight = false;
    var activeDialogState = null;

    function readPasskeyIds() {
        try {
            var parsed = JSON.parse(window.localStorage.getItem(STORAGE_KEY) || '[]');
            return Array.isArray(parsed)
                ? parsed.filter(function (v) { return typeof v === 'string' && v.length > 0 && v.length <= 512; })
                : [];
        } catch (e) {
            return [];
        }
    }

    function savePasskeyId(credId) {
        if (!credId || typeof credId !== 'string') return;
        try {
            var ids = readPasskeyIds();
            if (ids.indexOf(credId) === -1) {
                ids.push(credId);
                window.localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
            }
        } catch (e) {}
    }

    function isAndroidDevice() {
        try {
            if (window.navigator.userAgentData && typeof window.navigator.userAgentData.platform === 'string') {
                return window.navigator.userAgentData.platform.toLowerCase() === 'android';
            }
        } catch (e) {}
        return /android/i.test(String(window.navigator.userAgent || ''));
    }

    function base64UrlToBytes(b64url) {
        if (typeof b64url !== 'string' || b64url.trim() === '') {
            throw new Error('Format data biner WebAuthn tidak valid.');
        }
        var cleaned = b64url.trim();
        if (!/^[A-Za-z0-9\-_]+={0,2}$/.test(cleaned)) {
            throw new Error('Encoding Base64URL WebAuthn tidak valid.');
        }
        var padded = cleaned.replace(/-/g, '+').replace(/_/g, '/');
        var padLen = (4 - (padded.length % 4)) % 4;
        var raw = atob(padded + '='.repeat(padLen));
        var bytes = new Uint8Array(raw.length);
        for (var i = 0; i < raw.length; i++) {
            bytes[i] = raw.charCodeAt(i);
        }
        return bytes;
    }

    function bytesToBase64Url(buffer) {
        var bytes = new Uint8Array(buffer);
        var binary = '';
        for (var i = 0; i < bytes.byteLength; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
    }

    function getDisplayMode() {
        try {
            if ((window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true) {
                return 'standalone';
            }
            return 'browser';
        } catch (e) {
            return 'unknown';
        }
    }

    function collectUniqueTransports(rawExclude) {
        var seen = [];
        rawExclude.forEach(function (c) {
            if (c && Array.isArray(c.transports)) {
                c.transports.forEach(function (t) {
                    var clean = String(t).slice(0, 24);
                    if (clean && seen.indexOf(clean) === -1 && seen.length < 10) {
                        seen.push(clean);
                    }
                });
            }
        });
        return seen;
    }

    function reportDiagnostic(diagnosticUrl, csrfToken, payload) {
        var safe = {
            phase: payload.phase ? String(payload.phase).slice(0, 24) : null,
            stage: String(payload.stage || 'credentials_create'),
            flow: payload.flow === 'manual' ? 'manual' : 'auto_enroll',
            error_name: payload.error_name ? String(payload.error_name).slice(0, 80) : null,
            error_message: payload.error_message ? String(payload.error_message).slice(0, 240) : null,
            hostname: String(window.location.hostname || '').slice(0, 120),
            origin: String(window.location.origin || '').slice(0, 180),
            rp_id: payload.rp_id ? String(payload.rp_id).slice(0, 120) : null,
            rp_id_matches_host: typeof payload.rp_id_matches_host === 'boolean' ? payload.rp_id_matches_host : null,
            is_secure_context: Boolean(window.isSecureContext),
            user_activation: (navigator.userActivation && typeof navigator.userActivation.isActive === 'boolean')
                ? navigator.userActivation.isActive
                : null,
            visibility_state: String(document.visibilityState || '').slice(0, 24),
            display_mode: getDisplayMode(),
            http_status: typeof payload.http_status === 'number' ? payload.http_status : null,
            response_content_type: payload.response_content_type ? String(payload.response_content_type).slice(0, 100) : null,
            response_cache_control: payload.response_cache_control ? String(payload.response_cache_control).slice(0, 120) : null,
            response_redirected: typeof payload.response_redirected === 'boolean' ? payload.response_redirected : null,
            user_id_byte_length: typeof payload.user_id_byte_length === 'number' ? payload.user_id_byte_length : null,
            challenge_byte_length: typeof payload.challenge_byte_length === 'number' ? payload.challenge_byte_length : null,
            attestation: payload.attestation ? String(payload.attestation).slice(0, 24) : null,
            pub_key_algs: Array.isArray(payload.pub_key_algs) ? payload.pub_key_algs.slice(0, 10) : null,
            authenticator_attachment: payload.authenticator_attachment ? String(payload.authenticator_attachment).slice(0, 24) : null,
            resident_key: payload.resident_key ? String(payload.resident_key).slice(0, 24) : null,
            require_resident_key: typeof payload.require_resident_key === 'boolean' ? payload.require_resident_key : null,
            user_verification: payload.user_verification ? String(payload.user_verification).slice(0, 24) : null,
            exclude_count: typeof payload.exclude_count === 'number' ? payload.exclude_count : null,
            exclude_transports: Array.isArray(payload.exclude_transports) ? payload.exclude_transports.slice(0, 10) : null
        };

        try {
            if (window.console && typeof window.console.warn === 'function') {
                window.console.warn('[WebAuthn diagnostic]', safe);
            }
        } catch (e) {}

        if (!diagnosticUrl) return;
        try {
            fetch(diagnosticUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                cache: 'no-store',
                keepalive: true,
                body: JSON.stringify(safe)
            }).catch(function () {});
        } catch (e) {}
    }

    function createSvgIcon(variant) {
        var ns = 'http://www.w3.org/2000/svg';
        var svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('width', '18');
        svg.setAttribute('height', '18');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '1.9');
        svg.setAttribute('stroke-linecap', 'round');
        svg.setAttribute('stroke-linejoin', 'round');
        svg.setAttribute('aria-hidden', 'true');

        var paths = [];
        if (variant === 'info') {
            paths = [
                ['circle', { cx: '12', cy: '12', r: '10' }],
                ['path', { d: 'M12 16v-4' }],
                ['path', { d: 'M12 8h.01' }]
            ];
        } else if (variant === 'warning') {
            paths = [
                ['path', { d: 'm21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z' }],
                ['path', { d: 'M12 9v4' }],
                ['path', { d: 'M12 17h.01' }]
            ];
        } else {
            paths = [
                ['path', { d: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z' }],
                ['path', { d: 'M12 8v4' }],
                ['path', { d: 'M12 16h.01' }]
            ];
        }

        paths.forEach(function (spec) {
            var node = document.createElementNS(ns, spec[0]);
            Object.keys(spec[1]).forEach(function (attr) {
                node.setAttribute(attr, spec[1][attr]);
            });
            svg.appendChild(node);
        });

        return svg;
    }

    function ensureDialogStyles() {
        if (document.getElementById(STYLE_ID)) return;

        var css = [
            '#' + DIALOG_ID + ' {',
            '  --wa-bg: #ffffff;',
            '  --wa-surface: #f4f4f5;',
            '  --wa-border: #e4e4e7;',
            '  --wa-border-strong: #d4d4d8;',
            '  --wa-text: #09090b;',
            '  --wa-muted: #52525b;',
            '  --wa-primary: #2563eb;',
            '  --wa-primary-hover: #1d4ed8;',
            '  --wa-info-bg: #eff6ff;',
            '  --wa-info-border: #bfdbfe;',
            '  --wa-info-text: #1d4ed8;',
            '  --wa-warn-bg: #fffbeb;',
            '  --wa-warn-border: #fde68a;',
            '  --wa-warn-text: #b45309;',
            '  --wa-danger-bg: #fef2f2;',
            '  --wa-danger-border: #fecaca;',
            '  --wa-danger-text: #b91c1c;',
            '  position: fixed;',
            '  inset: 0;',
            '  z-index: 1095;',
            '  background-color: rgba(9, 9, 11, 0.52);',
            '  display: flex;',
            '  align-items: center;',
            '  justify-content: center;',
            '  padding: 1rem;',
            '  font-family: inherit;',
            '}',
            'html.dark-style #' + DIALOG_ID + ', [data-bs-theme="dark"] #' + DIALOG_ID + ' {',
            '  --wa-bg: #1e293b;',
            '  --wa-surface: #0f172a;',
            '  --wa-border: #334155;',
            '  --wa-border-strong: #475569;',
            '  --wa-text: #f8fafc;',
            '  --wa-muted: #cbd5e1;',
            '  --wa-primary: #3b82f6;',
            '  --wa-primary-hover: #2563eb;',
            '  --wa-info-bg: rgba(59, 130, 246, 0.16);',
            '  --wa-info-border: rgba(96, 165, 250, 0.35);',
            '  --wa-info-text: #93c5fd;',
            '  --wa-warn-bg: rgba(217, 119, 6, 0.16);',
            '  --wa-warn-border: rgba(251, 191, 36, 0.35);',
            '  --wa-warn-text: #fde68a;',
            '  --wa-danger-bg: rgba(239, 68, 68, 0.16);',
            '  --wa-danger-border: rgba(248, 113, 113, 0.35);',
            '  --wa-danger-text: #fca5a5;',
            '}',
            '#' + DIALOG_ID + '.wa-hidden { display: none; }',
            '#' + DIALOG_ID + ' * { box-sizing: border-box; }',
            '#' + DIALOG_ID + ' .wa-card {',
            '  width: 100%;',
            '  max-width: 440px;',
            '  max-height: calc(100vh - 2rem);',
            '  overflow-y: auto;',
            '  background-color: var(--wa-bg);',
            '  border: 1px solid var(--wa-border);',
            '  border-radius: 12px;',
            '  box-shadow: 0 20px 25px -5px rgba(9, 9, 11, 0.2), 0 8px 10px -6px rgba(9, 9, 11, 0.12);',
            '  padding: 1.25rem;',
            '  color: var(--wa-text);',
            '}',
            '#' + DIALOG_ID + ' .wa-head {',
            '  display: flex;',
            '  align-items: flex-start;',
            '  gap: 0.75rem;',
            '}',
            '#' + DIALOG_ID + ' .wa-icon {',
            '  width: 36px;',
            '  height: 36px;',
            '  flex-shrink: 0;',
            '  border-radius: 9px;',
            '  border: 1px solid var(--wa-border);',
            '  background-color: var(--wa-surface);',
            '  color: var(--wa-text);',
            '  display: inline-flex;',
            '  align-items: center;',
            '  justify-content: center;',
            '}',
            '#' + DIALOG_ID + ' .wa-icon.wa-info { background-color: var(--wa-info-bg); border-color: var(--wa-info-border); color: var(--wa-info-text); }',
            '#' + DIALOG_ID + ' .wa-icon.wa-warning { background-color: var(--wa-warn-bg); border-color: var(--wa-warn-border); color: var(--wa-warn-text); }',
            '#' + DIALOG_ID + ' .wa-icon.wa-danger { background-color: var(--wa-danger-bg); border-color: var(--wa-danger-border); color: var(--wa-danger-text); }',
            '#' + DIALOG_ID + ' .wa-title {',
            '  margin: 0;',
            '  font-size: 0.98rem;',
            '  font-weight: 600;',
            '  line-height: 1.35;',
            '  color: var(--wa-text);',
            '}',
            '#' + DIALOG_ID + ' .wa-desc {',
            '  margin: 0.3rem 0 0;',
            '  font-size: 0.84rem;',
            '  line-height: 1.55;',
            '  color: var(--wa-muted);',
            '}',
            '#' + DIALOG_ID + ' .wa-steps-box {',
            '  margin-top: 1rem;',
            '  padding: 0.85rem 0.95rem;',
            '  border-radius: 8px;',
            '  border: 1px solid var(--wa-border);',
            '  background-color: var(--wa-surface);',
            '}',
            '#' + DIALOG_ID + ' .wa-steps-label {',
            '  margin: 0 0 0.45rem;',
            '  font-size: 0.78rem;',
            '  font-weight: 600;',
            '  color: var(--wa-text);',
            '}',
            '#' + DIALOG_ID + ' .wa-steps {',
            '  margin: 0;',
            '  padding-left: 1.15rem;',
            '  font-size: 0.8125rem;',
            '  line-height: 1.55;',
            '  color: var(--wa-muted);',
            '}',
            '#' + DIALOG_ID + ' .wa-steps li + li { margin-top: 0.3rem; }',
            '#' + DIALOG_ID + ' .wa-path {',
            '  display: inline-block;',
            '  margin-top: 0.45rem;',
            '  padding: 0.4rem 0.6rem;',
            '  border-radius: 6px;',
            '  border: 1px solid var(--wa-border-strong);',
            '  background-color: var(--wa-bg);',
            '  color: var(--wa-text);',
            '  font-size: 0.78rem;',
            '  font-weight: 500;',
            '  line-height: 1.45;',
            '}',
            '#' + DIALOG_ID + ' .wa-note {',
            '  margin: 0.65rem 0 0;',
            '  font-size: 0.76rem;',
            '  line-height: 1.45;',
            '  color: var(--wa-muted);',
            '}',
            '#' + DIALOG_ID + ' .wa-note.wa-note-highlight {',
            '  color: var(--wa-text);',
            '  font-weight: 500;',
            '}',
            '#' + DIALOG_ID + ' .wa-actions {',
            '  display: flex;',
            '  flex-wrap: wrap;',
            '  justify-content: flex-end;',
            '  gap: 0.5rem;',
            '  margin-top: 1.2rem;',
            '}',
            '#' + DIALOG_ID + ' .wa-btn {',
            '  display: inline-flex;',
            '  align-items: center;',
            '  justify-content: center;',
            '  min-height: 38px;',
            '  padding: 0 0.95rem;',
            '  border-radius: 8px;',
            '  font-size: 0.83rem;',
            '  font-weight: 500;',
            '  line-height: 1.2;',
            '  text-decoration: none;',
            '  cursor: pointer;',
            '  border: 1px solid var(--wa-border-strong);',
            '  background-color: var(--wa-bg);',
            '  color: var(--wa-text);',
            '  transition: background-color 0.15s ease, border-color 0.15s ease;',
            '}',
            '#' + DIALOG_ID + ' .wa-btn:hover { background-color: var(--wa-surface); color: var(--wa-text); }',
            '#' + DIALOG_ID + ' .wa-btn:focus-visible { outline: 2px solid var(--wa-primary); outline-offset: 2px; }',
            '#' + DIALOG_ID + ' .wa-btn-primary {',
            '  border-color: var(--wa-primary);',
            '  background-color: var(--wa-primary);',
            '  color: #ffffff;',
            '}',
            '#' + DIALOG_ID + ' .wa-btn-primary:hover { background-color: var(--wa-primary-hover); border-color: var(--wa-primary-hover); color: #ffffff; }',
            '@media (max-width: 520px) {',
            '  #' + DIALOG_ID + ' .wa-actions { flex-direction: column-reverse; }',
            '  #' + DIALOG_ID + ' .wa-btn { width: 100%; min-height: 42px; }',
            '}'
        ].join('\n');

        var style = document.createElement('style');
        style.id = STYLE_ID;
        style.textContent = css;
        document.head.appendChild(style);
    }

    function closeHelpDialog() {
        var existing = document.getElementById(DIALOG_ID);
        if (existing) {
            existing.classList.add('wa-hidden');
        }
        if (activeDialogState) {
            if (activeDialogState.settingsTimer) {
                window.clearTimeout(activeDialogState.settingsTimer);
            }
            if (activeDialogState.lastFocused && typeof activeDialogState.lastFocused.focus === 'function') {
                try { activeDialogState.lastFocused.focus(); } catch (e) {}
            }
            activeDialogState = null;
        }
    }

    function openHelpDialog(info, onRetry) {
        ensureDialogStyles();

        var overlay = document.getElementById(DIALOG_ID);
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = DIALOG_ID;
            overlay.className = 'wa-hidden';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-labelledby', DIALOG_ID + '-title');
            overlay.setAttribute('aria-describedby', DIALOG_ID + '-desc');

            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) {
                    closeHelpDialog();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && activeDialogState) {
                    closeHelpDialog();
                }
            });

            document.body.appendChild(overlay);
        }

        while (overlay.firstChild) {
            overlay.removeChild(overlay.firstChild);
        }

        var card = document.createElement('div');
        card.className = 'wa-card';

        var head = document.createElement('div');
        head.className = 'wa-head';

        var iconWrap = document.createElement('span');
        iconWrap.className = 'wa-icon wa-' + (info.level || 'danger');
        iconWrap.appendChild(createSvgIcon(info.level || 'danger'));

        var titleWrap = document.createElement('div');
        var titleEl = document.createElement('h3');
        titleEl.id = DIALOG_ID + '-title';
        titleEl.className = 'wa-title';
        titleEl.textContent = info.title || 'Aktivasi Login Biometrik';

        var descEl = document.createElement('p');
        descEl.id = DIALOG_ID + '-desc';
        descEl.className = 'wa-desc';
        descEl.textContent = info.message || 'Aktivasi belum dapat diselesaikan.';

        titleWrap.appendChild(titleEl);
        titleWrap.appendChild(descEl);
        head.appendChild(iconWrap);
        head.appendChild(titleWrap);
        card.appendChild(head);

        var noteEl = null;
        if (Array.isArray(info.steps) && info.steps.length > 0) {
            var box = document.createElement('div');
            box.className = 'wa-steps-box';

            if (info.stepsLabel) {
                var label = document.createElement('p');
                label.className = 'wa-steps-label';
                label.textContent = info.stepsLabel;
                box.appendChild(label);
            }

            var list = document.createElement('ol');
            list.className = 'wa-steps';
            info.steps.forEach(function (stepText) {
                var li = document.createElement('li');
                li.textContent = stepText;
                list.appendChild(li);
            });
            box.appendChild(list);

            if (info.manualPath) {
                var pathEl = document.createElement('div');
                pathEl.className = 'wa-path';
                pathEl.textContent = info.manualPath;
                box.appendChild(pathEl);
            }

            if (info.note) {
                noteEl = document.createElement('p');
                noteEl.className = 'wa-note';
                noteEl.textContent = info.note;
                box.appendChild(noteEl);
            }

            card.appendChild(box);
        } else if (info.note) {
            noteEl = document.createElement('p');
            noteEl.className = 'wa-note';
            noteEl.textContent = info.note;
            card.appendChild(noteEl);
        }

        var actions = document.createElement('div');
        actions.className = 'wa-actions';

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'wa-btn';
        closeBtn.textContent = 'Tutup';
        closeBtn.addEventListener('click', closeHelpDialog);
        actions.appendChild(closeBtn);

        if (info.settingsUrl) {
            var settingsLink = document.createElement('a');
            settingsLink.className = 'wa-btn';
            settingsLink.href = info.settingsUrl;
            settingsLink.textContent = 'Buka Pengaturan';
            settingsLink.addEventListener('click', function () {
                if (!activeDialogState) return;
                if (activeDialogState.settingsTimer) {
                    window.clearTimeout(activeDialogState.settingsTimer);
                }
                var startedHidden = document.hidden;
                var onVisibility = function () {
                    if (document.hidden && activeDialogState && activeDialogState.settingsTimer) {
                        window.clearTimeout(activeDialogState.settingsTimer);
                        activeDialogState.settingsTimer = null;
                    }
                    document.removeEventListener('visibilitychange', onVisibility);
                };
                document.addEventListener('visibilitychange', onVisibility);

                activeDialogState.settingsTimer = window.setTimeout(function () {
                    document.removeEventListener('visibilitychange', onVisibility);
                    if (!startedHidden && !document.hidden && noteEl) {
                        noteEl.textContent = 'Pengaturan tidak terbuka otomatis pada perangkat ini. Silakan buka aplikasi Pengaturan secara manual lalu ikuti jalur menu di atas, kemudian tekan Coba Lagi.';
                        noteEl.classList.add('wa-note-highlight');
                    }
                }, 1200);
            });
            actions.appendChild(settingsLink);
        }

        var retryBtn = null;
        if (info.canRetry && typeof onRetry === 'function') {
            retryBtn = document.createElement('button');
            retryBtn.type = 'button';
            retryBtn.className = 'wa-btn wa-btn-primary';
            retryBtn.textContent = 'Coba Lagi';
            retryBtn.addEventListener('click', function () {
                closeHelpDialog();
                onRetry();
            });
            actions.appendChild(retryBtn);
        }

        card.appendChild(actions);
        overlay.appendChild(card);

        activeDialogState = {
            lastFocused: document.activeElement,
            settingsTimer: null
        };

        overlay.classList.remove('wa-hidden');
        if (retryBtn) {
            retryBtn.focus();
        } else {
            closeBtn.focus();
        }
    }

    function classifyError(err, diagCtx) {
        var name = err && err.name ? String(err.name) : '';
        var phase = diagCtx && diagCtx.phase ? String(diagCtx.phase) : '';
        var android = isAndroidDevice();

        if (name === 'NotAllowedError') {
            return {
                level: 'warning',
                title: 'Aktivasi Dibatalkan',
                message: 'Proses verifikasi perangkat dibatalkan atau melewati batas waktu. Kredensial tidak disimpan.',
                canRetry: true
            };
        }

        if (name === 'InvalidStateError') {
            return {
                level: 'info',
                title: 'Passkey Sudah Terdaftar',
                message: 'Perangkat ini sudah memiliki Passkey aktif untuk akun Anda. Anda bisa langsung menggunakannya saat login.',
                canRetry: false
            };
        }

        if (name === 'AbortError') {
            return {
                level: 'warning',
                title: 'Proses Terhenti',
                message: 'Pendaftaran Passkey dihentikan sebelum selesai. Silakan ulangi proses aktivasi.',
                canRetry: true
            };
        }

        if (name === 'SecurityError') {
            return {
                level: 'danger',
                title: 'Akses Keamanan Dibatasi',
                message: 'Browser menolak proses pendaftaran Passkey karena koneksi atau domain tidak memenuhi syarat keamanan. Pastikan Anda membuka alamat resmi HTTPS di browser utama.',
                canRetry: false
            };
        }

        if (name === 'ConstraintError') {
            return {
                level: 'warning',
                title: 'Verifikasi Perangkat Belum Siap',
                message: 'Perangkat belum memenuhi syarat verifikasi Passkey. Pastikan kunci layar perangkat (PIN, sidik jari, atau pengenalan wajah) sudah diaktifkan pada pengaturan sistem perangkat Anda.',
                canRetry: true
            };
        }

        if (name === 'NotSupportedError') {
            if (android) {
                return {
                    level: 'warning',
                    title: 'Penyedia Passkey Belum Tersedia',
                    message: 'Browser atau perangkat Android ini belum mendeteksi layanan Passkey yang aktif.',
                    stepsLabel: 'Langkah yang dapat dicoba:',
                    steps: [
                        'Pastikan menggunakan Google Chrome versi terbaru (bukan browser bawaan aplikasi).',
                        'Pastikan kunci layar perangkat (PIN, pola, sidik jari, atau wajah) aktif.',
                        'Periksa pengaturan layanan isi otomatis dan pilih Google sebagai penyedia.'
                    ],
                    manualPath: 'Pengaturan > Sandi, kunci sandi & isi otomatis > Layanan isi otomatis > Google',
                    note: 'Nama menu dapat berbeda tergantung merek dan versi Android. Setelah selesai, kembali ke sini lalu tekan Coba Lagi.',
                    settingsUrl: ANDROID_CREDENTIAL_SETTINGS_INTENT,
                    canRetry: true
                };
            }

            return {
                level: 'warning',
                title: 'Passkey Tidak Didukung di Perangkat Ini',
                message: 'Browser atau perangkat ini belum mendukung autentikasi biometrik / Passkey. Anda tetap dapat masuk menggunakan password dan 2FA.',
                canRetry: false
            };
        }

        if (name === 'NotReadableError') {
            if (android) {
                return {
                    level: 'danger',
                    title: 'Tidak Dapat Mengakses Penyedia Passkey',
                    message: 'Pengelola kredensial perangkat gagal menyelesaikan pendaftaran Passkey. Penyebab pastinya bisa beragam, termasuk layanan isi otomatis Google yang belum dipilih, konflik dengan pengelola sandi pihak ketiga, atau kendala sementara pada Google Play Services.',
                    stepsLabel: 'Langkah yang dapat dicoba:',
                    steps: [
                        'Jika Google Password Manager belum aktif sebagai penyedia Passkey, pilih Google sebagai layanan isi otomatis.',
                        'Pastikan kunci layar perangkat aktif, lalu perbarui Google Chrome dan Google Play Services bila tersedia.',
                        'Jika memakai pengelola sandi pihak ketiga, coba nonaktifkan sementara lalu ulangi.'
                    ],
                    manualPath: 'Pengaturan > Sandi, kunci sandi & isi otomatis > Layanan isi otomatis > Google',
                    note: 'Nama menu dapat berbeda antarperangkat. Setelah selesai, kembali ke halaman ini dan tekan Coba Lagi.',
                    settingsUrl: ANDROID_CREDENTIAL_SETTINGS_INTENT,
                    canRetry: true
                };
            }

            return {
                level: 'danger',
                title: 'Aktivasi Belum Dapat Diselesaikan',
                message: 'Pengelola kredensial perangkat mengalami kendala saat mendaftarkan Passkey. Pastikan kunci layar/verifikasi perangkat aktif, tutup dialog autentikasi lain yang masih terbuka, perbarui browser, lalu coba lagi.',
                canRetry: true
            };
        }

        if (phase === 'pre_create' || phase === 'post_create') {
            var serverMsg = (err && err.message && !/TypeError|Failed to fetch|NetworkError/i.test(err.message))
                ? String(err.message)
                : '';
            if (serverMsg === '' || /Failed to fetch|NetworkError|Load failed/i.test(String((err && err.message) || ''))) {
                return {
                    level: 'danger',
                    title: 'Koneksi ke Server Terganggu',
                    message: 'Tidak dapat terhubung ke server untuk menyiapkan atau menyimpan Passkey. Periksa koneksi internet Anda lalu coba lagi.',
                    canRetry: true
                };
            }

            return {
                level: 'danger',
                title: 'Aktivasi Belum Berhasil',
                message: serverMsg,
                canRetry: true
            };
        }

        return {
            level: 'danger',
            title: 'Aktivasi Login Biometrik Gagal',
            message: 'Terjadi kendala saat mengaktifkan Login Biometrik. Kredensial tidak disimpan. Silakan coba lagi beberapa saat lagi.',
            canRetry: true
        };
    }

    async function parseJsonResponse(res, fallbackMsg) {
        if (res.redirected) {
            throw new Error('Sesi halaman mengalami pengalihan (redirect). Silakan muat ulang dan login kembali.');
        }
        var contentType = (res.headers && res.headers.get('content-type')) || '';
        if (contentType.toLowerCase().indexOf('application/json') === -1) {
            throw new Error(fallbackMsg || 'Respons server tidak berformat JSON yang valid.');
        }
        return await res.json();
    }

    async function checkPlatformSupport() {
        if (!window.isSecureContext) return false;
        if (typeof window.PublicKeyCredential !== 'function') return false;
        if (typeof window.PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable !== 'function') {
            return false;
        }
        try {
            return Boolean(await window.PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable());
        } catch (e) {
            return false;
        }
    }

    async function run(config) {
        if (createInFlight) {
            return false;
        }

        var csrfToken = (config && config.csrfToken) || '';
        var optionsUrl = (config && config.optionsUrl) || '';
        var registerUrl = (config && config.registerUrl) || '';
        var diagnosticUrl = (config && config.diagnosticUrl) || '';
        var flow = (config && config.flow === 'manual') ? 'manual' : 'auto_enroll';
        var showDialog = !(config && config.showHelpDialog === false);
        var getDeviceLabel = (config && typeof config.getDeviceLabel === 'function')
            ? config.getDeviceLabel
            : function () { return (config && typeof config.deviceLabel === 'string') ? config.deviceLabel : ''; };
        var onStatus = (config && typeof config.onStatus === 'function') ? config.onStatus : function () {};
        var onSuccess = (config && typeof config.onSuccess === 'function') ? config.onSuccess : function () {};
        var onError = (config && typeof config.onError === 'function') ? config.onError : function () {};
        var onFinally = (config && typeof config.onFinally === 'function') ? config.onFinally : function () {};

        var diagCtx = {
            phase: 'pre_create',
            stage: 'support_check',
            flow: flow
        };

        if (!optionsUrl || !registerUrl) {
            var cfgErr = {
                level: 'danger',
                title: 'Konfigurasi Tidak Lengkap',
                message: 'Pengaturan aktivasi biometrik tidak tersedia. Silakan muat ulang halaman.',
                canRetry: false
            };
            onError(cfgErr.message, cfgErr.level, cfgErr);
            if (showDialog) openHelpDialog(cfgErr, null);
            onFinally();
            return false;
        }

        createInFlight = true;
        try {
            var supported = await checkPlatformSupport();
            if (!supported) {
                var unsupportedErr = new Error('Platform authenticator unavailable or insecure context.');
                unsupportedErr.name = 'NotSupportedError';
                throw unsupportedErr;
            }

            diagCtx.stage = 'options_request';
            onStatus('Menyiapkan verifikasi perangkat...');

            var optRes = await fetch(optionsUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                cache: 'no-store',
                body: JSON.stringify({})
            });

            diagCtx.http_status = optRes.status;
            diagCtx.response_redirected = Boolean(optRes.redirected);
            diagCtx.response_content_type = (optRes.headers && optRes.headers.get('content-type')) || null;
            diagCtx.response_cache_control = (optRes.headers && optRes.headers.get('cache-control')) || null;

            diagCtx.stage = 'options_parse';
            var optJson = await parseJsonResponse(optRes, 'Respons opsi passkey dari server tidak valid.');
            if (!optRes.ok || !optJson || !optJson.ok || !optJson.publicKey) {
                throw new Error((optJson && optJson.message) || 'Gagal menyiapkan pendaftaran passkey.');
            }

            diagCtx.stage = 'options_validate';
            var pk = optJson.publicKey;
            if (!pk.rp || !pk.rp.id || !pk.user || !pk.user.id || !pk.challenge) {
                throw new Error('Opsi pendaftaran passkey dari server tidak lengkap.');
            }

            var userIdBytes = base64UrlToBytes(pk.user.id);
            var challengeBytes = base64UrlToBytes(pk.challenge);
            var rawExclude = Array.isArray(pk.excludeCredentials) ? pk.excludeCredentials : [];
            var authSel = pk.authenticatorSelection || {};

            diagCtx.rp_id = String(pk.rp.id);
            diagCtx.rp_id_matches_host = String(pk.rp.id).toLowerCase() === String(window.location.hostname || '').toLowerCase();
            diagCtx.user_id_byte_length = userIdBytes.byteLength;
            diagCtx.challenge_byte_length = challengeBytes.byteLength;
            diagCtx.attestation = pk.attestation || 'none';
            diagCtx.pub_key_algs = Array.isArray(pk.pubKeyCredParams)
                ? pk.pubKeyCredParams.map(function (p) { return p.alg; })
                : [];
            diagCtx.authenticator_attachment = authSel.authenticatorAttachment || null;
            diagCtx.resident_key = authSel.residentKey || null;
            diagCtx.require_resident_key = typeof authSel.requireResidentKey === 'boolean' ? authSel.requireResidentKey : null;
            diagCtx.user_verification = authSel.userVerification || null;
            diagCtx.exclude_count = rawExclude.length;
            diagCtx.exclude_transports = collectUniqueTransports(rawExclude);

            if (userIdBytes.byteLength < 1 || userIdBytes.byteLength > 64) {
                throw new Error('Panjang byte user.id WebAuthn tidak valid.');
            }
            if (challengeBytes.byteLength < 16) {
                throw new Error('Panjang byte challenge WebAuthn terlalu pendek.');
            }

            var createOptions = {
                rp: {
                    name: pk.rp.name,
                    id: pk.rp.id
                },
                user: {
                    id: userIdBytes,
                    name: pk.user.name,
                    displayName: pk.user.displayName
                },
                challenge: challengeBytes,
                pubKeyCredParams: pk.pubKeyCredParams,
                timeout: pk.timeout || 60000,
                attestation: pk.attestation || 'none',
                authenticatorSelection: authSel
            };

            if (rawExclude.length > 0) {
                createOptions.excludeCredentials = rawExclude.map(function (c) {
                    return {
                        type: c.type || 'public-key',
                        id: base64UrlToBytes(c.id),
                        transports: Array.isArray(c.transports) && c.transports.length > 0 ? c.transports : ['internal']
                    };
                });
            }

            diagCtx.phase = 'pre_create';
            diagCtx.stage = 'credentials_create';
            reportDiagnostic(diagnosticUrl, csrfToken, diagCtx);

            diagCtx.phase = 'credential_manager';
            onStatus('Selesaikan autentikasi pada dialog sistem perangkat Anda...');

            var credential = await navigator.credentials.create({ publicKey: createOptions });
            if (!credential || !credential.response) {
                throw new Error('Perangkat tidak mengembalikan kredensial passkey.');
            }

            var transports = (typeof credential.response.getTransports === 'function')
                ? credential.response.getTransports()
                : ['internal'];

            diagCtx.phase = 'post_create';
            diagCtx.stage = 'register_request';
            onStatus('Menyimpan kredensial keamanan ke akun...');

            var bodyPayload = {
                clientDataJSON: bytesToBase64Url(credential.response.clientDataJSON),
                attestationObject: bytesToBase64Url(credential.response.attestationObject),
                transports: transports
            };
            var deviceLabel = getDeviceLabel();
            if (typeof deviceLabel === 'string' && deviceLabel.trim() !== '') {
                bodyPayload.device_label = deviceLabel.trim().slice(0, 120);
            }

            var saveRes = await fetch(registerUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                cache: 'no-store',
                body: JSON.stringify(bodyPayload)
            });

            diagCtx.http_status = saveRes.status;
            diagCtx.response_redirected = Boolean(saveRes.redirected);
            diagCtx.response_content_type = (saveRes.headers && saveRes.headers.get('content-type')) || null;
            diagCtx.response_cache_control = (saveRes.headers && saveRes.headers.get('cache-control')) || null;

            diagCtx.stage = 'register_parse';
            var saveJson = await parseJsonResponse(saveRes, 'Respons penyimpanan passkey dari server tidak valid.');
            if (!saveRes.ok || !saveJson || !saveJson.ok) {
                throw new Error((saveJson && saveJson.message) || 'Pendaftaran login biometrik gagal diverifikasi.');
            }

            if (saveJson.credential && saveJson.credential.credential_id) {
                savePasskeyId(saveJson.credential.credential_id);
            }

            diagCtx.stage = 'complete';
            onSuccess(saveJson.message || 'Login biometrik berhasil diaktifkan.', saveJson);
            return true;
        } catch (err) {
            diagCtx.error_name = err && err.name ? err.name : 'Error';
            diagCtx.error_message = err && err.message ? err.message : String(err || '');
            reportDiagnostic(diagnosticUrl, csrfToken, diagCtx);

            var info = classifyError(err, diagCtx);
            onError(info.message, info.level, info);

            if (showDialog) {
                openHelpDialog(info, info.canRetry ? function () {
                    run(config);
                } : null);
            }
            return false;
        } finally {
            createInFlight = false;
            onFinally();
        }
    }

    window.WebAuthnAutoEnroll = {
        run: run,
        checkPlatformSupport: checkPlatformSupport,
        readPasskeyIds: readPasskeyIds,
        savePasskeyId: savePasskeyId,
        openHelpDialog: openHelpDialog,
        closeHelpDialog: closeHelpDialog
    };
})(window, document);
