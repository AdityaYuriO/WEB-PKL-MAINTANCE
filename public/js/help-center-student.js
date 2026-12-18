(function () {
    'use strict';

    const root = document.getElementById('hc-stu-app');
    const bootstrapEl = document.getElementById('hc-stu-bootstrap');
    if (!root || !bootstrapEl) {
        return;
    }

    let config = {};
    try {
        config = JSON.parse(bootstrapEl.textContent || '{}');
    } catch (e) {
        return;
    }

    const endpoints = config.endpoints || {};
    const isPublicMode = Boolean(config.isPublic);
    const ANON_STORAGE_KEY = 'webpkl_hc_anon_v1';
    const MAX_ANON_STORED_TICKETS = 50;
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    const POLL_INTERVAL_MS = 3500;
    const LIST_POLL_INTERVAL_MS = 4500;
    const FAQ_PER_SLIDE = 5;
    const REPLY_TEXTAREA_MAX_PX = 120;
    const SVG_NS = 'http://www.w3.org/2000/svg';

    const STATUS_LABELS = {
        open: 'Baru',
        waiting_cs: 'Menunggu CS',
        in_progress: 'Diproses',
        waiting_student: 'Balasan Baru',
        resolved: 'Selesai',
        closed: 'Ditutup',
    };

    const STATUS_BADGE_CLASS = {
        open: 'hc-stu-badge-info',
        waiting_cs: 'hc-stu-badge-warning',
        in_progress: 'hc-stu-badge-info',
        waiting_student: 'hc-stu-badge-cs',
        resolved: 'hc-stu-badge-success',
        closed: 'hc-stu-badge-danger',
    };

    const state = {
        isSupportOpen: Boolean(config.initialTicketId),
        supportMode: config.initialTicketId ? 'chat' : 'create',
        isFaqPageOpen: false,
        lastChatOrigin: 'home',
        hasActiveTicketsHint: Boolean(config.hasActiveTickets),
        isSupportPanelInView: false,
        faqs: [],
        faqCategories: [],
        selectedFaqCategory: '',
        expandedFaqIds: new Set(),
        faqAnswers: {},
        currentFaqSlide: 0,
        totalFaqSlides: 1,
        createCategory: 'Umum',
        tickets: [],
        ticketLastMessageCache: {},
        selectedTicketId: config.initialTicketId || null,
        selectedDetail: null,
        renderedChatFingerprint: '',
        renderedMessageCount: 0,
        forceNextScrollToBottom: false,
        pendingPhoto: null,
        isCompressingPhoto: false,
        isSubmittingTicket: false,
        isSubmittingReply: false,
        isPollingInFlight: false,
        isListPollingInFlight: false,
        pollTimerId: null,
        listPollTimerId: null,
        faqSearchTimer: null,
        ticketSearchTimer: null,
        carouselScrollTimer: null,
        activeTicketRequestSeq: 0,
    };

    const els = {
        navBackBtn: document.getElementById('hc-stu-nav-back'),
        topbarTitle: document.getElementById('hc-stu-topbar-title'),
        feedback: document.getElementById('hc-stu-feedback'),
        anonClearBtn: document.getElementById('hc-stu-anon-clear-btn'),
        historyToggleBtn: document.getElementById('hc-stu-history-toggle'),
        headerTicketCount: document.getElementById('hc-stu-header-ticket-count'),
        openFaqBtn: document.getElementById('hc-stu-open-faq-btn'),
        activeSection: document.getElementById('hc-stu-active-section'),
        activeCount: document.getElementById('hc-stu-active-count'),
        activeList: document.getElementById('hc-stu-active-list'),
        faqSection: document.getElementById('hc-stu-section-faq'),
        faqSearch: document.getElementById('hc-stu-faq-search'),
        faqSearchClear: document.getElementById('hc-stu-faq-search-clear'),
        faqCategories: document.getElementById('hc-stu-faq-categories'),
        faqCarouselControls: document.getElementById('hc-stu-faq-carousel-controls'),
        faqPageLabel: document.getElementById('hc-stu-faq-page-label'),
        faqPrevBtn: document.getElementById('hc-stu-faq-prev'),
        faqNextBtn: document.getElementById('hc-stu-faq-next'),
        faqTrack: document.getElementById('hc-stu-faq-track'),
        faqDots: document.getElementById('hc-stu-faq-dots'),
        floatCtaBtn: document.getElementById('hc-stu-float-cta'),
        supportPanel: document.getElementById('hc-stu-support-panel'),
        supportCloseBtn: document.getElementById('hc-stu-support-close'),
        panelFeedback: document.getElementById('hc-stu-panel-feedback'),
        modeCreateBtn: document.getElementById('hc-stu-mode-create'),
        modeTicketsBtn: document.getElementById('hc-stu-mode-tickets'),
        ticketCountBadge: document.getElementById('hc-stu-ticket-count-badge'),
        viewCreate: document.getElementById('hc-stu-view-create'),
        viewTickets: document.getElementById('hc-stu-view-tickets'),
        viewChat: document.getElementById('hc-stu-view-chat'),
        createTopicWrap: document.getElementById('hc-stu-create-topic-wrap'),
        createTopicPills: document.getElementById('hc-stu-create-topic-pills'),
        createForm: document.getElementById('hc-stu-create-form'),
        createSubject: document.getElementById('hc-stu-create-subject'),
        subjectError: document.getElementById('hc-stu-subject-error'),
        createMessage: document.getElementById('hc-stu-create-message'),
        createCharCount: document.getElementById('hc-stu-create-charcount'),
        messageError: document.getElementById('hc-stu-message-error'),
        createCancelBtn: document.getElementById('hc-stu-create-cancel'),
        createSubmit: document.getElementById('hc-stu-create-submit'),
        createSubmitLabel: document.getElementById('hc-stu-create-submit-label'),
        ticketSearch: document.getElementById('hc-stu-ticket-search'),
        ticketStatusFilter: document.getElementById('hc-stu-ticket-status'),
        ticketRefreshBtn: document.getElementById('hc-stu-ticket-refresh'),
        ticketList: document.getElementById('hc-stu-ticket-list'),
        chatBackBtn: document.getElementById('hc-stu-chat-back'),
        chatBackLabel: document.getElementById('hc-stu-chat-back-label'),
        chatPollingInfo: document.getElementById('hc-stu-chat-polling'),
        chatNumber: document.getElementById('hc-stu-chat-number'),
        chatCategory: document.getElementById('hc-stu-chat-category'),
        chatStatusBadge: document.getElementById('hc-stu-chat-status'),
        chatSubject: document.getElementById('hc-stu-chat-subject'),
        chatCsInfo: document.getElementById('hc-stu-chat-cs'),
        chatTimeInfo: document.getElementById('hc-stu-chat-time'),
        resolvedNotice: document.getElementById('hc-stu-resolved-notice'),
        chatThread: document.getElementById('hc-stu-chat-thread'),
        newMsgBtn: document.getElementById('hc-stu-new-msg-btn'),
        chatComposerWrap: document.getElementById('hc-stu-composer-wrap'),
        photoPreviewBar: document.getElementById('hc-stu-photo-preview-bar'),
        photoPreviewImg: document.getElementById('hc-stu-photo-preview-img'),
        photoPreviewName: document.getElementById('hc-stu-photo-preview-name'),
        photoPreviewMeta: document.getElementById('hc-stu-photo-preview-meta'),
        photoClearBtn: document.getElementById('hc-stu-photo-clear-btn'),
        photoInput: document.getElementById('hc-stu-photo-input'),
        photoBtn: document.getElementById('hc-stu-photo-btn'),
        chatReplyForm: document.getElementById('hc-stu-reply-form'),
        chatReplyInput: document.getElementById('hc-stu-reply-input'),
        replyError: document.getElementById('hc-stu-reply-error'),
        chatReplySubmit: document.getElementById('hc-stu-reply-submit'),
        chatClosedNotice: document.getElementById('hc-stu-closed-notice'),
        chatClosedNewBtn: document.getElementById('hc-stu-closed-new-btn'),
    };

    function replaceTemplateId(template, token, id) {
        return String(template || '').replace(token, encodeURIComponent(String(id)));
    }

    function formatDateTime(iso) {
        if (!iso) {
            return '-';
        }
        const dt = new Date(iso);
        if (Number.isNaN(dt.getTime())) {
            return '-';
        }
        return dt.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    function formatBubbleTime(iso) {
        if (!iso) {
            return '';
        }
        const dt = new Date(iso);
        if (Number.isNaN(dt.getTime())) {
            return '';
        }
        const now = new Date();
        const sameDay = dt.getFullYear() === now.getFullYear()
            && dt.getMonth() === now.getMonth()
            && dt.getDate() === now.getDate();

        if (sameDay) {
            return dt.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
            });
        }
        return dt.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    function formatFileSize(bytes) {
        const size = Number(bytes);
        if (!Number.isFinite(size) || size <= 0) {
            return '';
        }
        if (size < 1024) {
            return size + ' B';
        }
        if (size < 1048576) {
            return (size / 1024).toFixed(1).replace(/\.0$/, '') + ' KB';
        }
        return (size / 1048576).toFixed(1).replace(/\.0$/, '') + ' MB';
    }

    function createSvgIcon(paths, size) {
        const px = String(size || 16);
        const svg = document.createElementNS(SVG_NS, 'svg');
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
                const node = document.createElementNS(SVG_NS, spec.tag);
                Object.keys(spec.attrs || {}).forEach(function (k) {
                    node.setAttribute(k, String(spec.attrs[k]));
                });
                svg.appendChild(node);
            }
        });
        return svg;
    }

    function createBadge(text, variantClass) {
        const span = document.createElement('span');
        span.className = 'hc-stu-badge ' + (variantClass || 'hc-stu-badge-neutral');
        span.textContent = text;
        return span;
    }

    function showFeedback(message, type) {
        if (!els.feedback) {
            return;
        }
        if (!message) {
            els.feedback.className = 'hc-stu-alert hc-stu-hidden';
            els.feedback.textContent = '';
            return;
        }
        els.feedback.textContent = message;
        const cls = type === 'success'
            ? 'hc-stu-alert-success'
            : (type === 'info' ? 'hc-stu-alert-info' : 'hc-stu-alert-error');
        els.feedback.className = 'hc-stu-alert ' + cls;
    }

    function showPanelFeedback(message, type) {
        if (!els.panelFeedback) {
            return;
        }
        if (!message) {
            els.panelFeedback.className = 'hc-stu-alert hc-stu-hidden';
            els.panelFeedback.textContent = '';
            return;
        }
        els.panelFeedback.textContent = message;
        const cls = type === 'success'
            ? 'hc-stu-alert-success'
            : (type === 'info' ? 'hc-stu-alert-info' : 'hc-stu-alert-error');
        els.panelFeedback.className = 'hc-stu-alert ' + cls;
    }

    function setFieldError(errorEl, message) {
        if (!errorEl) {
            return;
        }
        if (!message) {
            errorEl.textContent = '';
            errorEl.classList.add('hc-stu-hidden');
            return;
        }
        errorEl.textContent = message;
        errorEl.classList.remove('hc-stu-hidden');
    }

    function clearCreateFieldErrors() {
        setFieldError(els.subjectError, '');
        setFieldError(els.messageError, '');
    }

    function getActiveTickets() {
        return state.tickets.filter(function (ticket) {
            return ticket && ticket.status !== 'closed';
        });
    }

    function getClosedTickets() {
        return state.tickets.filter(function (ticket) {
            return ticket && ticket.status === 'closed';
        });
    }

    function updateTicketCountBadges() {
        const closedCount = getClosedTickets().length;
        const activeCount = getActiveTickets().length;
        if (els.ticketCountBadge) {
            els.ticketCountBadge.textContent = String(closedCount);
        }
        if (els.headerTicketCount) {
            els.headerTicketCount.textContent = String(closedCount);
            els.headerTicketCount.classList.toggle('hc-stu-hidden', closedCount < 1);
        }
        if (els.activeCount) {
            els.activeCount.textContent = String(activeCount);
        }
        if (els.anonClearBtn) {
            els.anonClearBtn.classList.toggle('hc-stu-hidden', !isPublicMode || state.tickets.length === 0);
        }
    }

    function syncHomeActiveAndFaqVisibility() {
        const activeTickets = getActiveTickets();
        const hasActive = state.tickets.length > 0 ? activeTickets.length > 0 : state.hasActiveTicketsHint;

        if (els.activeSection) {
            els.activeSection.classList.toggle('hc-stu-hidden', activeTickets.length === 0);
        }

        if (els.faqSection) {
            const shouldShowFaq = state.isFaqPageOpen || !hasActive;
            els.faqSection.classList.toggle('hc-stu-hidden', !shouldShowFaq);
        }
    }

    function clearPendingPhoto() {
        if (state.pendingPhoto && state.pendingPhoto.previewUrl) {
            try {
                URL.revokeObjectURL(state.pendingPhoto.previewUrl);
            } catch (e) {
                // abaikan
            }
        }
        state.pendingPhoto = null;
        if (els.photoInput) {
            els.photoInput.value = '';
        }
        if (els.photoPreviewImg) {
            els.photoPreviewImg.removeAttribute('src');
        }
        if (els.photoPreviewName) {
            els.photoPreviewName.textContent = '-';
        }
        if (els.photoPreviewMeta) {
            els.photoPreviewMeta.textContent = '-';
        }
        if (els.photoPreviewBar) {
            els.photoPreviewBar.classList.add('hc-stu-hidden');
        }
    }

    async function handleStudentPhotoSelected(file) {
        if (!file) {
            return;
        }
        if (!window.HelpCenterMedia || typeof window.HelpCenterMedia.validateAndCompressPhoto !== 'function') {
            setFieldError(els.replyError, 'Fitur unggah foto belum siap. Muat ulang halaman.');
            return;
        }

        setFieldError(els.replyError, '');
        state.isCompressingPhoto = true;
        if (els.photoBtn) els.photoBtn.disabled = true;

        try {
            const prepared = await window.HelpCenterMedia.validateAndCompressPhoto(file);
            clearPendingPhoto();
            state.pendingPhoto = prepared;

            if (els.photoPreviewImg) {
                els.photoPreviewImg.src = prepared.previewUrl;
            }
            if (els.photoPreviewName) {
                els.photoPreviewName.textContent = prepared.fileName;
            }
            if (els.photoPreviewMeta) {
                const origLabel = window.HelpCenterMedia.formatBytes(prepared.originalSize);
                const compLabel = window.HelpCenterMedia.formatBytes(prepared.compressedSize);
                els.photoPreviewMeta.textContent = (origLabel && compLabel && prepared.compressedSize < prepared.originalSize)
                    ? ('Dikompres: ' + origLabel + ' -> ' + compLabel)
                    : (compLabel || 'Siap dikirim');
            }
            if (els.photoPreviewBar) {
                els.photoPreviewBar.classList.remove('hc-stu-hidden');
            }
        } catch (err) {
            clearPendingPhoto();
            setFieldError(els.replyError, (err && err.message) ? err.message : 'Gagal memproses foto.');
        } finally {
            state.isCompressingPhoto = false;
            if (els.photoBtn) els.photoBtn.disabled = false;
        }
    }

    function handleChatBack() {
        clearPendingPhoto();
        state.selectedDetail = null;
        state.renderedChatFingerprint = '';
        state.renderedMessageCount = 0;

        if (state.lastChatOrigin === 'history') {
            state.supportMode = 'tickets';
            renderSupportMode();
            loadTickets(false, { silent: true });
        } else {
            closeSupportPanel();
            loadTickets(false, { silent: true });
        }

        if (endpoints.page_index && window.history && window.history.replaceState) {
            window.history.replaceState({}, '', endpoints.page_index);
        }
    }

    function syncFloatingCtaVisibility() {
        if (!els.floatCtaBtn) {
            return;
        }
        els.floatCtaBtn.setAttribute('aria-expanded', state.isSupportOpen ? 'true' : 'false');
        const isChatActive = state.isSupportOpen && state.supportMode === 'chat';
        const isHistoryActive = state.isSupportOpen && state.supportMode === 'tickets';
        const shouldObscure = isChatActive || isHistoryActive || (state.isSupportOpen && state.isSupportPanelInView);
        els.floatCtaBtn.classList.toggle('is-obscured', shouldObscure);
    }

    function syncVisualViewportHeight() {
        const vh = (window.visualViewport && window.visualViewport.height)
            ? window.visualViewport.height
            : window.innerHeight;

        if (vh > 0) {
            root.style.setProperty('--hcs-vh', Math.round(vh) + 'px');
            document.body.style.setProperty('--hcs-vh', Math.round(vh) + 'px');
        }

        if (root.classList.contains('is-chat-viewport') && window.scrollY !== 0) {
            window.scrollTo(0, 0);
        }
    }

    function autoResizeReplyTextarea() {
        if (!els.chatReplyInput) {
            return;
        }
        const el = els.chatReplyInput;
        el.style.height = 'auto';
        const nextHeight = Math.min(el.scrollHeight, REPLY_TEXTAREA_MAX_PX);
        el.style.height = Math.max(24, nextHeight) + 'px';
        el.style.overflowY = el.scrollHeight > REPLY_TEXTAREA_MAX_PX ? 'auto' : 'hidden';
    }

    function handleNavbarBack() {
        if (state.isSupportOpen && state.supportMode === 'chat') {
            handleChatBack();
            return;
        }

        if (state.isSupportOpen && state.supportMode === 'tickets') {
            closeSupportPanel();
            window.scrollTo(0, 0);
            return;
        }

        if (!state.isSupportOpen && state.isFaqPageOpen) {
            state.isFaqPageOpen = false;
            renderSupportMode();
            window.scrollTo(0, 0);
            return;
        }

        const fallbackUrl = endpoints.student_dashboard || '/dashboard/siswa';
        let sameOriginRef = false;
        if (document.referrer) {
            try {
                sameOriginRef = new URL(document.referrer).origin === window.location.origin;
            } catch (e) {
                sameOriginRef = false;
            }
        }

        if (window.history.length > 1 && (!document.referrer || sameOriginRef)) {
            const beforeHref = window.location.href;
            window.history.back();
            setTimeout(function () {
                if (window.location.href === beforeHref) {
                    window.location.assign(fallbackUrl);
                }
            }, 350);
            return;
        }

        window.location.assign(fallbackUrl);
    }

    function readAnonStore() {
        if (!isPublicMode) {
            return { anonymous_session_id: '', tickets: [] };
        }
        try {
            const raw = window.localStorage.getItem(ANON_STORAGE_KEY);
            if (!raw) {
                return { anonymous_session_id: '', tickets: [] };
            }
            const parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== 'object') {
                return { anonymous_session_id: '', tickets: [] };
            }
            const sessionId = typeof parsed.anonymous_session_id === 'string'
                && /^[A-Za-z0-9\-_]{16,64}$/.test(parsed.anonymous_session_id)
                ? parsed.anonymous_session_id
                : '';
            const rawTickets = Array.isArray(parsed.tickets) ? parsed.tickets : [];
            const seen = new Set();
            const tickets = [];
            rawTickets.forEach(function (item) {
                if (!item || typeof item !== 'object') {
                    return;
                }
                const id = Number(item.id);
                const token = typeof item.token === 'string' ? item.token.trim().toLowerCase() : '';
                if (!Number.isInteger(id) || id < 1 || !/^[a-f0-9]{64}$/.test(token) || seen.has(id)) {
                    return;
                }
                seen.add(id);
                tickets.push({ id: id, token: token });
            });
            return {
                anonymous_session_id: sessionId,
                tickets: tickets.slice(-MAX_ANON_STORED_TICKETS),
            };
        } catch (e) {
            return { anonymous_session_id: '', tickets: [] };
        }
    }

    function writeAnonStore(store) {
        if (!isPublicMode) {
            return;
        }
        try {
            window.localStorage.setItem(ANON_STORAGE_KEY, JSON.stringify({
                anonymous_session_id: store.anonymous_session_id || '',
                tickets: (store.tickets || []).slice(-MAX_ANON_STORED_TICKETS),
            }));
        } catch (e) {
            // Ignore quota/private-mode storage failure silently
        }
    }

    function generateClientAnonSessionId() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }
        if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
            const bytes = new Uint8Array(16);
            window.crypto.getRandomValues(bytes);
            return Array.from(bytes, function (b) {
                return b.toString(16).padStart(2, '0');
            }).join('');
        }
        return 'anon_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 14);
    }

    function ensureAnonSessionId() {
        const store = readAnonStore();
        if (store.anonymous_session_id) {
            return store.anonymous_session_id;
        }
        store.anonymous_session_id = generateClientAnonSessionId();
        writeAnonStore(store);
        return store.anonymous_session_id;
    }

    function saveAnonTicketRef(ticketId, accessToken, sessionIdOverride) {
        if (!isPublicMode || !ticketId || !/^[a-f0-9]{64}$/i.test(String(accessToken || ''))) {
            return;
        }
        const idNum = Number(ticketId);
        const token = String(accessToken).trim().toLowerCase();
        const store = readAnonStore();
        const sid = sessionIdOverride && /^[A-Za-z0-9\-_]{16,64}$/.test(sessionIdOverride)
            ? sessionIdOverride
            : (store.anonymous_session_id || ensureAnonSessionId());
        const remaining = store.tickets.filter(function (entry) {
            return entry.id !== idNum;
        });
        remaining.push({ id: idNum, token: token });
        writeAnonStore({
            anonymous_session_id: sid,
            tickets: remaining.slice(-MAX_ANON_STORED_TICKETS),
        });
    }

    function removeAnonTicketRef(ticketId) {
        if (!isPublicMode) {
            return;
        }
        const idNum = Number(ticketId);
        const store = readAnonStore();
        const remaining = store.tickets.filter(function (entry) {
            return entry.id !== idNum;
        });
        writeAnonStore({
            anonymous_session_id: store.anonymous_session_id,
            tickets: remaining,
        });
    }

    function buildAnonTicketTokenMap(store) {
        const map = {};
        (store.tickets || []).forEach(function (entry) {
            map[entry.id] = entry.token;
        });
        return map;
    }

    function appendAnonymousAuthHeaders(url, headers) {
        if (!isPublicMode) {
            return;
        }
        const store = readAnonStore();
        if (store.anonymous_session_id) {
            headers['X-Help-Anonymous-Session'] = store.anonymous_session_id;
        }
        const urlStr = String(url || '');
        if (endpoints.tickets_index && urlStr.indexOf(endpoints.tickets_index) === 0 && store.tickets.length > 0) {
            headers['X-Help-Anonymous-Tickets'] = store.tickets.map(function (entry) {
                return entry.id + ':' + entry.token;
            }).join(',');
        }
        const matchTicket = urlStr.match(/\/tickets\/(\d+)(?:\/messages(?:\/\d+)?)?(?:\?|$)/);
        if (matchTicket) {
            const tid = Number(matchTicket[1]);
            const tokenMap = buildAnonTicketTokenMap(store);
            if (tokenMap[tid]) {
                headers['X-Help-Anonymous-Token'] = tokenMap[tid];
            }
        }
    }

    async function requestJson(url, options) {
        const opts = Object.assign({}, options || {});
        const headers = Object.assign(
            {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            opts.headers || {}
        );

        appendAnonymousAuthHeaders(url, headers);

        if (opts.method && opts.method !== 'GET') {
            headers['X-CSRF-TOKEN'] = csrfToken;
            if (!headers['Content-Type'] && !(opts.body instanceof FormData)) {
                headers['Content-Type'] = 'application/json';
            }
        }

        const response = await fetch(url, Object.assign({}, opts, { headers }));
        let payload = null;
        try {
            payload = await response.json();
        } catch (e) {
            payload = null;
        }

        if (!response.ok || (payload && payload.ok === false)) {
            const msg = (payload && payload.message) ? payload.message : 'Terjadi kesalahan saat memproses permintaan.';
            const err = new Error(msg);
            err.status = response.status;
            err.payload = payload;
            throw err;
        }

        return payload;
    }

    /* ── SUPPORT PANEL & VIEWPORT MODE ────────────────────────────────── */
    function renderSupportMode() {
        if (!els.supportPanel) {
            return;
        }

        els.supportPanel.classList.toggle('hc-stu-hidden', !state.isSupportOpen);

        const isCreate = state.supportMode === 'create';
        const isTickets = state.supportMode === 'tickets';
        const isChat = state.supportMode === 'chat';
        const isHistoryViewport = state.isSupportOpen && isTickets;
        const isChatViewport = state.isSupportOpen && isChat;
        const isFaqViewport = !state.isSupportOpen && state.isFaqPageOpen;

        root.classList.toggle('is-history-viewport', isHistoryViewport);
        root.classList.toggle('is-chat-viewport', isChatViewport);
        root.classList.toggle('is-faq-viewport', isFaqViewport);
        document.body.classList.toggle('hc-stu-chat-lock', isChatViewport);

        if (els.topbarTitle) {
            els.topbarTitle.textContent = isHistoryViewport
                ? 'Riwayat Bantuan'
                : (isFaqViewport ? 'FAQ Pusat Bantuan' : 'Pusat Bantuan');
        }
        if (els.navBackBtn) {
            const backLabel = (isHistoryViewport || isChatViewport || isFaqViewport)
                ? 'Kembali ke Pusat Bantuan'
                : 'Kembali ke halaman sebelumnya';
            els.navBackBtn.setAttribute('aria-label', backLabel);
            els.navBackBtn.setAttribute('title', 'Kembali');
        }
        if (els.historyToggleBtn) {
            els.historyToggleBtn.classList.toggle('hc-stu-hidden', isHistoryViewport || isChatViewport || isFaqViewport);
        }

        syncHomeActiveAndFaqVisibility();

        if (els.modeCreateBtn) {
            els.modeCreateBtn.classList.toggle('is-active', isCreate);
            els.modeCreateBtn.setAttribute('aria-selected', isCreate ? 'true' : 'false');
        }
        if (els.modeTicketsBtn) {
            els.modeTicketsBtn.classList.toggle('is-active', isTickets || isChat);
            els.modeTicketsBtn.setAttribute('aria-selected', (isTickets || isChat) ? 'true' : 'false');
        }

        if (els.viewCreate) els.viewCreate.classList.toggle('hc-stu-hidden', !isCreate);
        if (els.viewTickets) els.viewTickets.classList.toggle('hc-stu-hidden', !isTickets);
        if (els.viewChat) els.viewChat.classList.toggle('hc-stu-hidden', !isChat);

        if (isChatViewport) {
            syncVisualViewportHeight();
            window.scrollTo(0, 0);
        } else if (isHistoryViewport) {
            window.scrollTo(0, 0);
        }

        syncFloatingCtaVisibility();
        syncChatPolling();
        syncTicketListPolling();
    }

    function openSupportPanel(mode, options) {
        const opts = Object.assign({ scroll: true, focusSubject: false }, options || {});
        state.isFaqPageOpen = false;
        state.isSupportOpen = true;
        state.supportMode = mode || 'create';
        if (state.supportMode === 'create') {
            state.lastChatOrigin = 'home';
        } else if (state.supportMode === 'tickets') {
            state.lastChatOrigin = 'history';
        }
        showPanelFeedback('', 'info');

        if (state.supportMode === 'create') {
            renderCreateTopics();
        } else if (state.supportMode === 'tickets') {
            loadTickets(true);
        }

        renderSupportMode();

        if (opts.scroll && state.supportMode === 'create' && els.supportPanel) {
            els.supportPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        if (opts.focusSubject && state.supportMode === 'create' && els.createSubject) {
            setTimeout(function () {
                if (state.isSupportOpen && state.supportMode === 'create') {
                    els.createSubject.focus({ preventScroll: true });
                }
            }, 220);
        }
    }

    function closeSupportPanel() {
        clearPendingPhoto();
        state.isSupportOpen = false;
        state.isSupportPanelInView = false;
        state.renderedChatFingerprint = '';
        state.renderedMessageCount = 0;
        renderSupportMode();
        if (endpoints.page_index && window.history && window.history.replaceState) {
            window.history.replaceState({}, '', endpoints.page_index);
        }
    }

    /* ── FAQ CATEGORIES & 5-ITEM CAROUSEL ─────────────────────────────── */
    function renderCreateTopics() {
        if (!els.createTopicWrap || !els.createTopicPills) {
            return;
        }

        if (!state.faqCategories.length) {
            els.createTopicWrap.classList.add('hc-stu-hidden');
            state.createCategory = 'Umum';
            return;
        }

        const topics = state.faqCategories.slice();
        if (!topics.includes('Umum')) {
            topics.push('Umum');
        }

        if (!topics.includes(state.createCategory)) {
            state.createCategory = (state.selectedFaqCategory && topics.includes(state.selectedFaqCategory))
                ? state.selectedFaqCategory
                : topics[0];
        }

        els.createTopicWrap.classList.remove('hc-stu-hidden');
        els.createTopicPills.textContent = '';

        topics.forEach(function (topic) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'hc-stu-chip' + (state.createCategory === topic ? ' is-active' : '');
            btn.textContent = topic;
            btn.addEventListener('click', function () {
                state.createCategory = topic;
                renderCreateTopics();
            });
            els.createTopicPills.appendChild(btn);
        });
    }

    function renderFaqCategories() {
        if (!els.faqCategories) {
            return;
        }
        els.faqCategories.textContent = '';

        const allChip = document.createElement('button');
        allChip.type = 'button';
        allChip.role = 'tab';
        allChip.setAttribute('aria-selected', state.selectedFaqCategory === '' ? 'true' : 'false');
        allChip.className = 'hc-stu-chip' + (state.selectedFaqCategory === '' ? ' is-active' : '');
        allChip.textContent = 'Semua';
        allChip.addEventListener('click', function () {
            state.selectedFaqCategory = '';
            state.createCategory = 'Umum';
            state.currentFaqSlide = 0;
            renderFaqCategories();
            renderCreateTopics();
            loadFaqs();
        });
        els.faqCategories.appendChild(allChip);

        state.faqCategories.forEach(function (cat) {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.role = 'tab';
            const isSelected = state.selectedFaqCategory === cat;
            chip.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            chip.className = 'hc-stu-chip' + (isSelected ? ' is-active' : '');
            chip.textContent = cat;
            chip.addEventListener('click', function () {
                state.selectedFaqCategory = cat;
                state.createCategory = cat;
                state.currentFaqSlide = 0;
                renderFaqCategories();
                renderCreateTopics();
                loadFaqs();
            });
            els.faqCategories.appendChild(chip);
        });
    }

    function updateCarouselIndicators() {
        const total = state.totalFaqSlides;
        const current = Math.max(0, Math.min(state.currentFaqSlide, Math.max(0, total - 1)));
        state.currentFaqSlide = current;

        const hasMultiple = total > 1;
        if (els.faqCarouselControls) {
            els.faqCarouselControls.classList.toggle('hc-stu-hidden', !hasMultiple);
        }
        if (els.faqDots) {
            els.faqDots.classList.toggle('hc-stu-hidden', !hasMultiple);
        }
        if (els.faqPageLabel) {
            els.faqPageLabel.textContent = (current + 1) + ' / ' + total;
        }
        if (els.faqPrevBtn) {
            els.faqPrevBtn.disabled = current <= 0;
        }
        if (els.faqNextBtn) {
            els.faqNextBtn.disabled = current >= total - 1;
        }

        if (els.faqDots) {
            const dots = els.faqDots.querySelectorAll('.hc-stu-dot');
            dots.forEach(function (dot, idx) {
                dot.classList.toggle('is-active', idx === current);
                dot.setAttribute('aria-current', idx === current ? 'true' : 'false');
            });
        }
    }

    function goToFaqSlide(index) {
        if (!els.faqTrack || state.totalFaqSlides <= 1) {
            return;
        }
        const bounded = Math.max(0, Math.min(index, state.totalFaqSlides - 1));
        state.currentFaqSlide = bounded;
        const width = els.faqTrack.clientWidth;
        if (width > 0) {
            els.faqTrack.scrollTo({
                left: bounded * width,
                behavior: 'smooth',
            });
        }
        updateCarouselIndicators();
    }

    function createFaqItemNode(faq) {
        const isExpanded = state.expandedFaqIds.has(faq.id);

        const item = document.createElement('div');
        item.className = 'hc-stu-faq-item' + (isExpanded ? ' is-expanded' : '');
        item.setAttribute('data-faq-id', String(faq.id));

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'hc-stu-faq-trigger';
        trigger.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');

        const qWrap = document.createElement('div');
        qWrap.className = 'hc-stu-faq-q-wrap';
        qWrap.appendChild(createBadge(faq.category || 'Umum', 'hc-stu-badge-neutral'));

        const qTitle = document.createElement('span');
        qTitle.className = 'hc-stu-faq-question';
        qTitle.textContent = faq.question || '';
        qWrap.appendChild(qTitle);

        const chevronWrap = document.createElement('span');
        chevronWrap.className = 'hc-stu-faq-chevron';
        chevronWrap.appendChild(createSvgIcon(['m6 9 6 6 6-6'], 16));

        trigger.appendChild(qWrap);
        trigger.appendChild(chevronWrap);
        trigger.addEventListener('click', function () {
            toggleFaqItem(faq.id);
        });

        const panel = document.createElement('div');
        panel.className = 'hc-stu-faq-panel';

        const panelInner = document.createElement('div');
        panelInner.className = 'hc-stu-faq-panel-inner';

        const answerBox = document.createElement('div');
        answerBox.className = 'hc-stu-faq-answer';
        answerBox.textContent = state.faqAnswers[faq.id] !== undefined
            ? state.faqAnswers[faq.id]
            : 'Memuat jawaban...';

        panelInner.appendChild(answerBox);
        panel.appendChild(panelInner);

        item.appendChild(trigger);
        item.appendChild(panel);
        return item;
    }

    function updateFaqCardStateInPlace(faqId) {
        if (!els.faqTrack) {
            return;
        }
        const item = els.faqTrack.querySelector('[data-faq-id="' + String(faqId) + '"]');
        if (!item) {
            return;
        }
        const isExpanded = state.expandedFaqIds.has(faqId);
        item.classList.toggle('is-expanded', isExpanded);
        const trigger = item.querySelector('.hc-stu-faq-trigger');
        if (trigger) {
            trigger.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
        }
        const answerBox = item.querySelector('.hc-stu-faq-answer');
        if (answerBox) {
            answerBox.textContent = state.faqAnswers[faqId] !== undefined
                ? state.faqAnswers[faqId]
                : 'Memuat jawaban...';
        }
    }

    function renderFaqs() {
        if (!els.faqTrack) {
            return;
        }
        els.faqTrack.textContent = '';
        if (els.faqDots) {
            els.faqDots.textContent = '';
        }

        const hasActiveFilter = state.selectedFaqCategory !== '' || (els.faqSearch && els.faqSearch.value.trim() !== '');

        if (!state.faqs.length) {
            state.totalFaqSlides = 1;
            state.currentFaqSlide = 0;

            const empty = document.createElement('div');
            empty.className = 'hc-stu-empty';
            empty.style.width = '100%';

            const title = document.createElement('div');
            title.className = 'hc-stu-empty-title';
            title.textContent = hasActiveFilter
                ? 'Belum ada FAQ pada kategori atau pencarian ini.'
                : 'Belum ada FAQ aktif yang tersedia saat ini.';
            empty.appendChild(title);

            const hint = document.createElement('div');
            hint.textContent = 'Jika membutuhkan bantuan lebih lanjut, silakan tekan tombol Hubungi Customer Service di bawah.';
            empty.appendChild(hint);

            if (hasActiveFilter) {
                const resetBtn = document.createElement('button');
                resetBtn.type = 'button';
                resetBtn.className = 'hc-stu-btn hc-stu-btn-ghost hc-stu-btn-sm';
                resetBtn.style.marginTop = '0.35rem';
                resetBtn.textContent = 'Tampilkan Semua FAQ';
                resetBtn.addEventListener('click', function () {
                    state.selectedFaqCategory = '';
                    state.createCategory = 'Umum';
                    if (els.faqSearch) {
                        els.faqSearch.value = '';
                    }
                    syncSearchClearButton();
                    renderFaqCategories();
                    renderCreateTopics();
                    loadFaqs();
                });
                empty.appendChild(resetBtn);
            }

            els.faqTrack.appendChild(empty);
            updateCarouselIndicators();
            return;
        }

        const slides = [];
        for (let i = 0; i < state.faqs.length; i += FAQ_PER_SLIDE) {
            slides.push(state.faqs.slice(i, i + FAQ_PER_SLIDE));
        }

        state.totalFaqSlides = slides.length;
        state.currentFaqSlide = Math.min(state.currentFaqSlide, Math.max(0, slides.length - 1));

        slides.forEach(function (group, slideIdx) {
            const slideEl = document.createElement('div');
            slideEl.className = 'hc-stu-faq-slide';
            slideEl.setAttribute('data-slide-index', String(slideIdx));

            group.forEach(function (faq) {
                slideEl.appendChild(createFaqItemNode(faq));
            });

            els.faqTrack.appendChild(slideEl);

            if (els.faqDots && slides.length > 1) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'hc-stu-dot' + (slideIdx === state.currentFaqSlide ? ' is-active' : '');
                dot.setAttribute('aria-label', 'Lihat halaman FAQ ' + (slideIdx + 1));
                dot.addEventListener('click', function () {
                    goToFaqSlide(slideIdx);
                });
                els.faqDots.appendChild(dot);
            }
        });

        els.faqTrack.scrollLeft = 0;
        updateCarouselIndicators();
    }

    function syncSearchClearButton() {
        if (!els.faqSearchClear || !els.faqSearch) {
            return;
        }
        els.faqSearchClear.classList.toggle('hc-stu-hidden', els.faqSearch.value.trim() === '');
    }

    async function loadFaqs() {
        try {
            const params = new URLSearchParams();
            params.set('limit', '100');
            const q = els.faqSearch ? els.faqSearch.value.trim() : '';
            if (q !== '') {
                params.set('q', q);
            }
            if (state.selectedFaqCategory !== '') {
                params.set('category', state.selectedFaqCategory);
            }

            const payload = await requestJson(endpoints.faqs_index + '?' + params.toString(), { method: 'GET' });
            state.faqs = Array.isArray(payload.data) ? payload.data : [];

            if (payload.meta && Array.isArray(payload.meta.categories)) {
                state.faqCategories = payload.meta.categories;
                renderFaqCategories();
                renderCreateTopics();
            }

            renderFaqs();
        } catch (err) {
            showFeedback(err.message || 'Gagal memuat daftar FAQ.', 'error');
        }
    }

    async function toggleFaqItem(faqId) {
        if (state.expandedFaqIds.has(faqId)) {
            state.expandedFaqIds.delete(faqId);
            updateFaqCardStateInPlace(faqId);
            return;
        }

        state.expandedFaqIds.add(faqId);
        updateFaqCardStateInPlace(faqId);

        if (state.faqAnswers[faqId] !== undefined) {
            return;
        }

        try {
            const url = replaceTemplateId(endpoints.faq_show_template, '__FAQ_ID__', faqId);
            const payload = await requestJson(url, { method: 'GET' });
            state.faqAnswers[faqId] = (payload.data && payload.data.answer)
                ? payload.data.answer
                : 'Jawaban belum tersedia.';
            updateFaqCardStateInPlace(faqId);
        } catch (err) {
            state.faqAnswers[faqId] = err.message || 'Gagal memuat jawaban FAQ.';
            updateFaqCardStateInPlace(faqId);
        }
    }

    function openFaqPage() {
        state.isSupportOpen = false;
        state.isSupportPanelInView = false;
        state.isFaqPageOpen = true;
        renderSupportMode();
        window.scrollTo(0, 0);
    }

    function createTicketItemButton(ticket, origin) {
        const unreadCount = Number(ticket.unread_messages_count || 0);
        const hasNewReply = unreadCount > 0;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'hc-stu-ticket-item'
            + (ticket.id === state.selectedTicketId ? ' is-active' : '')
            + (hasNewReply ? ' is-has-reply' : '');
        btn.setAttribute('data-ticket-id', String(ticket.id));

        const top = document.createElement('div');
        top.className = 'hc-stu-ticket-top';

        const ident = document.createElement('div');
        ident.className = 'hc-stu-ticket-ident';

        const num = document.createElement('span');
        num.className = 'hc-stu-ticket-number hc-stu-mono';
        num.textContent = ticket.ticket_number || '-';
        ident.appendChild(num);

        if (ticket.category) {
            ident.appendChild(createBadge(ticket.category, 'hc-stu-badge-neutral'));
        }

        const topBadges = document.createElement('div');
        topBadges.className = 'hc-stu-ticket-top-badges';

        if (unreadCount > 0) {
            const unreadBadge = document.createElement('span');
            unreadBadge.className = 'hc-stu-ticket-unread-badge';
            unreadBadge.textContent = String(unreadCount);
            unreadBadge.setAttribute('aria-label', String(unreadCount) + ' pesan masuk belum dibaca');
            topBadges.appendChild(unreadBadge);
        }

        const statusBadge = createBadge(
            STATUS_LABELS[ticket.status] || ticket.status,
            STATUS_BADGE_CLASS[ticket.status] || 'hc-stu-badge-neutral'
        );
        topBadges.appendChild(statusBadge);

        top.appendChild(ident);
        top.appendChild(topBadges);
        btn.appendChild(top);

        const subj = document.createElement('div');
        subj.className = 'hc-stu-ticket-subject';
        subj.textContent = ticket.subject || '-';
        btn.appendChild(subj);

        const lastMsg = ticket.last_message || state.ticketLastMessageCache[ticket.id] || null;
        const snippet = document.createElement('div');
        snippet.className = 'hc-stu-ticket-snippet';
        if (lastMsg && lastMsg.is_deleted) {
            snippet.textContent = 'Pesan telah dihapus';
        } else if (lastMsg && lastMsg.message) {
            const prefix = lastMsg.sender_type === 'cs'
                ? ((lastMsg.sender_name || 'CS') + ': ')
                : (lastMsg.sender_type === 'system' ? 'Sistem: ' : 'Anda: ');
            snippet.textContent = prefix + lastMsg.message;
        } else if (lastMsg && lastMsg.attachment) {
            const prefixAtt = lastMsg.sender_type === 'cs'
                ? ((lastMsg.sender_name || 'CS') + ': ')
                : (lastMsg.sender_type === 'system' ? 'Sistem: ' : 'Anda: ');
            snippet.textContent = prefixAtt + 'Mengirim foto';
        } else if (ticket.assigned_cs && ticket.assigned_cs.name) {
            snippet.textContent = 'Ditangani oleh ' + ticket.assigned_cs.name;
        } else {
            snippet.textContent = 'Menunggu penugasan Customer Service.';
        }
        btn.appendChild(snippet);

        const meta = document.createElement('div');
        meta.className = 'hc-stu-ticket-meta';

        const metaLeft = document.createElement('div');
        metaLeft.className = 'hc-stu-ticket-meta-left';
        const leftParts = [];
        if (ticket.messages_count !== null && ticket.messages_count !== undefined) {
            leftParts.push(String(ticket.messages_count) + ' pesan');
        }
        if (lastMsg && ticket.assigned_cs && ticket.assigned_cs.name) {
            leftParts.push('CS: ' + ticket.assigned_cs.name);
        }
        metaLeft.textContent = leftParts.join(' \u2022 ') || 'Percakapan';

        const metaRight = document.createElement('div');
        metaRight.className = 'hc-stu-ticket-meta-right';
        const timeSpan = document.createElement('span');
        timeSpan.textContent = formatBubbleTime(ticket.last_message_at || ticket.updated_at || ticket.created_at) || '-';
        metaRight.appendChild(timeSpan);
        metaRight.appendChild(createSvgIcon(['m9 18 6-6-6-6'], 14));

        meta.appendChild(metaLeft);
        meta.appendChild(metaRight);
        btn.appendChild(meta);

        btn.addEventListener('click', function () {
            state.lastChatOrigin = origin;
            openTicketChat(ticket.id, false);
        });

        return btn;
    }

    function renderActiveTicketList() {
        if (!els.activeList) {
            return;
        }
        els.activeList.textContent = '';

        const activeTickets = getActiveTickets();
        activeTickets.forEach(function (ticket) {
            els.activeList.appendChild(createTicketItemButton(ticket, 'home'));
        });
    }

    /* ── TICKETS & SHADCN CHAT BUBBLES ────────────────────────────────── */
    function renderTicketList() {
        renderActiveTicketList();
        syncHomeActiveAndFaqVisibility();

        if (!els.ticketList) {
            return;
        }
        els.ticketList.textContent = '';

        const q = els.ticketSearch ? els.ticketSearch.value.trim().toLowerCase() : '';
        const closedTickets = getClosedTickets();
        const filteredClosed = q === ''
            ? closedTickets
            : closedTickets.filter(function (ticket) {
                const hay = [
                    ticket.ticket_number || '',
                    ticket.subject || '',
                    ticket.category || '',
                ].join(' ').toLowerCase();
                return hay.includes(q);
            });

        if (!filteredClosed.length) {
            const empty = document.createElement('div');
            empty.className = 'hc-stu-empty';

            const iconWrap = document.createElement('div');
            iconWrap.className = 'hc-stu-empty-icon';
            iconWrap.appendChild(createSvgIcon(
                q !== ''
                    ? [{ tag: 'circle', attrs: { cx: 11, cy: 11, r: 8 } }, 'm21 21-4.3-4.3']
                    : ['M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'],
                20
            ));
            empty.appendChild(iconWrap);

            const title = document.createElement('div');
            title.className = 'hc-stu-empty-title';
            title.textContent = q !== '' ? 'Tidak ada riwayat yang cocok' : 'Belum ada riwayat bantuan';
            empty.appendChild(title);

            const hint = document.createElement('div');
            hint.className = 'hc-stu-empty-desc';
            hint.textContent = q !== ''
                ? 'Coba ubah kata kunci pencarian untuk melihat tiket yang sudah ditutup.'
                : 'Percakapan bantuan yang telah ditutup akan tampil di sini.';
            empty.appendChild(hint);

            if (q !== '') {
                const resetBtn = document.createElement('button');
                resetBtn.type = 'button';
                resetBtn.className = 'hc-stu-btn hc-stu-btn-ghost hc-stu-btn-sm';
                resetBtn.style.marginTop = '0.35rem';
                resetBtn.textContent = 'Reset Pencarian';
                resetBtn.addEventListener('click', function () {
                    if (els.ticketSearch) els.ticketSearch.value = '';
                    renderTicketList();
                });
                empty.appendChild(resetBtn);
            }

            els.ticketList.appendChild(empty);
            return;
        }

        filteredClosed.forEach(function (ticket) {
            els.ticketList.appendChild(createTicketItemButton(ticket, 'history'));
        });
    }

    async function loadTickets(preserveSelection, options) {
        const opts = Object.assign({ silent: false }, options || {});
        try {
            const params = new URLSearchParams();
            params.set('limit', '50');

            const payload = await requestJson(endpoints.tickets_index + '?' + params.toString(), { method: 'GET' });
            state.tickets = Array.isArray(payload.data) ? payload.data : [];
            if (isPublicMode && state.tickets.length > 0) {
                state.tickets.forEach(function (item) {
                    if (item && item.id && item.access_token) {
                        saveAnonTicketRef(item.id, item.access_token);
                    }
                });
            }
            state.hasActiveTicketsHint = getActiveTickets().length > 0;

            updateTicketCountBadges();

            if (preserveSelection && state.selectedTicketId && state.supportMode === 'chat') {
                const stillThere = state.tickets.some(function (t) {
                    return t.id === state.selectedTicketId;
                });
                if (!stillThere) {
                    state.selectedDetail = null;
                    state.selectedTicketId = null;
                    closeSupportPanel();
                }
            }

            renderTicketList();
        } catch (err) {
            if (!opts.silent) {
                showPanelFeedback(err.message || 'Gagal memuat riwayat tiket.', 'error');
            }
        }
    }

    function isSafeAttachmentUrl(path) {
        if (!path || typeof path !== 'string') {
            return '';
        }
        const trimmed = path.trim();
        if (trimmed.startsWith('https://') || trimmed.startsWith('http://') || trimmed.startsWith('/')) {
            return trimmed;
        }
        return '';
    }

    function renderAttachmentNode(attachment) {
        if (!attachment || (!attachment.path && !attachment.name)) {
            return null;
        }
        const safeUrl = isSafeAttachmentUrl(attachment.path);
        const container = document.createElement(safeUrl ? 'a' : 'div');
        container.className = 'hc-stu-msg-attachment';
        if (safeUrl) {
            container.href = safeUrl;
            container.target = '_blank';
            container.rel = 'noopener noreferrer';
        }

        container.appendChild(createSvgIcon([
            'm21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48',
        ], 15));

        const meta = document.createElement('div');
        meta.className = 'hc-stu-msg-attachment-meta';

        const nameEl = document.createElement('span');
        nameEl.className = 'hc-stu-msg-attachment-name';
        nameEl.textContent = attachment.name || 'Lampiran';
        meta.appendChild(nameEl);

        const sizeText = formatFileSize(attachment.size);
        if (sizeText) {
            const sizeEl = document.createElement('span');
            sizeEl.className = 'hc-stu-msg-attachment-size';
            sizeEl.textContent = sizeText;
            meta.appendChild(sizeEl);
        }

        container.appendChild(meta);
        return container;
    }

    function renderDeliveryStatusMeta(msg) {
        const wrap = document.createElement('span');
        const isFailed = msg.delivery_status === 'failed';
        wrap.className = 'hc-stu-msg-status' + (isFailed ? ' is-failed' : '');

        if (msg.read_at) {
            wrap.appendChild(createSvgIcon([
                'M18 6 7 17l-5-5',
                'm22 10-7.5 7.5L13 16',
            ], 12));
            wrap.appendChild(document.createTextNode('Dibaca'));
        } else if (isFailed) {
            wrap.appendChild(createSvgIcon([
                { tag: 'circle', attrs: { cx: 12, cy: 12, r: 10 } },
                'M12 8v4',
                'M12 16h.01',
            ], 12));
            wrap.appendChild(document.createTextNode('Gagal'));
        } else if (msg.delivery_status === 'pending') {
            wrap.appendChild(createSvgIcon([
                { tag: 'circle', attrs: { cx: 12, cy: 12, r: 10 } },
                'M12 6v6l4 2',
            ], 12));
            wrap.appendChild(document.createTextNode('Mengirim'));
        } else {
            wrap.appendChild(createSvgIcon([
                'M20 6 9 17l-5-5',
            ], 12));
            wrap.appendChild(document.createTextNode('Terkirim'));
        }

        return wrap;
    }

    function buildChatFingerprint(ticket, messages) {
        const msgSig = messages.map(function (m) {
            return [
                m.id,
                m.delivery_status || '',
                m.read_at || '',
                m.message || '',
                m.is_edited ? '1' : '0',
                m.is_deleted ? '1' : '0',
                m.attachment ? (m.attachment.url || '') : '',
            ].join(':');
        }).join('|');
        return [
            ticket.id,
            ticket.status,
            ticket.assigned_cs ? ticket.assigned_cs.id : '',
            ticket.assigned_cs ? ticket.assigned_cs.name : '',
            ticket.last_message_at || '',
            msgSig,
        ].join('::');
    }

    function deduplicateMessages(list) {
        if (!Array.isArray(list)) {
            return [];
        }
        const seen = new Set();
        return list.filter(function (msg) {
            if (!msg || msg.id === null || msg.id === undefined) {
                return true;
            }
            const key = String(msg.id);
            if (seen.has(key)) {
                return false;
            }
            seen.add(key);
            return true;
        });
    }

    function renderChatDetail() {
        const detail = state.selectedDetail;
        if (!detail || !detail.ticket) {
            return;
        }

        const ticket = detail.ticket;
        const messages = deduplicateMessages(detail.messages);

        els.chatNumber.textContent = ticket.ticket_number || '-';
        els.chatCategory.textContent = ticket.category || 'Umum';
        els.chatStatusBadge.className = 'hc-stu-badge ' + (STATUS_BADGE_CLASS[ticket.status] || 'hc-stu-badge-neutral');
        els.chatStatusBadge.textContent = STATUS_LABELS[ticket.status] || ticket.status;
        els.chatSubject.textContent = ticket.subject || '-';
        els.chatCsInfo.textContent = ticket.assigned_cs
            ? ('Ditangani oleh: ' + ticket.assigned_cs.name)
            : 'Menunggu penugasan CS';
        els.chatTimeInfo.textContent = 'Aktivitas: ' + formatDateTime(ticket.last_message_at || ticket.updated_at || ticket.created_at);

        if (els.resolvedNotice) {
            els.resolvedNotice.classList.toggle('hc-stu-hidden', ticket.status !== 'resolved');
        }

        const nextFingerprint = buildChatFingerprint(ticket, messages);
        if (nextFingerprint !== state.renderedChatFingerprint) {
            const prevCount = state.renderedMessageCount;
            const prevScrollTop = els.chatThread.scrollTop;
            const wasNearBottom = (els.chatThread.scrollHeight - els.chatThread.scrollTop - els.chatThread.clientHeight) < 84;

            els.chatThread.textContent = '';

            messages.forEach(function (msg) {
                const row = document.createElement('div');
                const senderClass = msg.sender_type === 'student'
                    ? 'is-student'
                    : (msg.sender_type === 'system' ? 'is-system' : 'is-cs');
                row.className = 'hc-stu-msg-row ' + senderClass;

                if (msg.sender_type === 'system') {
                    const sysBubble = document.createElement('div');
                    sysBubble.className = 'hc-stu-msg-bubble';
                    const sysTime = formatBubbleTime(msg.sent_at || msg.created_at);
                    sysBubble.textContent = (msg.message || '') + (sysTime ? (' (' + sysTime + ')') : '');
                    row.appendChild(sysBubble);
                    els.chatThread.appendChild(row);
                    return;
                }

                const bubbleWrap = document.createElement('div');
                bubbleWrap.className = 'hc-stu-bubble-group';

                const bubble = document.createElement('div');
                bubble.className = 'hc-stu-msg-bubble' + (msg.is_deleted ? ' is-deleted' : '');

                if (msg.is_deleted) {
                    const deletedNote = document.createElement('p');
                    deletedNote.className = 'hc-msg-deleted-note';
                    deletedNote.textContent = 'Pesan telah dihapus';
                    bubble.appendChild(deletedNote);
                } else {
                    const textContent = String(msg.message || '');
                    if (textContent !== '') {
                        const textP = document.createElement('p');
                        textP.className = 'hc-stu-msg-text';
                        if (window.HelpCenterLinkRenderer && typeof window.HelpCenterLinkRenderer.renderMessageText === 'function') {
                            window.HelpCenterLinkRenderer.renderMessageText(textP, textContent, {
                                context: 'student',
                                internalUrls: Object.values(endpoints || {}),
                            });
                        } else {
                            textP.textContent = textContent;
                        }
                        bubble.appendChild(textP);
                    }

                    if (msg.attachment) {
                        const isImageAtt = msg.attachment.url
                            && (!msg.attachment.mime || String(msg.attachment.mime).indexOf('image/') === 0);
                        const attachmentEl = isImageAtt && window.HelpCenterMedia && typeof window.HelpCenterMedia.createPhotoBubbleElement === 'function'
                            ? window.HelpCenterMedia.createPhotoBubbleElement(msg.attachment)
                            : renderAttachmentNode(msg.attachment);
                        if (attachmentEl) {
                            bubble.appendChild(attachmentEl);
                        }
                    }
                }

                bubbleWrap.appendChild(bubble);

                if (
                    !msg.is_deleted
                    && msg.can_delete
                    && window.HelpCenterMedia
                    && typeof window.HelpCenterMedia.createMessageActionControls === 'function'
                ) {
                    const actionsEl = window.HelpCenterMedia.createMessageActionControls(msg, {
                        onDelete: handleStudentDeleteMessage,
                    });
                    if (actionsEl) {
                        bubbleWrap.appendChild(actionsEl);
                    }
                }

                row.appendChild(bubbleWrap);

                const meta = document.createElement('div');
                meta.className = 'hc-stu-msg-meta';

                if (msg.sender_type === 'cs') {
                    meta.appendChild(createBadge('CS', 'hc-stu-badge-cs'));
                    const csName = document.createElement('span');
                    csName.textContent = msg.sender_name || 'Customer Service';
                    meta.appendChild(csName);
                } else {
                    const selfName = document.createElement('span');
                    selfName.textContent = 'Anda';
                    meta.appendChild(selfName);
                }

                if (msg.is_edited && !msg.is_deleted) {
                    const editedSpan = document.createElement('span');
                    editedSpan.className = 'hc-msg-edited-tag';
                    editedSpan.textContent = 'Diedit';
                    if (msg.edited_at) {
                        editedSpan.title = 'Diedit pada ' + formatDateTime(msg.edited_at);
                    }
                    meta.appendChild(editedSpan);
                }

                const timeText = formatBubbleTime(msg.sent_at || msg.created_at);
                if (timeText) {
                    const dot = document.createElement('span');
                    dot.setAttribute('aria-hidden', 'true');
                    dot.textContent = '\u2022';
                    meta.appendChild(dot);

                    const timeSpan = document.createElement('span');
                    timeSpan.textContent = timeText;
                    timeSpan.title = formatDateTime(msg.sent_at || msg.created_at);
                    meta.appendChild(timeSpan);
                }

                if (msg.sender_type === 'student') {
                    const dot2 = document.createElement('span');
                    dot2.setAttribute('aria-hidden', 'true');
                    dot2.textContent = '\u2022';
                    meta.appendChild(dot2);
                    meta.appendChild(renderDeliveryStatusMeta(msg));
                }

                row.appendChild(meta);
                els.chatThread.appendChild(row);
            });

            state.renderedChatFingerprint = nextFingerprint;
            state.renderedMessageCount = messages.length;

            const shouldAutoScroll = state.forceNextScrollToBottom
                || prevCount === 0
                || (messages.length > prevCount && wasNearBottom);

            state.forceNextScrollToBottom = false;

            if (shouldAutoScroll) {
                els.chatThread.scrollTop = els.chatThread.scrollHeight;
                if (els.newMsgBtn) {
                    els.newMsgBtn.classList.add('hc-stu-hidden');
                }
            } else {
                els.chatThread.scrollTop = prevScrollTop;
                if (messages.length > prevCount && els.newMsgBtn) {
                    els.newMsgBtn.classList.remove('hc-stu-hidden');
                }
            }
        } else {
            state.forceNextScrollToBottom = false;
        }

        if (ticket.status === 'closed') {
            els.chatComposerWrap.classList.add('hc-stu-hidden');
            els.chatClosedNotice.classList.remove('hc-stu-hidden');
            els.chatReplyInput.disabled = true;
            els.chatReplySubmit.disabled = true;
        } else {
            els.chatComposerWrap.classList.remove('hc-stu-hidden');
            els.chatClosedNotice.classList.add('hc-stu-hidden');
            els.chatReplyInput.disabled = false;
            els.chatReplySubmit.disabled = state.isSubmittingReply;
        }

        syncChatPolling();
    }

    async function openTicketChat(ticketId, isBackgroundPoll) {
        const ticketSwitched = state.selectedTicketId !== ticketId;
        state.selectedTicketId = ticketId;
        state.isSupportOpen = true;
        state.supportMode = 'chat';

        if (!isBackgroundPoll) {
            if (ticketSwitched || !state.selectedDetail) {
                clearPendingPhoto();
                state.selectedDetail = null;
                state.renderedChatFingerprint = '';
                state.renderedMessageCount = 0;
                if (els.chatThread) {
                    els.chatThread.textContent = '';
                }
            }
            state.forceNextScrollToBottom = true;
            setFieldError(els.replyError, '');
            if (els.newMsgBtn) {
                els.newMsgBtn.classList.add('hc-stu-hidden');
            }
            renderSupportMode();
            renderTicketList();
        }

        const requestSeq = ++state.activeTicketRequestSeq;

        try {
            const url = replaceTemplateId(endpoints.ticket_show_template, '__TICKET_ID__', ticketId);
            const payload = await requestJson(url, { method: 'GET' });

            if (requestSeq !== state.activeTicketRequestSeq || state.selectedTicketId !== ticketId) {
                return;
            }

            state.selectedDetail = payload.data;

            if (payload.data && Array.isArray(payload.data.messages) && payload.data.messages.length > 0) {
                state.ticketLastMessageCache[ticketId] = payload.data.messages[payload.data.messages.length - 1];
            }

            if (payload.data && payload.data.ticket) {
                const updatedTicket = Object.assign({}, payload.data.ticket, { unread_messages_count: 0 });
                state.lastChatOrigin = updatedTicket.status === 'closed'
                    ? (state.lastChatOrigin === 'history' ? 'history' : 'history')
                    : (state.lastChatOrigin === 'history' ? 'history' : 'home');
                if (els.chatBackLabel) {
                    els.chatBackLabel.textContent = state.lastChatOrigin === 'history' ? 'Riwayat Bantuan' : 'Pusat Bantuan';
                }
                const exists = state.tickets.some(function (item) {
                    return item.id === updatedTicket.id;
                });
                if (exists) {
                    state.tickets = state.tickets.map(function (item) {
                        return item.id === updatedTicket.id ? Object.assign({}, item, updatedTicket) : item;
                    });
                } else {
                    state.tickets = [updatedTicket].concat(state.tickets);
                    updateTicketCountBadges();
                }
                renderTicketList();
            }

            if (typeof window.webpklSyncHelpNotifications === 'function') {
                window.webpklSyncHelpNotifications();
            }

            renderChatDetail();

            if (!isBackgroundPoll && endpoints.ticket_page_template && window.history && window.history.replaceState) {
                const targetPageUrl = replaceTemplateId(endpoints.ticket_page_template, '__TICKET_ID__', ticketId);
                window.history.replaceState({}, '', targetPageUrl);
            }
        } catch (err) {
            if (!isBackgroundPoll) {
                if (isPublicMode && (err.status === 403 || err.status === 404)) {
                    removeAnonTicketRef(ticketId);
                    await loadTickets(false, { silent: true });
                }
                showPanelFeedback(err.message || 'Gagal membuka detail percakapan tiket.', 'error');
                state.selectedDetail = null;
                state.renderedChatFingerprint = '';
                state.renderedMessageCount = 0;
                state.supportMode = 'tickets';
                renderSupportMode();
            }
        }
    }

    function shouldPollChat() {
        const ticketClosed = state.selectedDetail
            && state.selectedDetail.ticket
            && state.selectedDetail.ticket.status === 'closed';

        return state.isSupportOpen === true
            && state.supportMode === 'chat'
            && Boolean(state.selectedTicketId)
            && !ticketClosed
            && !document.hidden;
    }

    function stopChatPolling() {
        if (state.pollTimerId !== null) {
            clearInterval(state.pollTimerId);
            state.pollTimerId = null;
        }
        if (els.chatPollingInfo) {
            els.chatPollingInfo.classList.add('hc-stu-hidden');
        }
    }

    function shouldPollTicketList() {
        return !document.hidden
            && !shouldPollChat()
            && Boolean(endpoints.tickets_index);
    }

    function stopTicketListPolling() {
        if (state.listPollTimerId !== null) {
            clearInterval(state.listPollTimerId);
            state.listPollTimerId = null;
        }
    }

    function syncTicketListPolling() {
        if (!shouldPollTicketList()) {
            stopTicketListPolling();
            return;
        }
        if (state.listPollTimerId !== null) {
            return;
        }
        state.listPollTimerId = setInterval(async function () {
            if (!shouldPollTicketList() || state.isListPollingInFlight || state.isSubmittingTicket) {
                if (!shouldPollTicketList()) {
                    stopTicketListPolling();
                }
                return;
            }
            state.isListPollingInFlight = true;
            try {
                await loadTickets(true, { silent: true });
            } finally {
                state.isListPollingInFlight = false;
            }
        }, LIST_POLL_INTERVAL_MS);
    }

    function syncChatPolling() {
        if (!shouldPollChat()) {
            stopChatPolling();
            syncTicketListPolling();
            return;
        }

        stopTicketListPolling();
        if (els.chatPollingInfo) {
            els.chatPollingInfo.classList.remove('hc-stu-hidden');
        }

        if (state.pollTimerId !== null) {
            return;
        }

        state.pollTimerId = setInterval(async function () {
            if (!shouldPollChat() || state.isPollingInFlight || state.isSubmittingReply) {
                if (!shouldPollChat()) {
                    stopChatPolling();
                    syncTicketListPolling();
                }
                return;
            }
            state.isPollingInFlight = true;
            try {
                await openTicketChat(state.selectedTicketId, true);
            } finally {
                state.isPollingInFlight = false;
            }
        }, POLL_INTERVAL_MS);
    }

    function applyServerValidationErrors(err) {
        const errs = err && err.payload && err.payload.errors ? err.payload.errors : null;
        if (!errs || typeof errs !== 'object') {
            return false;
        }
        let mapped = false;
        if (Array.isArray(errs.subject) && errs.subject.length) {
            setFieldError(els.subjectError, errs.subject[0]);
            mapped = true;
        }
        if (Array.isArray(errs.message) && errs.message.length) {
            setFieldError(els.messageError, errs.message[0]);
            mapped = true;
        }
        return mapped;
    }

    async function handleCreateTicketSubmit(event) {
        event.preventDefault();
        if (state.isSubmittingTicket) {
            return;
        }

        clearCreateFieldErrors();
        showPanelFeedback('', 'info');

        const category = String(state.createCategory || state.selectedFaqCategory || 'Umum').trim() || 'Umum';
        const subject = els.createSubject ? els.createSubject.value.trim() : '';
        const message = els.createMessage ? els.createMessage.value.trim() : '';

        let valid = true;
        if (subject.length < 3) {
            setFieldError(els.subjectError, 'Subject wajib diisi minimal 3 karakter.');
            valid = false;
        }
        if (!message) {
            setFieldError(els.messageError, 'Pesan konsultasi wajib diisi.');
            valid = false;
        }

        if (!valid) {
            return;
        }

        state.isSubmittingTicket = true;
        if (els.createSubmit) els.createSubmit.disabled = true;
        if (els.createSubmitLabel) els.createSubmitLabel.textContent = 'Mengirim...';

        try {
            const anonSessionId = isPublicMode ? ensureAnonSessionId() : '';
            const payload = await requestJson(endpoints.tickets_store, {
                method: 'POST',
                headers: anonSessionId ? { 'X-Help-Anonymous-Session': anonSessionId } : {},
                body: JSON.stringify({
                    category: category,
                    subject: subject,
                    message: message,
                }),
            });

            if (els.createForm) {
                els.createForm.reset();
            }
            if (els.createCharCount) {
                els.createCharCount.textContent = '0 / 4000';
            }
            showPanelFeedback(payload.message || 'Tiket berhasil dibuat.', 'success');

            const newTicket = payload.data && payload.data.ticket ? payload.data.ticket : null;
            const accessToken = payload.data && payload.data.access_token ? payload.data.access_token : '';
            const returnedSessionId = payload.meta && payload.meta.anonymous_session_id ? payload.meta.anonymous_session_id : anonSessionId;
            if (isPublicMode && newTicket && accessToken) {
                saveAnonTicketRef(newTicket.id, accessToken, returnedSessionId);
            }
            if (newTicket) {
                state.tickets = [newTicket].concat(state.tickets.filter(function (t) {
                    return t.id !== newTicket.id;
                }));
                updateTicketCountBadges();
                await openTicketChat(newTicket.id, false);
            } else {
                await loadTickets(false);
                openSupportPanel('tickets', { scroll: false });
            }
        } catch (err) {
            applyServerValidationErrors(err);
            showPanelFeedback(err.message || 'Gagal mengirim tiket baru.', 'error');
        } finally {
            state.isSubmittingTicket = false;
            if (els.createSubmit) els.createSubmit.disabled = false;
            if (els.createSubmitLabel) els.createSubmitLabel.textContent = 'Kirim Tiket';
        }
    }

    async function handleStudentDeleteMessage(msg) {
        if (!msg || !msg.id || !state.selectedTicketId || !endpoints.ticket_message_delete_template) {
            return;
        }
        if (!window.confirm('Hapus pesan ini? Pesan yang dihapus tidak dapat dikembalikan.')) {
            return;
        }

        setFieldError(els.replyError, '');
        try {
            let url = replaceTemplateId(endpoints.ticket_message_delete_template, '__TICKET_ID__', state.selectedTicketId);
            url = replaceTemplateId(url, '__MESSAGE_ID__', msg.id);
            await requestJson(url, { method: 'DELETE' });
            await Promise.all([
                openTicketChat(state.selectedTicketId, false),
                loadTickets(true, { silent: true }),
            ]);
        } catch (err) {
            setFieldError(els.replyError, (err && err.message) ? err.message : 'Gagal menghapus pesan.');
        }
    }

    async function handleStudentReplySubmit(event) {
        event.preventDefault();
        if (!state.selectedTicketId || state.isSubmittingReply || state.isCompressingPhoto) {
            return;
        }

        setFieldError(els.replyError, '');
        const ticket = state.selectedDetail ? state.selectedDetail.ticket : null;
        if (ticket && ticket.status === 'closed') {
            showPanelFeedback('Tiket yang sudah ditutup tidak dapat menerima pesan baru.', 'error');
            return;
        }

        const text = els.chatReplyInput ? els.chatReplyInput.value.trim() : '';
        const hasPhoto = Boolean(state.pendingPhoto && state.pendingPhoto.file);
        if (text === '' && !hasPhoto) {
            setFieldError(els.replyError, 'Tulis pesan atau pilih foto terlebih dahulu.');
            return;
        }

        state.isSubmittingReply = true;
        if (els.chatReplySubmit) els.chatReplySubmit.disabled = true;

        try {
            const url = replaceTemplateId(endpoints.ticket_message_template, '__TICKET_ID__', state.selectedTicketId);
            let requestOpts;
            if (hasPhoto) {
                const formData = new FormData();
                formData.append('photo', state.pendingPhoto.file, state.pendingPhoto.fileName || 'foto.jpg');
                if (text !== '') {
                    formData.append('message', text);
                }
                requestOpts = { method: 'POST', body: formData };
            } else {
                requestOpts = { method: 'POST', body: JSON.stringify({ message: text }) };
            }

            await requestJson(url, requestOpts);
            if (els.chatReplyInput) {
                els.chatReplyInput.value = '';
            }
            clearPendingPhoto();
            autoResizeReplyTextarea();
            showPanelFeedback('', 'info');
            state.forceNextScrollToBottom = true;
            await Promise.all([
                openTicketChat(state.selectedTicketId, false),
                loadTickets(true, { silent: true }),
            ]);
        } catch (err) {
            setFieldError(els.replyError, err.message || 'Gagal mengirim pesan.');
        } finally {
            state.isSubmittingReply = false;
            renderChatDetail();
        }
    }

    /* ── EVENT LISTENERS & VIEWPORT OBSERVERS ─────────────────────────── */
    if (els.navBackBtn) {
        els.navBackBtn.addEventListener('click', handleNavbarBack);
    }

    if (els.floatCtaBtn) {
        els.floatCtaBtn.addEventListener('click', function () {
            openSupportPanel('create', { scroll: true, focusSubject: true });
        });
    }

    if (els.historyToggleBtn) {
        els.historyToggleBtn.addEventListener('click', function () {
            openSupportPanel('tickets', { scroll: true });
        });
    }

    if (els.anonClearBtn && isPublicMode) {
        els.anonClearBtn.addEventListener('click', async function () {
            if (!window.confirm('Hapus daftar riwayat percakapan bantuan dari browser ini?')) {
                return;
            }
            try {
                if (endpoints.session_clear) {
                    await requestJson(endpoints.session_clear, { method: 'POST', body: '{}' });
                }
            } catch (e) {
                // Tetap bersihkan storage lokal saat pengunjung memilih menghapus riwayat
            }
            try {
                window.localStorage.removeItem(ANON_STORAGE_KEY);
            } catch (e) {}
            state.tickets = [];
            state.selectedTicketId = null;
            state.selectedDetail = null;
            state.hasActiveTicketsHint = false;
            state.renderedChatFingerprint = '';
            state.renderedMessageCount = 0;
            updateTicketCountBadges();
            renderTicketList();
            closeSupportPanel();
            showFeedback('Riwayat percakapan pada browser ini telah dihapus.', 'info');
        });
    }

    if (els.openFaqBtn) {
        els.openFaqBtn.addEventListener('click', openFaqPage);
    }

    if (els.supportCloseBtn) {
        els.supportCloseBtn.addEventListener('click', closeSupportPanel);
    }

    if (els.createCancelBtn) {
        els.createCancelBtn.addEventListener('click', closeSupportPanel);
    }

    if (els.modeCreateBtn) {
        els.modeCreateBtn.addEventListener('click', function () {
            openSupportPanel('create', { scroll: false, focusSubject: false });
        });
    }

    if (els.modeTicketsBtn) {
        els.modeTicketsBtn.addEventListener('click', function () {
            openSupportPanel('tickets', { scroll: false });
        });
    }

    if (els.chatClosedNewBtn) {
        els.chatClosedNewBtn.addEventListener('click', function () {
            openSupportPanel('create', { scroll: false, focusSubject: true });
        });
    }

    if (els.faqPrevBtn) {
        els.faqPrevBtn.addEventListener('click', function () {
            goToFaqSlide(state.currentFaqSlide - 1);
        });
    }

    if (els.faqNextBtn) {
        els.faqNextBtn.addEventListener('click', function () {
            goToFaqSlide(state.currentFaqSlide + 1);
        });
    }

    if (els.faqTrack) {
        els.faqTrack.addEventListener('scroll', function () {
            clearTimeout(state.carouselScrollTimer);
            state.carouselScrollTimer = setTimeout(function () {
                const width = els.faqTrack.clientWidth;
                if (width > 0) {
                    const nextIdx = Math.round(els.faqTrack.scrollLeft / width);
                    if (nextIdx !== state.currentFaqSlide) {
                        state.currentFaqSlide = nextIdx;
                        updateCarouselIndicators();
                    }
                }
            }, 60);
        }, { passive: true });
    }

    if (els.faqSearch) {
        els.faqSearch.addEventListener('input', function () {
            syncSearchClearButton();
            clearTimeout(state.faqSearchTimer);
            state.currentFaqSlide = 0;
            state.faqSearchTimer = setTimeout(loadFaqs, 300);
        });
    }

    if (els.faqSearchClear && els.faqSearch) {
        els.faqSearchClear.addEventListener('click', function () {
            els.faqSearch.value = '';
            syncSearchClearButton();
            state.currentFaqSlide = 0;
            loadFaqs();
            els.faqSearch.focus();
        });
    }

    if (els.createSubject) {
        els.createSubject.addEventListener('input', function () {
            if (els.createSubject.value.trim().length >= 3) {
                setFieldError(els.subjectError, '');
            }
        });
    }

    if (els.createMessage) {
        els.createMessage.addEventListener('input', function () {
            if (els.createCharCount) {
                els.createCharCount.textContent = String(els.createMessage.value.length) + ' / 4000';
            }
            if (els.createMessage.value.trim().length > 0) {
                setFieldError(els.messageError, '');
            }
        });
    }

    if (els.createForm) {
        els.createForm.addEventListener('submit', handleCreateTicketSubmit);
    }

    if (els.ticketSearch) {
        els.ticketSearch.addEventListener('input', function () {
            clearTimeout(state.ticketSearchTimer);
            state.ticketSearchTimer = setTimeout(function () {
                renderTicketList();
            }, 150);
        });
    }

    if (els.ticketStatusFilter) {
        els.ticketStatusFilter.addEventListener('change', function () {
            renderTicketList();
        });
    }

    if (els.ticketRefreshBtn) {
        els.ticketRefreshBtn.addEventListener('click', function () {
            loadTickets(true);
        });
    }

    if (els.chatBackBtn) {
        els.chatBackBtn.addEventListener('click', handleChatBack);
    }

    if (els.chatThread) {
        els.chatThread.addEventListener('scroll', function () {
            const nearBottom = (els.chatThread.scrollHeight - els.chatThread.scrollTop - els.chatThread.clientHeight) < 84;
            if (nearBottom && els.newMsgBtn) {
                els.newMsgBtn.classList.add('hc-stu-hidden');
            }
        }, { passive: true });
    }

    if (els.newMsgBtn && els.chatThread) {
        els.newMsgBtn.addEventListener('click', function () {
            els.chatThread.scrollTo({
                top: els.chatThread.scrollHeight,
                behavior: 'smooth',
            });
            els.newMsgBtn.classList.add('hc-stu-hidden');
        });
    }

    if (els.chatReplyInput) {
        els.chatReplyInput.addEventListener('input', function () {
            autoResizeReplyTextarea();
            if (els.chatReplyInput.value.trim() !== '') {
                setFieldError(els.replyError, '');
            }
        });

        els.chatReplyInput.addEventListener('focus', function () {
            setTimeout(function () {
                syncVisualViewportHeight();
                if (els.chatThread) {
                    const nearBottom = (els.chatThread.scrollHeight - els.chatThread.scrollTop - els.chatThread.clientHeight) < 120;
                    if (nearBottom) {
                        els.chatThread.scrollTop = els.chatThread.scrollHeight;
                    }
                }
            }, 180);
        });

        els.chatReplyInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey && window.innerWidth >= 768) {
                event.preventDefault();
                if (els.chatReplyForm) {
                    els.chatReplyForm.requestSubmit();
                }
            }
        });
    }

    if (els.chatReplyForm) {
        els.chatReplyForm.addEventListener('submit', handleStudentReplySubmit);
    }

    if (els.photoBtn && els.photoInput) {
        els.photoBtn.addEventListener('click', function () {
            if (!state.isSubmittingReply && !state.isCompressingPhoto) {
                els.photoInput.click();
            }
        });
        els.photoInput.addEventListener('change', function () {
            const file = els.photoInput.files && els.photoInput.files[0];
            if (file) {
                handleStudentPhotoSelected(file);
            }
        });
    }

    if (els.photoClearBtn) {
        els.photoClearBtn.addEventListener('click', function () {
            clearPendingPhoto();
            setFieldError(els.replyError, '');
        });
    }

    if (els.supportPanel && 'IntersectionObserver' in window) {
        const panelObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                state.isSupportPanelInView = entry.isIntersecting;
                syncFloatingCtaVisibility();
            });
        }, { threshold: 0.08 });
        panelObserver.observe(els.supportPanel);
    }

    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', syncVisualViewportHeight, { passive: true });
        window.visualViewport.addEventListener('scroll', syncVisualViewportHeight, { passive: true });
    }

    window.addEventListener('resize', function () {
        syncVisualViewportHeight();
        if (els.faqTrack && state.totalFaqSlides > 1) {
            const width = els.faqTrack.clientWidth;
            if (width > 0) {
                els.faqTrack.scrollLeft = state.currentFaqSlide * width;
            }
        }
    }, { passive: true });

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            if (shouldPollChat()) {
                openTicketChat(state.selectedTicketId, true);
            } else if (endpoints.tickets_index) {
                loadTickets(true, { silent: true });
            }
        }
        syncChatPolling();
        syncTicketListPolling();
    });

    window.addEventListener('focus', function () {
        if (!document.hidden) {
            if (shouldPollChat()) {
                openTicketChat(state.selectedTicketId, true);
            } else if (endpoints.tickets_index) {
                loadTickets(true, { silent: true });
            }
        }
    });

    /* ── INITIALIZATION ───────────────────────────────────────────────── */
    syncVisualViewportHeight();
    autoResizeReplyTextarea();
    loadFaqs();

    if (config.initialTicketId) {
        loadTickets(true, { silent: true });
        openTicketChat(config.initialTicketId, false);
    } else {
        renderSupportMode();
        loadTickets(false, { silent: true });
        syncTicketListPolling();
    }
})();
