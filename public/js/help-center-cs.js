(function () {
    'use strict';

    const root = document.getElementById('hc-cs-app');
    const bootstrapEl = document.getElementById('hc-cs-bootstrap');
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
    const isRegisteredCs = config.isRegisteredCs !== undefined ? Boolean(config.isRegisteredCs) : true;
    const canManageAgents = Boolean(config.canManageAgents);
    const canMonitorTickets = Boolean(config.canMonitorTickets);
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    const urlQueryParams = new URLSearchParams(window.location.search || '');
    const initialRequestedTicketId = Number(urlQueryParams.get('ticket') || '0');
    const initialRequestedScope = String(urlQueryParams.get('scope') || '').trim();
    const initialScope = (!isRegisteredCs && canManageAgents)
        ? 'all'
        : ((initialRequestedScope === 'all' && canManageAgents && endpoints.hubin_all_tickets_index) ? 'all' : 'mine');

    const POLL_INTERVAL_MS = 3500;

    const state = {
        tickets: [],
        selectedTicketId: null,
        selectedDetail: null,
        renderedThreadFingerprint: '',
        renderedMessageCount: 0,
        forceNextScrollToBottom: false,
        activeTicketRequestSeq: 0,
        pollTimerId: null,
        isPollingInFlight: false,
        ticketScope: initialScope,
        telegram: config.telegram || {},
        managedAgents: [],
        agentsSummary: {},
        registeredRoles: [],
        candidates: [],
        selectedCandidate: null,
        modalTab: 'add',
        isLoadingList: false,
        listError: '',
        isLoadingAgents: false,
        isLoadingCandidates: false,
        isSubmittingReply: false,
        isCompressingPhoto: false,
        pendingPhoto: null,
        editingMessageId: null,
        editingDraft: '',
        isSavingEdit: false,
        isDeletingMessage: false,
        chatFeedbackTimer: null,
        isUpdatingStatus: false,
        isGeneratingCode: false,
        isDisconnectingTelegram: false,
        isSubmittingGrant: false,
        searchTimer: null,
        candidateSearchTimer: null,
    };

    const STATUS_LABELS = {
        open: 'Baru',
        waiting_cs: 'Menunggu CS',
        in_progress: 'Sedang Ditangani',
        waiting_student: 'Menunggu Siswa',
        resolved: 'Selesai',
        closed: 'Ditutup',
    };

    const STATUS_BADGE_CLASS = {
        open: 'hc-cs-badge-info',
        waiting_cs: 'hc-cs-badge-warning',
        in_progress: 'hc-cs-badge-info',
        waiting_student: 'hc-cs-badge-neutral',
        resolved: 'hc-cs-badge-success',
        closed: 'hc-cs-badge-danger',
    };

    const AVAILABILITY_LABELS = {
        online: 'Online',
        busy: 'Sibuk',
        offline: 'Offline',
    };

    const AVAILABILITY_BADGE_CLASS = {
        online: 'hc-cs-badge-success',
        busy: 'hc-cs-badge-warning',
        offline: 'hc-cs-badge-neutral',
    };

    const SOURCE_LABELS = {
        web: 'WebPKL',
        telegram: 'Telegram',
        system: 'Sistem',
    };

    const DELIVERY_LABELS = {
        pending: 'Menunggu kirim',
        sent: 'Terkirim',
        delivered: 'Tersampaikan',
        read: 'Dibaca',
        failed: 'Gagal kirim',
    };

    const els = {
        feedback: document.getElementById('hc-cs-feedback'),
        chatFeedback: document.getElementById('hc-cs-chat-feedback'),
        workspace: document.getElementById('hc-cs-workspace'),
        ticketList: document.getElementById('hc-cs-ticket-list'),
        scopeMineBtn: document.getElementById('hc-cs-scope-mine'),
        scopeAllBtn: document.getElementById('hc-cs-scope-all'),
        agentFilterSelect: document.getElementById('hc-cs-agent-filter'),
        searchInput: document.getElementById('hc-cs-search'),
        statusFilter: document.getElementById('hc-cs-status-filter'),
        refreshBtn: document.getElementById('hc-cs-refresh-btn'),
        mobileBackBtn: document.getElementById('hc-cs-mobile-back'),
        mobileInfoToggle: document.getElementById('hc-cs-mobile-info-toggle'),
        mobileStudentName: document.getElementById('hc-cs-mobile-student-name'),
        mobileTicketMeta: document.getElementById('hc-cs-mobile-ticket-meta'),
        mobileStatusBadge: document.getElementById('hc-cs-mobile-status-badge'),
        detailHeader: document.getElementById('hc-cs-detail-header'),
        emptyPane: document.getElementById('hc-cs-empty-pane'),
        activePane: document.getElementById('hc-cs-active-pane'),
        detailTicketNumber: document.getElementById('hc-cs-detail-number'),
        detailCategory: document.getElementById('hc-cs-detail-category'),
        detailOwnerBadge: document.getElementById('hc-cs-detail-owner'),
        detailStatusBadge: document.getElementById('hc-cs-detail-status'),
        detailSubject: document.getElementById('hc-cs-detail-subject'),
        detailStudentMeta: document.getElementById('hc-cs-detail-student'),
        detailTimestamps: document.getElementById('hc-cs-detail-timestamps'),
        detailStatusNote: document.getElementById('hc-cs-status-note'),
        readonlyBanner: document.getElementById('hc-cs-readonly-banner'),
        statusControls: document.getElementById('hc-cs-status-controls'),
        reopenBar: document.getElementById('hc-cs-reopen-bar'),
        reopenReasonInput: document.getElementById('hc-cs-reopen-reason'),
        reopenBtn: document.getElementById('hc-cs-reopen-btn'),
        thread: document.getElementById('hc-cs-thread'),
        newMsgBtn: document.getElementById('hc-cs-new-msg-btn'),
        composerSection: document.getElementById('hc-cs-composer'),
        closedBanner: document.getElementById('hc-cs-closed-banner'),
        photoPreviewBar: document.getElementById('hc-cs-photo-preview-bar'),
        photoPreviewImg: document.getElementById('hc-cs-photo-preview-img'),
        photoPreviewName: document.getElementById('hc-cs-photo-preview-name'),
        photoPreviewMeta: document.getElementById('hc-cs-photo-preview-meta'),
        photoClearBtn: document.getElementById('hc-cs-photo-clear-btn'),
        photoInput: document.getElementById('hc-cs-photo-input'),
        photoBtn: document.getElementById('hc-cs-photo-btn'),
        replyForm: document.getElementById('hc-cs-reply-form'),
        replyInput: document.getElementById('hc-cs-reply-input'),
        replyCharCount: document.getElementById('hc-cs-reply-charcount'),
        replySubmitBtn: document.getElementById('hc-cs-reply-submit'),
        tgToggleBtn: document.getElementById('hc-cs-tg-toggle'),
        agentStatusBadge: document.getElementById('hc-cs-agent-status-badge'),
        availabilitySelect: document.getElementById('hc-cs-availability-select'),
        tgPanel: document.getElementById('hc-cs-tg-panel'),
        tgHeaderBadge: document.getElementById('hc-cs-tg-header-badge'),
        tgStatusText: document.getElementById('hc-cs-tg-status-text'),
        tgMetaText: document.getElementById('hc-cs-tg-meta-text'),
        tgGenerateBtn: document.getElementById('hc-cs-tg-generate-btn'),
        tgCheckBtn: document.getElementById('hc-cs-tg-check-btn'),
        tgDisconnectBtn: document.getElementById('hc-cs-tg-disconnect-btn'),
        tgCodeContainer: document.getElementById('hc-cs-tg-code-container'),
        tgCommandText: document.getElementById('hc-cs-tg-command'),
        tgExpiresText: document.getElementById('hc-cs-tg-expires'),
        tgCopyBtn: document.getElementById('hc-cs-tg-copy-btn'),
        tgDeepLink: document.getElementById('hc-cs-tg-deeplink'),
        statTotalLabel: document.getElementById('hc-cs-stat-total-label'),
        statTotal: document.getElementById('hc-cs-stat-total'),
        statWaitingCs: document.getElementById('hc-cs-stat-waiting-cs'),
        statInProgress: document.getElementById('hc-cs-stat-in-progress'),
        statWaitingStudent: document.getElementById('hc-cs-stat-waiting-student'),
        statResolved: document.getElementById('hc-cs-stat-resolved'),
        statClosed: document.getElementById('hc-cs-stat-closed'),
        settingsDropdown: document.getElementById('hc-cs-settings-dropdown'),
        settingsBtn: document.getElementById('hc-cs-settings-btn'),
        settingsMenu: document.getElementById('hc-cs-settings-menu'),
        openAddAccessBtn: document.getElementById('hc-cs-open-add-access'),
        openGrantedListBtn: document.getElementById('hc-cs-open-granted-list'),
        settingsModal: document.getElementById('hc-cs-settings-modal'),
        modalCloseBtn: document.getElementById('hc-cs-modal-close'),
        modalTabAdd: document.getElementById('hc-cs-modal-tab-add'),
        modalTabList: document.getElementById('hc-cs-modal-tab-list'),
        modalAgentsCount: document.getElementById('hc-cs-modal-agents-count'),
        modalFeedback: document.getElementById('hc-cs-modal-feedback'),
        modalPaneAdd: document.getElementById('hc-cs-modal-pane-add'),
        modalPaneList: document.getElementById('hc-cs-modal-pane-list'),
        grantRoleSelect: document.getElementById('hc-cs-grant-role'),
        grantStepSearch: document.getElementById('hc-cs-grant-step-search'),
        grantSearchInput: document.getElementById('hc-cs-grant-search'),
        grantCandidatesList: document.getElementById('hc-cs-grant-candidates'),
        grantStepConfirm: document.getElementById('hc-cs-grant-step-confirm'),
        grantSelectedCard: document.getElementById('hc-cs-grant-selected-card'),
        grantDisplayNameInput: document.getElementById('hc-cs-grant-display-name'),
        grantResetBtn: document.getElementById('hc-cs-grant-reset'),
        grantSubmitBtn: document.getElementById('hc-cs-grant-submit'),
        agentsSummaryWrap: document.getElementById('hc-cs-agents-summary'),
        grantedAgentsList: document.getElementById('hc-cs-granted-agents-list'),
    };

    function replaceUrlParam(template, token, id) {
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

    function showFeedback(message, type) {
        if (state.chatFeedbackTimer) {
            clearTimeout(state.chatFeedbackTimer);
            state.chatFeedbackTimer = null;
        }

        const cls = 'hc-cs-alert ' + (type === 'success' ? 'hc-cs-alert-success' : 'hc-cs-alert-error');

        if (els.feedback) {
            if (!message) {
                els.feedback.className = 'hc-cs-alert hc-cs-hidden';
                els.feedback.textContent = '';
            } else {
                els.feedback.textContent = message;
                els.feedback.className = cls;
            }
        }

        if (els.chatFeedback) {
            const hasOpenChat = Boolean(state.selectedTicketId && els.activePane && !els.activePane.classList.contains('hc-cs-hidden'));
            if (!message || !hasOpenChat) {
                els.chatFeedback.className = 'hc-cs-alert hc-cs-chat-feedback hc-cs-hidden';
                els.chatFeedback.textContent = '';
            } else {
                els.chatFeedback.textContent = message;
                els.chatFeedback.className = cls + ' hc-cs-chat-feedback';
                if (type === 'success') {
                    state.chatFeedbackTimer = setTimeout(function () {
                        if (els.chatFeedback) {
                            els.chatFeedback.className = 'hc-cs-alert hc-cs-chat-feedback hc-cs-hidden';
                            els.chatFeedback.textContent = '';
                        }
                        state.chatFeedbackTimer = null;
                    }, 4000);
                }
            }
        }
    }

    function showModalFeedback(message, type) {
        if (!els.modalFeedback) {
            return;
        }
        if (!message) {
            els.modalFeedback.className = 'hc-cs-alert hc-cs-hidden';
            els.modalFeedback.textContent = '';
            return;
        }
        els.modalFeedback.textContent = message;
        els.modalFeedback.className = 'hc-cs-alert ' + (type === 'success' ? 'hc-cs-alert-success' : 'hc-cs-alert-error');
    }

    async function requestJson(url, options) {
        const opts = Object.assign({}, options || {});
        const liveCsrfMeta = document.querySelector('meta[name="csrf-token"]');
        const liveCsrfToken = liveCsrfMeta ? (liveCsrfMeta.getAttribute('content') || csrfToken) : csrfToken;
        const headers = Object.assign(
            {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            opts.headers || {}
        );

        if (opts.method && opts.method !== 'GET') {
            headers['X-CSRF-TOKEN'] = liveCsrfToken;
            if (!headers['Content-Type'] && opts.body !== undefined && opts.body !== null && !(opts.body instanceof FormData)) {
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
            const msg = (payload && payload.message) ? payload.message : 'Permintaan gagal diproses.';
            const err = new Error(msg);
            err.status = response.status;
            err.payload = payload;
            throw err;
        }

        return payload;
    }

    function createBadge(text, variantClass) {
        const span = document.createElement('span');
        span.className = 'hc-cs-badge ' + (variantClass || 'hc-cs-badge-neutral');
        span.textContent = text;
        return span;
    }

    function formatBytes(bytes) {
        const size = Number(bytes);
        if (!Number.isFinite(size) || size <= 0) {
            return '';
        }
        if (size < 1024) {
            return size + ' B';
        }
        if (size < 1048576) {
            return (size / 1024).toFixed(1) + ' KB';
        }
        return (size / 1048576).toFixed(1) + ' MB';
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
            els.photoPreviewBar.classList.add('hc-cs-hidden');
        }
    }

    async function handleCsPhotoSelected(file) {
        if (!file) {
            return;
        }
        if (!window.HelpCenterMedia || typeof window.HelpCenterMedia.validateAndCompressPhoto !== 'function') {
            showFeedback('Fitur unggah foto belum siap. Muat ulang halaman.', 'error');
            return;
        }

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
                els.photoPreviewBar.classList.remove('hc-cs-hidden');
            }
        } catch (err) {
            clearPendingPhoto();
            showFeedback((err && err.message) ? err.message : 'Gagal memproses foto.', 'error');
        } finally {
            state.isCompressingPhoto = false;
            if (els.photoBtn) els.photoBtn.disabled = false;
        }
    }

    function cancelEditMessage() {
        state.editingMessageId = null;
        state.editingDraft = '';
        state.renderedThreadFingerprint = '';
    }

    function startEditMessage(msg) {
        if (!msg || !msg.id) {
            return;
        }
        state.editingMessageId = Number(msg.id);
        state.editingDraft = String(msg.message || '');
        state.renderedThreadFingerprint = '';
        renderTicketDetail();

        const activeTextarea = els.thread ? els.thread.querySelector('.hc-cs-msg-edit-input') : null;
        if (activeTextarea) {
            activeTextarea.focus();
            const len = activeTextarea.value.length;
            try {
                activeTextarea.setSelectionRange(len, len);
            } catch (e) {
                // abaikan
            }
        }
    }

    async function saveEditMessage(msg, nextText) {
        if (!msg || !msg.id || !state.selectedTicketId || state.isSavingEdit || !endpoints.ticket_message_update_template) {
            return;
        }
        const trimmed = String(nextText || '').trim();
        if (trimmed === '') {
            showFeedback('Teks pesan hasil edit tidak boleh kosong.', 'error');
            return;
        }

        state.isSavingEdit = true;
        try {
            let url = replaceUrlParam(endpoints.ticket_message_update_template, '__TICKET_ID__', state.selectedTicketId);
            url = replaceUrlParam(url, '__MESSAGE_ID__', msg.id);
            const payload = await requestJson(url, {
                method: 'PATCH',
                body: JSON.stringify({ message: trimmed }),
            });
            state.editingMessageId = null;
            state.editingDraft = '';
            state.renderedThreadFingerprint = '';
            showFeedback(payload.message || 'Pesan berhasil diperbarui.', 'success');
            await Promise.all([selectTicket(state.selectedTicketId), loadTickets(true)]);
        } catch (err) {
            showFeedback((err && err.message) ? err.message : 'Gagal memperbarui pesan.', 'error');
        } finally {
            state.isSavingEdit = false;
        }
    }

    async function handleCsDeleteMessage(msg) {
        const ticketId = (msg && msg.ticket_id) ? msg.ticket_id : state.selectedTicketId;
        if (!msg || !msg.id || !ticketId || !endpoints.ticket_message_delete_template || state.isDeletingMessage) {
            return;
        }
        const promptMsg = msg.can_edit
            ? 'Batalkan / hapus pesan Anda ini? Pesan akan hilang untuk siswa juga.'
            : 'Hapus pesan ini?';
        if (!window.confirm(promptMsg)) {
            return;
        }

        state.isDeletingMessage = true;
        try {
            let url = replaceUrlParam(endpoints.ticket_message_delete_template, '__TICKET_ID__', ticketId);
            url = replaceUrlParam(url, '__MESSAGE_ID__', msg.id);
            const payload = await requestJson(url, {
                method: 'POST',
                headers: {
                    'X-HTTP-Method-Override': 'DELETE',
                },
                body: JSON.stringify({ _method: 'DELETE' }),
            });

            if (state.editingMessageId === Number(msg.id)) {
                state.editingMessageId = null;
                state.editingDraft = '';
            }

            if (payload && payload.data) {
                if (payload.data.message && state.selectedDetail && Array.isArray(state.selectedDetail.messages)) {
                    const updatedMsg = payload.data.message;
                    state.selectedDetail.messages = state.selectedDetail.messages.map(function (item) {
                        return Number(item.id) === Number(updatedMsg.id) ? updatedMsg : item;
                    });
                }
                if (payload.data.ticket && state.selectedDetail && state.selectedDetail.ticket) {
                    state.selectedDetail.ticket = Object.assign({}, state.selectedDetail.ticket, payload.data.ticket);
                    state.tickets = state.tickets.map(function (item) {
                        return Number(item.id) === Number(payload.data.ticket.id)
                            ? Object.assign({}, item, payload.data.ticket)
                            : item;
                    });
                }
            }

            state.renderedThreadFingerprint = '';
            renderTicketList();
            renderTicketDetail();
            showFeedback(payload.message || 'Pesan telah dihapus.', 'success');
            await Promise.all([
                selectTicket(ticketId, true),
                loadTickets(true, { silent: true }),
            ]);
        } catch (err) {
            showFeedback((err && err.message) ? err.message : 'Gagal menghapus pesan.', 'error');
        } finally {
            state.isDeletingMessage = false;
        }
    }

    function syncComposerUi() {
        if (!els.replyInput) {
            return;
        }
        if (els.replyCharCount) {
            els.replyCharCount.textContent = String(els.replyInput.value.length) + ' / 4000';
        }
        els.replyInput.style.height = 'auto';
        const nextHeight = Math.min(Math.max(els.replyInput.scrollHeight, 54), 160);
        els.replyInput.style.height = nextHeight + 'px';
    }

    /* ── TICKET WORKSPACE ─────────────────────────────────────────────── */
    function renderTicketList() {
        if (!els.ticketList) {
            return;
        }
        els.ticketList.textContent = '';

        if (state.isLoadingList) {
            els.ticketList.setAttribute('aria-busy', 'true');
            for (let i = 0; i < 3; i += 1) {
                const skel = document.createElement('div');
                skel.className = 'hc-cs-skeleton-row';
                els.ticketList.appendChild(skel);
            }
            return;
        }

        els.ticketList.setAttribute('aria-busy', 'false');

        if (state.listError) {
            const errBox = document.createElement('div');
            errBox.className = 'hc-cs-empty-state';

            const errTitle = document.createElement('div');
            errTitle.className = 'hc-cs-empty-title';
            errTitle.textContent = 'Gagal Memuat Tiket';
            errBox.appendChild(errTitle);

            const errDesc = document.createElement('div');
            errDesc.className = 'hc-cs-empty-desc';
            errDesc.textContent = state.listError;
            errBox.appendChild(errDesc);

            const retryBtn = document.createElement('button');
            retryBtn.type = 'button';
            retryBtn.className = 'hc-cs-btn hc-cs-btn-sm';
            retryBtn.textContent = 'Coba Lagi';
            retryBtn.addEventListener('click', function () {
                loadTickets(true);
            });
            errBox.appendChild(retryBtn);

            els.ticketList.appendChild(errBox);
            return;
        }

        if (!state.tickets.length) {
            const hasActiveFilter = (els.searchInput && els.searchInput.value.trim() !== '')
                || (els.statusFilter && els.statusFilter.value.trim() !== '')
                || (els.agentFilterSelect && !els.agentFilterSelect.classList.contains('hc-cs-hidden') && els.agentFilterSelect.value.trim() !== '');

            const empty = document.createElement('div');
            empty.className = 'hc-cs-empty-state';

            const title = document.createElement('div');
            title.className = 'hc-cs-empty-title';
            title.textContent = hasActiveFilter ? 'Tidak Ada Tiket Cocok' : 'Belum Ada Tiket';
            empty.appendChild(title);

            const desc = document.createElement('div');
            desc.className = 'hc-cs-empty-desc';
            desc.textContent = hasActiveFilter
                ? 'Ubah kata kunci pencarian atau filter status untuk melihat tiket lainnya.'
                : 'Belum ada tiket bantuan siswa yang tersedia pada daftar ini.';
            empty.appendChild(desc);

            els.ticketList.appendChild(empty);
            return;
        }

        state.tickets.forEach(function (ticket) {
            const unreadCount = Number(ticket.unread_messages_count || 0);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'hc-cs-ticket-item'
                + (ticket.id === state.selectedTicketId ? ' is-active' : '')
                + (unreadCount > 0 ? ' is-unread' : '');
            btn.setAttribute('data-ticket-id', String(ticket.id));

            const top = document.createElement('div');
            top.className = 'hc-cs-ticket-top';

            const num = document.createElement('span');
            num.className = 'hc-cs-ticket-number hc-cs-mono';
            num.textContent = ticket.ticket_number || '-';

            const topRight = document.createElement('div');
            topRight.style.display = 'inline-flex';
            topRight.style.alignItems = 'center';
            topRight.style.gap = '0.35rem';

            if (unreadCount > 0) {
                const unreadPill = document.createElement('span');
                unreadPill.className = 'hc-cs-unread-pill';
                unreadPill.textContent = (unreadCount > 9 ? '9+' : String(unreadCount)) + ' baru';
                topRight.appendChild(unreadPill);
            }

            const badge = createBadge(
                STATUS_LABELS[ticket.status] || ticket.status,
                STATUS_BADGE_CLASS[ticket.status] || 'hc-cs-badge-neutral'
            );
            topRight.appendChild(badge);

            top.appendChild(num);
            top.appendChild(topRight);
            btn.appendChild(top);

            const subj = document.createElement('div');
            subj.className = 'hc-cs-ticket-subject';
            subj.textContent = ticket.subject || '(Tanpa Subjek)';
            btn.appendChild(subj);

            const studentRow = document.createElement('div');
            studentRow.className = 'hc-cs-ticket-student';
            const studentName = document.createElement('span');
            studentName.textContent = ticket.student_name || 'Siswa';
            studentRow.appendChild(studentName);
            studentRow.appendChild(createBadge(ticket.category || 'Umum', 'hc-cs-badge-neutral'));

            if (state.ticketScope === 'all') {
                const ownerLabel = ticket.assigned_cs && ticket.assigned_cs.name
                    ? ('CS: ' + ticket.assigned_cs.name)
                    : 'Belum ditugaskan';
                studentRow.appendChild(createBadge(
                    ownerLabel,
                    ticket.assigned_to_current_user ? 'hc-cs-badge-info' : 'hc-cs-badge-neutral'
                ));
            }

            btn.appendChild(studentRow);

            const preview = document.createElement('div');
            preview.className = 'hc-cs-ticket-preview';
            if (ticket.last_message && ticket.last_message.is_deleted) {
                preview.textContent = 'Pesan telah dihapus';
            } else if (ticket.last_message && ticket.last_message.message) {
                const prefix = ticket.last_message.sender_type === 'cs'
                    ? 'CS: '
                    : (ticket.last_message.sender_type === 'system' ? 'Sistem: ' : 'Siswa: ');
                preview.textContent = prefix + ticket.last_message.message;
            } else if (ticket.last_message && ticket.last_message.message_type === 'image') {
                const imgPrefix = ticket.last_message.sender_type === 'cs'
                    ? 'CS: '
                    : (ticket.last_message.sender_type === 'system' ? 'Sistem: ' : 'Siswa: ');
                preview.textContent = imgPrefix + 'Mengirim foto';
            } else {
                preview.textContent = 'Belum ada pratinjau pesan.';
            }
            btn.appendChild(preview);

            const footerRow = document.createElement('div');
            footerRow.className = 'hc-cs-ticket-footer';

            const timeRow = document.createElement('span');
            timeRow.className = 'hc-cs-ticket-time';
            timeRow.textContent = 'Aktivitas: ' + formatDateTime(ticket.last_message_at || ticket.updated_at || ticket.created_at);
            footerRow.appendChild(timeRow);

            if (ticket.messages_count !== null && ticket.messages_count !== undefined) {
                const msgCount = document.createElement('span');
                msgCount.className = 'hc-cs-ticket-msgcount';
                msgCount.textContent = String(ticket.messages_count) + ' pesan';
                footerRow.appendChild(msgCount);
            }

            btn.appendChild(footerRow);

            btn.addEventListener('click', function () {
                selectTicket(ticket.id);
            });

            els.ticketList.appendChild(btn);
        });
    }

    function updateSummaryStatsFromTickets(summaryTickets, fallbackTickets) {
        const counts = summaryTickets || (function () {
            const c = {
                total: 0,
                waiting_cs: 0,
                in_progress: 0,
                waiting_student: 0,
                resolved: 0,
                closed: 0,
            };
            if (Array.isArray(fallbackTickets)) {
                c.total = fallbackTickets.length;
                fallbackTickets.forEach(function (t) {
                    if (t.status === 'open' || t.status === 'waiting_cs') c.waiting_cs += 1;
                    else if (t.status === 'in_progress') c.in_progress += 1;
                    else if (t.status === 'waiting_student') c.waiting_student += 1;
                    else if (t.status === 'resolved') c.resolved += 1;
                    else if (t.status === 'closed') c.closed += 1;
                });
            }
            return c;
        })();

        if (els.statTotalLabel) {
            els.statTotalLabel.textContent = state.ticketScope === 'all' ? 'Total Semua Tiket' : 'Total Ditugaskan';
        }
        if (els.statTotal) els.statTotal.textContent = String(counts.total ?? 0);
        if (els.statWaitingCs) els.statWaitingCs.textContent = String(counts.waiting_cs ?? 0);
        if (els.statInProgress) els.statInProgress.textContent = String(counts.in_progress ?? 0);
        if (els.statWaitingStudent) els.statWaitingStudent.textContent = String(counts.waiting_student ?? 0);
        if (els.statResolved) els.statResolved.textContent = String(counts.resolved ?? 0);
        if (els.statClosed) els.statClosed.textContent = String(counts.closed ?? 0);
    }

    async function loadTickets(preserveSelection, options) {
        if (!els.ticketList || !endpoints.tickets_index) {
            return;
        }
        const opts = Object.assign({ silent: false }, options || {});
        if (!opts.silent) {
            state.isLoadingList = true;
            state.listError = '';
            renderTicketList();
        }

        try {
            const useAllScope = canManageAgents && state.ticketScope === 'all' && endpoints.hubin_all_tickets_index;
            const baseUrl = useAllScope ? endpoints.hubin_all_tickets_index : endpoints.tickets_index;

            const params = new URLSearchParams();
            params.set('limit', '50');
            const q = els.searchInput ? els.searchInput.value.trim() : '';
            const status = els.statusFilter ? els.statusFilter.value.trim() : '';
            const assignedFilter = (useAllScope && els.agentFilterSelect) ? els.agentFilterSelect.value.trim() : '';

            if (q !== '') {
                params.set('q', q);
            }
            if (status !== '') {
                params.set('status', status);
            }
            if (assignedFilter !== '') {
                params.set('assigned_cs_id', assignedFilter);
            }

            const payload = await requestJson(baseUrl + '?' + params.toString(), { method: 'GET' });
            state.tickets = Array.isArray(payload.data) ? payload.data : [];

            if (useAllScope && payload.summary && payload.summary.tickets) {
                updateSummaryStatsFromTickets(payload.summary.tickets, state.tickets);
            } else if (q === '' && status === '' && assignedFilter === '') {
                updateSummaryStatsFromTickets(null, state.tickets);
            }

            if (preserveSelection && state.selectedTicketId) {
                const exists = state.tickets.some(function (item) {
                    return item.id === state.selectedTicketId;
                });
                if (!exists) {
                    closeMobileDetail();
                }
            }
        } catch (err) {
            state.listError = err.message || 'Gagal memuat daftar tiket.';
            showFeedback(state.listError, 'error');
        } finally {
            state.isLoadingList = false;
            renderTicketList();
        }
    }

    function syncVisualViewportHeight() {
        const vv = window.visualViewport;
        const vh = (vv && vv.height) ? vv.height : window.innerHeight;
        const offsetTop = (vv && typeof vv.offsetTop === 'number') ? vv.offsetTop : 0;

        if (vh > 0) {
            const px = Math.round(vh) + 'px';
            const topPx = Math.max(0, Math.round(offsetTop)) + 'px';
            root.style.setProperty('--hc-cs-vh', px);
            root.style.setProperty('--hc-cs-vv-top', topPx);
            document.documentElement.style.setProperty('--hc-cs-vh', px);
            document.documentElement.style.setProperty('--hc-cs-vv-top', topPx);
        }
    }

    function toggleMobileInfoDrawer(forceOpen) {
        if (!els.detailHeader || !els.mobileInfoToggle) {
            return;
        }
        const shouldOpen = forceOpen !== undefined
            ? Boolean(forceOpen)
            : !els.detailHeader.classList.contains('is-mobile-expanded');

        els.detailHeader.classList.toggle('is-mobile-expanded', shouldOpen);
        els.mobileInfoToggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
    }

    function setMobileChatMode(isOpen) {
        const active = Boolean(isOpen);
        if (els.workspace) {
            els.workspace.classList.toggle('is-detail-open', active);
        }
        document.documentElement.classList.toggle('hc-cs-mobile-chat-open', active);
        document.body.classList.toggle('hc-cs-mobile-chat-open', active);
        if (active) {
            syncVisualViewportHeight();
        } else {
            toggleMobileInfoDrawer(false);
        }
    }

    function closeMobileDetail() {
        clearPendingPhoto();
        cancelEditMessage();
        state.selectedTicketId = null;
        window.__hcCsSelectedTicketId = null;
        state.selectedDetail = null;
        state.renderedThreadFingerprint = '';
        state.renderedMessageCount = 0;
        state.forceNextScrollToBottom = false;
        stopChatPolling();
        setMobileChatMode(false);
        renderTicketList();
        renderTicketDetail();
    }

    function buildThreadFingerprint(ticket, messages) {
        const msgSig = messages.map(function (m) {
            return [
                m.id ?? '',
                m.delivery_status ?? '',
                m.sent_at ?? '',
                m.created_at ?? '',
                m.message ?? '',
                m.is_edited ? '1' : '0',
                m.is_deleted ? '1' : '0',
                m.attachment ? (m.attachment.url || '') : '',
            ].join(':');
        }).join('|');

        return [
            ticket.id ?? '',
            ticket.status ?? '',
            ticket.last_message_at ?? '',
            msgSig,
        ].join('::');
    }

    function shouldPollChat() {
        const ticketClosed = state.selectedDetail
            && state.selectedDetail.ticket
            && state.selectedDetail.ticket.status === 'closed';

        return Boolean(state.selectedTicketId)
            && !ticketClosed
            && !document.hidden;
    }

    function stopChatPolling() {
        if (state.pollTimerId !== null) {
            clearInterval(state.pollTimerId);
            state.pollTimerId = null;
        }
    }

    function syncChatPolling() {
        if (!shouldPollChat()) {
            stopChatPolling();
            return;
        }

        if (state.pollTimerId !== null) {
            return;
        }

        state.pollTimerId = setInterval(async function () {
            if (!shouldPollChat() || state.isPollingInFlight || state.isSubmittingReply || state.isUpdatingStatus) {
                if (!shouldPollChat()) {
                    stopChatPolling();
                }
                return;
            }
            state.isPollingInFlight = true;
            try {
                await selectTicket(state.selectedTicketId, true);
            } finally {
                state.isPollingInFlight = false;
            }
        }, POLL_INTERVAL_MS);
    }

    async function selectTicket(ticketId, isBackgroundPoll) {
        const ticketSwitched = state.selectedTicketId !== ticketId;
        state.selectedTicketId = ticketId;

        if (!isBackgroundPoll) {
            if (ticketSwitched || !state.selectedDetail) {
                clearPendingPhoto();
                cancelEditMessage();
                showFeedback('', 'success');
                state.selectedDetail = null;
                state.renderedThreadFingerprint = '';
                state.renderedMessageCount = 0;
                if (els.thread) {
                    els.thread.textContent = '';
                    const loading = document.createElement('div');
                    loading.className = 'hc-cs-empty-state';
                    loading.textContent = 'Memuat percakapan tiket...';
                    els.thread.appendChild(loading);
                }
            }
            state.forceNextScrollToBottom = true;
            if (els.newMsgBtn) {
                els.newMsgBtn.classList.add('hc-cs-hidden');
            }
            toggleMobileInfoDrawer(false);
            setMobileChatMode(true);
            renderTicketList();
        }

        const requestSeq = ++state.activeTicketRequestSeq;

        try {
            const useAllScope = canManageAgents && state.ticketScope === 'all' && endpoints.hubin_all_tickets_show_template;
            const template = useAllScope ? endpoints.hubin_all_tickets_show_template : endpoints.ticket_show_template;
            const url = replaceUrlParam(template, '__TICKET_ID__', ticketId);
            const payload = await requestJson(url, { method: 'GET' });

            if (requestSeq !== state.activeTicketRequestSeq || state.selectedTicketId !== ticketId) {
                return;
            }

            window.__hcCsSelectedTicketId = Number(ticketId);
            const prevTicketItem = state.tickets.find(function (item) {
                return item.id === Number(ticketId);
            });
            const hadUnread = prevTicketItem ? Number(prevTicketItem.unread_messages_count || 0) > 0 : false;

            state.tickets = state.tickets.map(function (item) {
                if (item.id === Number(ticketId)) {
                    return Object.assign({}, item, { unread_messages_count: 0 });
                }
                return item;
            });

            state.selectedDetail = payload.data;
            renderTicketList();
            renderTicketDetail();

            if ((!isBackgroundPoll || hadUnread) && typeof window.webpklSyncHelpNotifications === 'function') {
                window.webpklSyncHelpNotifications();
            }
            if (!isBackgroundPoll) {
                showFeedback('', 'success');
            }
        } catch (err) {
            if (!isBackgroundPoll) {
                showFeedback(err.message || 'Gagal membuka detail tiket.', 'error');
                if (!state.selectedDetail) {
                    closeMobileDetail();
                }
            }
        }
    }

    function renderTicketDetail() {
        const detail = state.selectedDetail;
        if (!detail || !detail.ticket) {
            if (state.selectedTicketId && els.activePane && els.emptyPane) {
                els.emptyPane.classList.add('hc-cs-hidden');
                els.activePane.classList.remove('hc-cs-hidden');
                return;
            }
            if (els.emptyPane) els.emptyPane.classList.remove('hc-cs-hidden');
            if (els.activePane) els.activePane.classList.add('hc-cs-hidden');
            stopChatPolling();
            return;
        }

        if (els.emptyPane) els.emptyPane.classList.add('hc-cs-hidden');
        if (els.activePane) els.activePane.classList.remove('hc-cs-hidden');

        const ticket = detail.ticket;
        const rawMessages = Array.isArray(detail.messages) ? detail.messages : [];
        const seenMsgIds = new Set();
        const messages = rawMessages.filter(function (msg) {
            if (!msg || msg.id === null || msg.id === undefined) {
                return true;
            }
            const key = String(msg.id);
            if (seenMsgIds.has(key)) {
                return false;
            }
            seenMsgIds.add(key);
            return true;
        });
        const canManageTicket = detail.can_manage !== undefined ? Boolean(detail.can_manage) : true;
        const isReadOnly = Boolean(detail.read_only) || !canManageTicket;
        const transitions = canManageTicket && Array.isArray(detail.allowed_status_transitions)
            ? detail.allowed_status_transitions
            : [];
        const canReopen = canManageTicket && Boolean(detail.can_reopen);

        els.detailTicketNumber.textContent = ticket.ticket_number || '-';
        els.detailCategory.textContent = ticket.category || 'Umum';
        els.detailStatusBadge.className = 'hc-cs-badge ' + (STATUS_BADGE_CLASS[ticket.status] || 'hc-cs-badge-neutral');
        els.detailStatusBadge.textContent = STATUS_LABELS[ticket.status] || ticket.status;
        els.detailSubject.textContent = ticket.subject || '-';

        if (els.mobileStudentName) {
            els.mobileStudentName.textContent = ticket.student_name || 'Siswa';
        }
        if (els.mobileTicketMeta) {
            const subInfo = isReadOnly
                ? 'Hanya Baca'
                : (ticket.subject || 'Konsultasi Help Center');
            els.mobileTicketMeta.textContent = (ticket.ticket_number || '-') + ' • ' + subInfo;
        }
        if (els.mobileStatusBadge) {
            els.mobileStatusBadge.className = 'hc-cs-badge ' + (STATUS_BADGE_CLASS[ticket.status] || 'hc-cs-badge-neutral');
            els.mobileStatusBadge.textContent = STATUS_LABELS[ticket.status] || ticket.status;
        }

        if (els.detailOwnerBadge) {
            const ownerText = ticket.assigned_cs && ticket.assigned_cs.name
                ? ('Ditangani: ' + ticket.assigned_cs.name)
                : 'Belum ditugaskan CS';
            els.detailOwnerBadge.textContent = ownerText;
            els.detailOwnerBadge.classList.remove('hc-cs-hidden');
        }

        els.detailStudentMeta.textContent = '';
        [
            'Siswa: ' + (ticket.student_name || 'Siswa'),
            'NIP/NIS: ' + (ticket.student_nip || '-'),
            'Email: ' + (ticket.student_email || '-'),
        ].forEach(function (info) {
            const span = document.createElement('span');
            span.className = 'hc-cs-meta-chip';
            span.textContent = info;
            els.detailStudentMeta.appendChild(span);
        });

        const timestampParts = ['Aktivitas: ' + formatDateTime(ticket.last_message_at || ticket.updated_at)];
        if (ticket.resolved_at) {
            timestampParts.push('Selesai: ' + formatDateTime(ticket.resolved_at));
        }
        if (ticket.closed_at) {
            timestampParts.push('Ditutup: ' + formatDateTime(ticket.closed_at));
        }
        els.detailTimestamps.textContent = timestampParts.join('  |  ');

        if (els.detailStatusNote) {
            const statusNotes = {
                open: { text: 'Tiket baru masuk dan menunggu penanganan.', cls: 'is-info' },
                waiting_cs: { text: 'Tiket menunggu balasan atau tindakan dari Customer Service.', cls: 'is-warning' },
                in_progress: { text: 'Tiket sedang Anda tangani saat ini.', cls: 'is-info' },
                waiting_student: { text: 'Balasan terakhir menunggu tanggapan lanjutan dari siswa.', cls: '' },
                resolved: { text: 'Tiket ditandai selesai. Anda masih dapat mengirim catatan lanjutan atau menutup tiket.', cls: 'is-success' },
            };
            const noteDef = (!isReadOnly && ticket.status !== 'closed') ? statusNotes[ticket.status] : null;
            if (noteDef) {
                els.detailStatusNote.textContent = noteDef.text;
                els.detailStatusNote.className = 'hc-cs-status-note' + (noteDef.cls ? ' ' + noteDef.cls : '');
            } else {
                els.detailStatusNote.className = 'hc-cs-status-note hc-cs-hidden';
                els.detailStatusNote.textContent = '';
            }
        }

        if (els.readonlyBanner) {
            els.readonlyBanner.classList.toggle('hc-cs-hidden', !isReadOnly);
        }

        els.statusControls.textContent = '';
        if (!isReadOnly) {
            const actionDefs = [
                { status: 'in_progress', label: 'Mulai Tangani', cls: 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-primary' },
                { status: 'waiting_student', label: 'Tandai Menunggu Siswa', cls: 'hc-cs-btn hc-cs-btn-sm' },
                { status: 'resolved', label: 'Tandai Selesai', cls: 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-accent' },
                { status: 'closed', label: 'Tutup Tiket', cls: 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-danger-outline' },
            ];

            actionDefs.forEach(function (def) {
                if (!transitions.includes(def.status)) {
                    return;
                }
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = def.cls;
                btn.disabled = state.isUpdatingStatus;
                btn.textContent = def.label;
                btn.addEventListener('click', function () {
                    handleStatusTransition(ticket.id, def.status);
                });
                els.statusControls.appendChild(btn);
            });
        }

        if (isReadOnly) {
            els.reopenBar.classList.add('hc-cs-hidden');
            els.statusControls.classList.add('hc-cs-hidden');
        } else if (canReopen) {
            els.reopenBar.classList.remove('hc-cs-hidden');
            els.statusControls.classList.add('hc-cs-hidden');
        } else {
            els.reopenBar.classList.add('hc-cs-hidden');
            els.statusControls.classList.toggle('hc-cs-hidden', transitions.length === 0);
        }

        const nextFingerprint = buildThreadFingerprint(ticket, messages);
        const hasMountedEditor = Boolean(els.thread && els.thread.querySelector('.hc-cs-msg-edit-box'));
        const hasOpenActionMenu = Boolean(els.thread && els.thread.querySelector('.hc-msg-menu-dropdown.is-open'));
        const pausePollOverwrite = (state.editingMessageId !== null && hasMountedEditor) || hasOpenActionMenu;

        if (nextFingerprint !== state.renderedThreadFingerprint && !pausePollOverwrite) {
            const prevCount = state.renderedMessageCount;
            const prevScrollTop = els.thread.scrollTop;
            const wasNearBottom = (els.thread.scrollHeight - els.thread.scrollTop - els.thread.clientHeight) < 84;

            els.thread.textContent = '';
            if (!messages.length) {
                const emptyThread = document.createElement('div');
                emptyThread.className = 'hc-cs-empty-state';
                const emptyTitle = document.createElement('div');
                emptyTitle.className = 'hc-cs-empty-title';
                emptyTitle.textContent = 'Belum Ada Percakapan';
                emptyThread.appendChild(emptyTitle);
                const emptyDesc = document.createElement('div');
                emptyDesc.className = 'hc-cs-empty-desc';
                emptyDesc.textContent = 'Belum ada pesan tercatat pada tiket ini.';
                emptyThread.appendChild(emptyDesc);
                els.thread.appendChild(emptyThread);
            } else {
                messages.forEach(function (msg) {
                    const row = document.createElement('div');
                    const senderClass = msg.sender_type === 'cs'
                        ? 'is-cs'
                        : (msg.sender_type === 'system' ? 'is-system' : 'is-student');
                    row.className = 'hc-cs-msg-row ' + senderClass;

                    const bubbleWrap = document.createElement('div');
                    bubbleWrap.className = 'hc-cs-bubble-group';

                    const bubble = document.createElement('div');
                    bubble.className = 'hc-cs-msg-bubble' + (msg.is_deleted ? ' is-deleted' : '');

                    const isEditingThisMsg = !msg.is_deleted
                        && !isReadOnly
                        && msg.can_edit
                        && state.editingMessageId === Number(msg.id);

                    if (msg.is_deleted) {
                        const deletedNote = document.createElement('p');
                        deletedNote.className = 'hc-msg-deleted-note';
                        deletedNote.textContent = 'Pesan telah dihapus';
                        bubble.appendChild(deletedNote);
                    } else if (isEditingThisMsg) {
                        const editBox = document.createElement('div');
                        editBox.className = 'hc-cs-msg-edit-box';

                        const editTextarea = document.createElement('textarea');
                        editTextarea.className = 'hc-cs-textarea hc-cs-msg-edit-input';
                        editTextarea.rows = 3;
                        editTextarea.maxLength = 4000;
                        editTextarea.value = state.editingDraft || msg.message || '';
                        editTextarea.setAttribute('aria-label', 'Edit teks pesan');
                        editTextarea.addEventListener('input', function () {
                            state.editingDraft = editTextarea.value;
                        });
                        editTextarea.addEventListener('keydown', function (ev) {
                            if (ev.key === 'Escape') {
                                ev.preventDefault();
                                cancelEditMessage();
                                renderTicketDetail();
                            }
                        });
                        editBox.appendChild(editTextarea);

                        const editActions = document.createElement('div');
                        editActions.className = 'hc-cs-msg-edit-actions';

                        const cancelEditBtn = document.createElement('button');
                        cancelEditBtn.type = 'button';
                        cancelEditBtn.className = 'hc-cs-btn hc-cs-btn-ghost hc-cs-btn-sm';
                        cancelEditBtn.textContent = 'Batal';
                        cancelEditBtn.addEventListener('click', function () {
                            cancelEditMessage();
                            renderTicketDetail();
                        });
                        editActions.appendChild(cancelEditBtn);

                        const saveEditBtn = document.createElement('button');
                        saveEditBtn.type = 'button';
                        saveEditBtn.className = 'hc-cs-btn hc-cs-btn-primary hc-cs-btn-sm';
                        saveEditBtn.textContent = state.isSavingEdit ? 'Menyimpan...' : 'Simpan';
                        saveEditBtn.disabled = state.isSavingEdit;
                        saveEditBtn.addEventListener('click', function () {
                            saveEditMessage(msg, editTextarea.value);
                        });
                        editActions.appendChild(saveEditBtn);

                        editBox.appendChild(editActions);
                        bubble.appendChild(editBox);
                    } else {
                        if (msg.message) {
                            const textP = document.createElement('p');
                            textP.className = 'hc-cs-msg-text';
                            if (window.HelpCenterLinkRenderer && typeof window.HelpCenterLinkRenderer.renderMessageText === 'function') {
                                window.HelpCenterLinkRenderer.renderMessageText(textP, msg.message, {
                                    context: 'cs',
                                    internalUrls: Object.values(endpoints || {}),
                                });
                            } else {
                                textP.textContent = msg.message;
                            }
                            bubble.appendChild(textP);
                        }

                        if (msg.attachment && (msg.attachment.name || msg.attachment.path || msg.attachment.url)) {
                            const isImageAtt = msg.attachment.url
                                && (!msg.attachment.mime || String(msg.attachment.mime).indexOf('image/') === 0);
                            if (isImageAtt && window.HelpCenterMedia && typeof window.HelpCenterMedia.createPhotoBubbleElement === 'function') {
                                const photoEl = window.HelpCenterMedia.createPhotoBubbleElement(msg.attachment);
                                if (photoEl) {
                                    bubble.appendChild(photoEl);
                                }
                            } else {
                                const attBox = document.createElement('div');
                                attBox.className = 'hc-cs-msg-attachment';

                                const attMeta = document.createElement('div');
                                attMeta.className = 'hc-cs-msg-attachment-meta';

                                const attName = document.createElement('span');
                                attName.className = 'hc-cs-msg-attachment-name';
                                attName.textContent = msg.attachment.name || msg.attachment.path;
                                attMeta.appendChild(attName);

                                const sizeLabel = formatBytes(msg.attachment.size);
                                if (sizeLabel || msg.attachment.mime) {
                                    const attSub = document.createElement('span');
                                    attSub.className = 'hc-cs-msg-attachment-size';
                                    attSub.textContent = [msg.attachment.mime || 'Lampiran', sizeLabel].filter(Boolean).join(' • ');
                                    attMeta.appendChild(attSub);
                                }

                                attBox.appendChild(attMeta);
                                bubble.appendChild(attBox);
                            }
                        }
                    }

                    bubbleWrap.appendChild(bubble);

                    if (
                        !msg.is_deleted
                        && !isReadOnly
                        && (msg.can_edit || msg.can_delete)
                        && !isEditingThisMsg
                        && window.HelpCenterMedia
                        && typeof window.HelpCenterMedia.createMessageActionControls === 'function'
                    ) {
                        const actionsEl = window.HelpCenterMedia.createMessageActionControls(msg, {
                            onEdit: startEditMessage,
                            onDelete: handleCsDeleteMessage,
                        });
                        if (actionsEl) {
                            bubbleWrap.appendChild(actionsEl);
                        }
                    }

                    row.appendChild(bubbleWrap);

                    const meta = document.createElement('div');
                    meta.className = 'hc-cs-msg-meta';

                    const senderSpan = document.createElement('span');
                    senderSpan.textContent = msg.sender_name || (msg.sender_type === 'cs' ? 'CS' : 'Siswa');
                    meta.appendChild(senderSpan);

                    const sourceTag = document.createElement('span');
                    sourceTag.className = 'hc-cs-source-tag';
                    sourceTag.textContent = SOURCE_LABELS[msg.source] || msg.source || 'WebPKL';
                    meta.appendChild(sourceTag);

                    if (msg.is_edited && !msg.is_deleted) {
                        const editedTag = document.createElement('span');
                        editedTag.className = 'hc-msg-edited-tag';
                        editedTag.textContent = 'Diedit';
                        if (msg.edited_at) {
                            editedTag.title = 'Diedit pada ' + formatDateTime(msg.edited_at);
                        }
                        meta.appendChild(editedTag);
                    }

                    if (msg.sender_type !== 'system' && msg.delivery_status) {
                        const statusTag = document.createElement('span');
                        statusTag.className = 'hc-cs-delivery-tag' + (msg.delivery_status === 'failed' ? ' is-failed' : '');
                        statusTag.textContent = DELIVERY_LABELS[msg.delivery_status] || msg.delivery_status;
                        meta.appendChild(statusTag);
                    }

                    const timeSpan = document.createElement('span');
                    timeSpan.textContent = formatDateTime(msg.sent_at || msg.created_at);
                    meta.appendChild(timeSpan);

                    row.appendChild(meta);
                    els.thread.appendChild(row);
                });
            }

            state.renderedThreadFingerprint = nextFingerprint;
            state.renderedMessageCount = messages.length;

            const shouldAutoScroll = state.forceNextScrollToBottom
                || prevCount === 0
                || (messages.length > prevCount && wasNearBottom);

            state.forceNextScrollToBottom = false;

            if (shouldAutoScroll) {
                els.thread.scrollTop = els.thread.scrollHeight;
                if (els.newMsgBtn) {
                    els.newMsgBtn.classList.add('hc-cs-hidden');
                }
            } else {
                els.thread.scrollTop = prevScrollTop;
                if (messages.length > prevCount && els.newMsgBtn) {
                    els.newMsgBtn.classList.remove('hc-cs-hidden');
                }
            }
        } else {
            state.forceNextScrollToBottom = false;
        }

        if (isReadOnly) {
            els.composerSection.classList.add('hc-cs-hidden');
            els.closedBanner.classList.add('hc-cs-hidden');
        } else if (ticket.status === 'closed') {
            els.composerSection.classList.add('hc-cs-hidden');
            els.closedBanner.classList.remove('hc-cs-hidden');
        } else {
            els.composerSection.classList.remove('hc-cs-hidden');
            els.closedBanner.classList.add('hc-cs-hidden');
        }

        syncChatPolling();
    }

    async function handleStatusTransition(ticketId, targetStatus) {
        if (state.isUpdatingStatus) {
            return;
        }
        state.isUpdatingStatus = true;
        renderTicketDetail();

        try {
            const url = replaceUrlParam(endpoints.ticket_status_template, '__TICKET_ID__', ticketId);
            const payload = await requestJson(url, {
                method: 'PATCH',
                body: JSON.stringify({ status: targetStatus }),
            });
            showFeedback(payload.message || 'Status tiket diperbarui.', 'success');
            await Promise.all([selectTicket(ticketId), loadTickets(true)]);
        } catch (err) {
            showFeedback(err.message || 'Gagal memperbarui status tiket.', 'error');
        } finally {
            state.isUpdatingStatus = false;
            renderTicketDetail();
        }
    }

    async function handleReopenTicket() {
        if (!state.selectedTicketId || state.isUpdatingStatus) {
            return;
        }
        state.isUpdatingStatus = true;
        els.reopenBtn.disabled = true;

        try {
            const url = replaceUrlParam(endpoints.ticket_reopen_template, '__TICKET_ID__', state.selectedTicketId);
            const reason = els.reopenReasonInput ? els.reopenReasonInput.value.trim() : '';
            const payload = await requestJson(url, {
                method: 'POST',
                body: JSON.stringify(reason !== '' ? { reason: reason } : {}),
            });
            if (els.reopenReasonInput) {
                els.reopenReasonInput.value = '';
            }
            showFeedback(payload.message || 'Tiket berhasil dibuka kembali.', 'success');
            await Promise.all([selectTicket(state.selectedTicketId), loadTickets(true)]);
        } catch (err) {
            showFeedback(err.message || 'Gagal membuka kembali tiket.', 'error');
        } finally {
            state.isUpdatingStatus = false;
            els.reopenBtn.disabled = false;
        }
    }

    async function handleReplySubmit(event) {
        event.preventDefault();
        if (!state.selectedTicketId || state.isSubmittingReply || state.isCompressingPhoto) {
            return;
        }

        const text = els.replyInput ? els.replyInput.value.trim() : '';
        const hasPhoto = Boolean(state.pendingPhoto && state.pendingPhoto.file);
        if (text === '' && !hasPhoto) {
            showFeedback('Tulis balasan atau pilih foto terlebih dahulu.', 'error');
            return;
        }

        state.isSubmittingReply = true;
        els.replySubmitBtn.disabled = true;

        try {
            const url = replaceUrlParam(endpoints.ticket_message_template, '__TICKET_ID__', state.selectedTicketId);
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

            const payload = await requestJson(url, requestOpts);
            if (els.replyInput) {
                els.replyInput.value = '';
            }
            clearPendingPhoto();
            syncComposerUi();
            state.forceNextScrollToBottom = true;
            showFeedback(payload.message || 'Balasan berhasil dikirim.', 'success');
            await Promise.all([selectTicket(state.selectedTicketId), loadTickets(true)]);
        } catch (err) {
            showFeedback(err.message || 'Gagal mengirim balasan.', 'error');
        } finally {
            state.isSubmittingReply = false;
            els.replySubmitBtn.disabled = false;
        }
    }

    /* ── SELF-SERVICE AVAILABILITY & TELEGRAM ─────────────────────────── */
    function renderAvailabilityBadge(status) {
        const saved = status || 'offline';
        if (els.availabilitySelect) {
            els.availabilitySelect.value = saved;
        }
        if (els.agentStatusBadge) {
            els.agentStatusBadge.className = 'hc-cs-badge ' + (AVAILABILITY_BADGE_CLASS[saved] || 'hc-cs-badge-neutral');
            els.agentStatusBadge.textContent = 'Status Agen: ' + (AVAILABILITY_LABELS[saved] || saved);
        }
    }

    function renderTelegramState() {
        const tg = state.telegram || {};
        const connected = Boolean(tg.is_connected);

        if (tg.availability_status) {
            renderAvailabilityBadge(tg.availability_status);
        }

        if (els.tgHeaderBadge) {
            els.tgHeaderBadge.className = 'hc-cs-badge ' + (connected ? 'hc-cs-badge-success' : 'hc-cs-badge-warning');
            els.tgHeaderBadge.textContent = connected
                ? ('Telegram Terhubung' + (tg.telegram_username ? ' (' + tg.telegram_username + ')' : ''))
                : 'Telegram Belum Terhubung';
        }

        if (els.tgStatusText) {
            els.tgStatusText.className = 'hc-cs-badge ' + (connected ? 'hc-cs-badge-success' : 'hc-cs-badge-warning');
            els.tgStatusText.textContent = connected ? 'Terhubung' : 'Belum Terhubung';
        }

        if (els.tgMetaText) {
            if (connected) {
                els.tgMetaText.textContent = 'Terhubung ke akun ' + (tg.telegram_username || 'Telegram')
                    + ' sejak ' + formatDateTime(tg.telegram_verified_at) + '.';
            } else {
                els.tgMetaText.textContent = 'Hubungkan Telegram Anda untuk menerima notifikasi tiket baru dan membalas lewat Reply Telegram.';
            }
        }

        if (els.tgDisconnectBtn) {
            els.tgDisconnectBtn.classList.toggle('hc-cs-hidden', !connected);
        }

        if (els.tgCodeContainer) {
            if (tg.has_pending_code && tg.start_command) {
                els.tgCodeContainer.classList.remove('hc-cs-hidden');
                els.tgCommandText.textContent = tg.start_command;
                els.tgExpiresText.textContent = 'Berlaku hingga: ' + formatDateTime(tg.verification_expires_at);
                if (els.tgDeepLink) {
                    els.tgDeepLink.href = tg.deep_link || tg.bot_url || '#';
                }
            } else {
                els.tgCodeContainer.classList.add('hc-cs-hidden');
            }
        }
    }

    async function generateTelegramCode() {
        if (state.isGeneratingCode) {
            return;
        }
        state.isGeneratingCode = true;
        els.tgGenerateBtn.disabled = true;

        try {
            const payload = await requestJson(endpoints.telegram_generate_code, {
                method: 'POST',
                body: JSON.stringify({ ttl_minutes: 15 }),
            });
            state.telegram = payload.data || {};
            renderTelegramState();
            showFeedback(payload.message || 'Kode verifikasi Telegram dibuat.', 'success');
        } catch (err) {
            showFeedback(err.message || 'Gagal membuat kode verifikasi Telegram.', 'error');
        } finally {
            state.isGeneratingCode = false;
            els.tgGenerateBtn.disabled = false;
        }
    }

    async function refreshTelegramStatus() {
        els.tgCheckBtn.disabled = true;
        try {
            const payload = await requestJson(endpoints.telegram_status, { method: 'GET' });
            state.telegram = payload.data || {};
            renderTelegramState();
            showFeedback(payload.message || 'Status Telegram diperbarui.', 'success');
        } catch (err) {
            showFeedback(err.message || 'Gagal memeriksa status Telegram.', 'error');
        } finally {
            els.tgCheckBtn.disabled = false;
        }
    }

    async function disconnectOwnTelegram() {
        if (!endpoints.telegram_disconnect || state.isDisconnectingTelegram) {
            return;
        }
        state.isDisconnectingTelegram = true;
        if (els.tgDisconnectBtn) {
            els.tgDisconnectBtn.disabled = true;
        }

        try {
            const payload = await requestJson(endpoints.telegram_disconnect, { method: 'DELETE' });
            state.telegram = payload.data || {};
            renderTelegramState();
            showFeedback(payload.message || 'Koneksi Telegram Anda berhasil diputus.', 'success');
        } catch (err) {
            showFeedback(err.message || 'Gagal memutuskan koneksi Telegram.', 'error');
        } finally {
            state.isDisconnectingTelegram = false;
            if (els.tgDisconnectBtn) {
                els.tgDisconnectBtn.disabled = false;
            }
        }
    }

    async function updateAgentAvailability(nextStatus) {
        if (!els.availabilitySelect || !endpoints.agent_availability) {
            return;
        }
        const prevStatus = state.telegram && state.telegram.availability_status
            ? state.telegram.availability_status
            : 'online';

        els.availabilitySelect.disabled = true;
        try {
            const payload = await requestJson(endpoints.agent_availability, {
                method: 'PATCH',
                body: JSON.stringify({ availability_status: nextStatus }),
            });
            const saved = (payload.data && payload.data.availability_status) ? payload.data.availability_status : nextStatus;
            state.telegram.availability_status = saved;
            renderAvailabilityBadge(saved);
            showFeedback(payload.message || 'Status ketersediaan CS diperbarui.', 'success');
        } catch (err) {
            els.availabilitySelect.value = prevStatus;
            showFeedback(err.message || 'Gagal memperbarui status ketersediaan CS.', 'error');
        } finally {
            els.availabilitySelect.disabled = false;
        }
    }

    /* ── HUBIN SETTINGS: TAMBAHKAN AKSES MENU & KELOLA AGEN ───────────── */
    function closeSettingsDropdown() {
        if (els.settingsMenu) {
            els.settingsMenu.classList.add('hc-cs-hidden');
        }
        if (els.settingsBtn) {
            els.settingsBtn.setAttribute('aria-expanded', 'false');
        }
    }

    function toggleSettingsDropdown() {
        if (!els.settingsMenu || !els.settingsBtn) {
            return;
        }
        const isOpen = !els.settingsMenu.classList.contains('hc-cs-hidden');
        els.settingsMenu.classList.toggle('hc-cs-hidden', isOpen);
        els.settingsBtn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
    }

    function switchModalTab(tabName) {
        state.modalTab = tabName === 'list' ? 'list' : 'add';
        const isAdd = state.modalTab === 'add';

        if (els.modalTabAdd) {
            els.modalTabAdd.classList.toggle('is-active', isAdd);
            els.modalTabAdd.setAttribute('aria-selected', isAdd ? 'true' : 'false');
        }
        if (els.modalTabList) {
            els.modalTabList.classList.toggle('is-active', !isAdd);
            els.modalTabList.setAttribute('aria-selected', !isAdd ? 'true' : 'false');
        }
        if (els.modalPaneAdd) els.modalPaneAdd.classList.toggle('hc-cs-hidden', !isAdd);
        if (els.modalPaneList) els.modalPaneList.classList.toggle('hc-cs-hidden', isAdd);
    }

    function openSettingsModal(initialTab) {
        if (!canManageAgents || !els.settingsModal) {
            return;
        }
        closeSettingsDropdown();
        showModalFeedback('', 'success');
        switchModalTab(initialTab || 'add');
        els.settingsModal.classList.remove('hc-cs-hidden');
        loadManagedAgents();
    }

    function closeSettingsModal() {
        if (els.settingsModal) {
            els.settingsModal.classList.add('hc-cs-hidden');
        }
    }

    function renderRoleDropdownOptions() {
        if (!els.grantRoleSelect) {
            return;
        }
        const prevVal = els.grantRoleSelect.value;
        els.grantRoleSelect.textContent = '';

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = '-- Pilih role terdaftar --';
        els.grantRoleSelect.appendChild(defaultOpt);

        state.registeredRoles.forEach(function (roleItem) {
            const opt = document.createElement('option');
            opt.value = roleItem.value;
            opt.textContent = roleItem.label + ' (' + roleItem.users_count + ' akun aktif)';
            els.grantRoleSelect.appendChild(opt);
        });

        if (prevVal && state.registeredRoles.some(function (r) { return r.value === prevVal; })) {
            els.grantRoleSelect.value = prevVal;
        }
    }

    function syncAgentFilterSelect() {
        if (!els.agentFilterSelect) {
            return;
        }
        const prevVal = els.agentFilterSelect.value;
        els.agentFilterSelect.textContent = '';

        [
            { value: '', label: 'Semua Agen & Antrean' },
            { value: 'unassigned', label: 'Belum Ditugaskan CS' },
        ].forEach(function (base) {
            const opt = document.createElement('option');
            opt.value = base.value;
            opt.textContent = base.label;
            els.agentFilterSelect.appendChild(opt);
        });

        state.managedAgents.forEach(function (agent) {
            const opt = document.createElement('option');
            opt.value = String(agent.id);
            opt.textContent = agent.display_name + (agent.is_active ? '' : ' (Nonaktif)');
            els.agentFilterSelect.appendChild(opt);
        });

        els.agentFilterSelect.value = prevVal;
    }

    function renderSelectedCandidateCard() {
        const user = state.selectedCandidate;
        if (!els.grantStepConfirm || !els.grantSelectedCard || !els.grantDisplayNameInput) {
            return;
        }

        if (!user) {
            els.grantStepConfirm.classList.add('hc-cs-hidden');
            els.grantSelectedCard.textContent = '';
            return;
        }

        els.grantStepConfirm.classList.remove('hc-cs-hidden');
        els.grantSelectedCard.textContent = '';

        const header = document.createElement('div');
        header.style.display = 'flex';
        header.style.flexWrap = 'wrap';
        header.style.alignItems = 'center';
        header.style.gap = '0.45rem';

        const nameEl = document.createElement('strong');
        nameEl.textContent = user.name || '-';
        header.appendChild(nameEl);
        header.appendChild(createBadge('Role asli: ' + (user.role || '-'), 'hc-cs-badge-info'));
        els.grantSelectedCard.appendChild(header);

        const metaEl = document.createElement('div');
        metaEl.className = 'hc-cs-candidate-meta';
        metaEl.textContent = 'NIP: ' + (user.nip || '-') + '  |  Email: ' + (user.email || '-');
        els.grantSelectedCard.appendChild(metaEl);

        const initialDisplay = (user.existing_agent && user.existing_agent.display_name)
            ? user.existing_agent.display_name
            : (user.name || '');
        els.grantDisplayNameInput.value = initialDisplay;
    }

    function renderCandidateList() {
        if (!els.grantCandidatesList) {
            return;
        }
        els.grantCandidatesList.textContent = '';

        if (state.isLoadingCandidates) {
            const loading = document.createElement('div');
            loading.className = 'hc-cs-form-hint';
            loading.textContent = 'Mencari akun pengguna yang memenuhi syarat...';
            els.grantCandidatesList.appendChild(loading);
            return;
        }

        if (!state.candidates.length) {
            const empty = document.createElement('div');
            empty.className = 'hc-cs-form-hint';
            empty.textContent = 'Tidak ditemukan akun aktif pada role ini yang sesuai pencarian.';
            els.grantCandidatesList.appendChild(empty);
            return;
        }

        state.candidates.forEach(function (user) {
            const isAlreadyActive = user.registration_status === 'active';
            const isSelected = state.selectedCandidate && state.selectedCandidate.id === user.id;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'hc-cs-candidate-item' + (isSelected ? ' is-selected' : '');
            btn.disabled = isAlreadyActive;

            const left = document.createElement('div');
            const nameEl = document.createElement('div');
            nameEl.className = 'hc-cs-candidate-name';
            nameEl.textContent = user.name || '-';
            left.appendChild(nameEl);

            const metaEl = document.createElement('div');
            metaEl.className = 'hc-cs-candidate-meta';
            metaEl.textContent = 'NIP: ' + (user.nip || '-') + '  |  Email: ' + (user.email || '-');
            left.appendChild(metaEl);

            btn.appendChild(left);

            if (isAlreadyActive) {
                const csLabel = (user.existing_agent && user.existing_agent.display_name)
                    ? ('Sudah Aktif (' + user.existing_agent.display_name + ')')
                    : 'Sudah Aktif';
                btn.appendChild(createBadge(csLabel, 'hc-cs-badge-success'));
            } else if (user.registration_status === 'inactive') {
                btn.appendChild(createBadge('Nonaktif (Dapat Diaktifkan)', 'hc-cs-badge-warning'));
            } else {
                btn.appendChild(createBadge('Pilih Akun', 'hc-cs-badge-info'));
            }

            if (!isAlreadyActive) {
                btn.addEventListener('click', function () {
                    state.selectedCandidate = user;
                    renderCandidateList();
                    renderSelectedCandidateCard();
                    if (els.grantDisplayNameInput) {
                        els.grantDisplayNameInput.focus();
                    }
                });
            }

            els.grantCandidatesList.appendChild(btn);
        });
    }

    async function searchCandidates() {
        if (!canManageAgents || !endpoints.hubin_agents_candidates || !els.grantRoleSelect) {
            return;
        }
        const selectedRole = els.grantRoleSelect.value.trim();
        if (!selectedRole) {
            state.candidates = [];
            renderCandidateList();
            return;
        }

        state.isLoadingCandidates = true;
        renderCandidateList();

        try {
            const params = new URLSearchParams();
            params.set('role', selectedRole);
            params.set('limit', '30');
            const q = els.grantSearchInput ? els.grantSearchInput.value.trim() : '';
            if (q !== '') {
                params.set('q', q);
            }

            const payload = await requestJson(endpoints.hubin_agents_candidates + '?' + params.toString(), { method: 'GET' });
            state.candidates = Array.isArray(payload.data) ? payload.data : [];
            if (payload.meta && Array.isArray(payload.meta.registered_roles)) {
                state.registeredRoles = payload.meta.registered_roles;
                renderRoleDropdownOptions();
            }
        } catch (err) {
            state.candidates = [];
            showModalFeedback(err.message || 'Gagal memuat daftar akun kandidat.', 'error');
        } finally {
            state.isLoadingCandidates = false;
            renderCandidateList();
        }
    }

    function renderGrantedAgentsList() {
        if (els.modalAgentsCount) {
            els.modalAgentsCount.textContent = String(state.managedAgents.length);
        }

        if (els.agentsSummaryWrap) {
            els.agentsSummaryWrap.textContent = '';
            const sum = state.agentsSummary || {};
            [
                { label: 'Total Agen: ' + (sum.total ?? state.managedAgents.length), cls: 'hc-cs-badge-neutral' },
                { label: 'Aktif: ' + (sum.active ?? 0), cls: 'hc-cs-badge-success' },
                { label: 'Online: ' + (sum.online ?? 0), cls: 'hc-cs-badge-info' },
                { label: 'Sibuk: ' + (sum.busy ?? 0), cls: 'hc-cs-badge-warning' },
                { label: 'Telegram Terhubung: ' + (sum.telegram_connected ?? 0), cls: 'hc-cs-badge-success' },
            ].forEach(function (pill) {
                els.agentsSummaryWrap.appendChild(createBadge(pill.label, pill.cls));
            });
        }

        if (!els.grantedAgentsList) {
            return;
        }
        els.grantedAgentsList.textContent = '';

        if (state.isLoadingAgents && !state.managedAgents.length) {
            const loading = document.createElement('div');
            loading.className = 'hc-cs-form-hint';
            loading.textContent = 'Memuat daftar akses agen CS...';
            els.grantedAgentsList.appendChild(loading);
            return;
        }

        if (!state.managedAgents.length) {
            const empty = document.createElement('div');
            empty.className = 'hc-cs-form-hint';
            empty.textContent = 'Belum ada agen Customer Service yang terdaftar.';
            els.grantedAgentsList.appendChild(empty);
            return;
        }

        state.managedAgents.forEach(function (agent) {
            const card = document.createElement('div');
            card.className = 'hc-cs-agent-card';

            const head = document.createElement('div');
            head.className = 'hc-cs-agent-card-head';

            const titleWrap = document.createElement('div');
            const nameEl = document.createElement('div');
            nameEl.className = 'hc-cs-candidate-name';
            nameEl.textContent = agent.display_name || '-';
            titleWrap.appendChild(nameEl);

            const metaEl = document.createElement('div');
            metaEl.className = 'hc-cs-candidate-meta';
            if (agent.user) {
                metaEl.textContent = 'Akun WebPKL: ' + agent.user.name
                    + '  |  Role: ' + agent.user.role
                    + '  |  NIP: ' + (agent.user.nip || '-')
                    + '  |  Email: ' + (agent.user.email || '-');
            } else {
                metaEl.textContent = 'Akun WebPKL belum tertaut';
            }
            titleWrap.appendChild(metaEl);
            head.appendChild(titleWrap);

            const pills = document.createElement('div');
            pills.className = 'hc-cs-meta-pills';
            pills.style.marginTop = '0';
            pills.appendChild(createBadge(
                agent.is_active ? 'Akses Aktif' : 'Nonaktif',
                agent.is_active ? 'hc-cs-badge-success' : 'hc-cs-badge-danger'
            ));
            pills.appendChild(createBadge(
                AVAILABILITY_LABELS[agent.availability_status] || agent.availability_status,
                AVAILABILITY_BADGE_CLASS[agent.availability_status] || 'hc-cs-badge-neutral'
            ));
            pills.appendChild(createBadge(
                agent.telegram_connected
                    ? ('Telegram: ' + (agent.telegram_username || 'Terhubung'))
                    : 'Telegram Belum Terhubung',
                agent.telegram_connected ? 'hc-cs-badge-success' : 'hc-cs-badge-warning'
            ));
            pills.appendChild(createBadge(
                'Tiket Aktif: ' + String(agent.active_tickets_count ?? 0),
                'hc-cs-badge-neutral'
            ));
            head.appendChild(pills);
            card.appendChild(head);

            const editRow = document.createElement('div');
            editRow.className = 'hc-cs-agent-edit-row';

            const nameInput = document.createElement('input');
            nameInput.type = 'text';
            nameInput.className = 'hc-cs-input';
            nameInput.maxLength = 120;
            nameInput.value = agent.display_name || '';
            nameInput.setAttribute('aria-label', 'Nama tampilan agen ' + (agent.display_name || ''));
            editRow.appendChild(nameInput);

            const saveNameBtn = document.createElement('button');
            saveNameBtn.type = 'button';
            saveNameBtn.className = 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-primary';
            saveNameBtn.textContent = 'Simpan Nama';
            saveNameBtn.addEventListener('click', function () {
                handleUpdateManagedAgent(agent.id, { display_name: nameInput.value.trim() }, saveNameBtn);
            });
            editRow.appendChild(saveNameBtn);

            const toggleActiveBtn = document.createElement('button');
            toggleActiveBtn.type = 'button';
            toggleActiveBtn.className = agent.is_active
                ? 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-danger-outline'
                : 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-accent';
            toggleActiveBtn.textContent = agent.is_active ? 'Nonaktifkan Akses' : 'Aktifkan Kembali';
            toggleActiveBtn.addEventListener('click', function () {
                handleUpdateManagedAgent(agent.id, { is_active: !agent.is_active }, toggleActiveBtn);
            });
            editRow.appendChild(toggleActiveBtn);

            if (agent.telegram_connected && endpoints.hubin_agents_tg_disconnect_template) {
                const tgDisconnectBtn = document.createElement('button');
                tgDisconnectBtn.type = 'button';
                tgDisconnectBtn.className = 'hc-cs-btn hc-cs-btn-sm hc-cs-btn-danger-outline';
                tgDisconnectBtn.textContent = 'Putus Telegram';
                tgDisconnectBtn.addEventListener('click', function () {
                    handleDisconnectManagedAgentTelegram(agent.id, tgDisconnectBtn);
                });
                editRow.appendChild(tgDisconnectBtn);
            }

            card.appendChild(editRow);
            els.grantedAgentsList.appendChild(card);
        });
    }

    async function loadManagedAgents() {
        if (!canManageAgents || !endpoints.hubin_agents_index) {
            return;
        }
        state.isLoadingAgents = true;
        renderGrantedAgentsList();

        try {
            const payload = await requestJson(endpoints.hubin_agents_index, { method: 'GET' });
            const data = payload.data || {};
            state.managedAgents = Array.isArray(data.agents) ? data.agents : [];
            state.agentsSummary = (data.summary && data.summary.agents) ? data.summary.agents : {};
            if (Array.isArray(data.registered_roles)) {
                state.registeredRoles = data.registered_roles;
                renderRoleDropdownOptions();
            }
            syncAgentFilterSelect();
            renderGrantedAgentsList();
        } catch (err) {
            showModalFeedback(err.message || 'Gagal memuat daftar agen CS.', 'error');
        } finally {
            state.isLoadingAgents = false;
            renderGrantedAgentsList();
        }
    }

    async function handleGrantAccessSubmit() {
        if (!canManageAgents || !endpoints.hubin_agents_store || state.isSubmittingGrant) {
            return;
        }
        if (!state.selectedCandidate) {
            showModalFeedback('Silakan pilih akun pengguna terlebih dahulu.', 'error');
            return;
        }

        const displayName = els.grantDisplayNameInput ? els.grantDisplayNameInput.value.trim() : '';
        if (displayName.length < 2) {
            showModalFeedback('Nama tampilan CS minimal 2 karakter.', 'error');
            return;
        }

        state.isSubmittingGrant = true;
        if (els.grantSubmitBtn) els.grantSubmitBtn.disabled = true;

        try {
            const payload = await requestJson(endpoints.hubin_agents_store, {
                method: 'POST',
                body: JSON.stringify({
                    user_id: state.selectedCandidate.id,
                    display_name: displayName,
                }),
            });

            state.selectedCandidate = null;
            renderSelectedCandidateCard();
            showModalFeedback(payload.message || 'Akses agen CS berhasil diberikan.', 'success');
            await Promise.all([loadManagedAgents(), searchCandidates()]);
        } catch (err) {
            showModalFeedback(err.message || 'Gagal memberikan akses agen CS.', 'error');
        } finally {
            state.isSubmittingGrant = false;
            if (els.grantSubmitBtn) els.grantSubmitBtn.disabled = false;
        }
    }

    async function handleUpdateManagedAgent(agentId, bodyPayload, triggerBtn) {
        if (!canManageAgents || !endpoints.hubin_agents_update_template) {
            return;
        }
        if (bodyPayload.display_name !== undefined && bodyPayload.display_name.length < 2) {
            showModalFeedback('Nama tampilan agen minimal 2 karakter.', 'error');
            return;
        }

        if (triggerBtn) triggerBtn.disabled = true;
        try {
            const url = replaceUrlParam(endpoints.hubin_agents_update_template, '__AGENT_ID__', agentId);
            const payload = await requestJson(url, {
                method: 'PATCH',
                body: JSON.stringify(bodyPayload),
            });
            showModalFeedback(payload.message || 'Data agen diperbarui.', 'success');
            await loadManagedAgents();
            if (state.ticketScope === 'all') {
                loadTickets(true);
            }
        } catch (err) {
            showModalFeedback(err.message || 'Gagal memperbarui data agen.', 'error');
        } finally {
            if (triggerBtn) triggerBtn.disabled = false;
        }
    }

    async function handleDisconnectManagedAgentTelegram(agentId, triggerBtn) {
        if (!canManageAgents || !endpoints.hubin_agents_tg_disconnect_template) {
            return;
        }
        if (triggerBtn) triggerBtn.disabled = true;

        try {
            const url = replaceUrlParam(endpoints.hubin_agents_tg_disconnect_template, '__AGENT_ID__', agentId);
            const payload = await requestJson(url, { method: 'DELETE' });
            showModalFeedback(payload.message || 'Koneksi Telegram agen berhasil diputus.', 'success');
            await loadManagedAgents();
        } catch (err) {
            showModalFeedback(err.message || 'Gagal memutuskan Telegram agen.', 'error');
        } finally {
            if (triggerBtn) triggerBtn.disabled = false;
        }
    }

    /* ── EVENT LISTENERS ──────────────────────────────────────────────── */
    if (els.searchInput) {
        els.searchInput.addEventListener('input', function () {
            clearTimeout(state.searchTimer);
            state.searchTimer = setTimeout(function () {
                loadTickets(true);
            }, 300);
        });
    }

    if (els.statusFilter) {
        els.statusFilter.addEventListener('change', function () {
            loadTickets(true);
        });
    }

    if (els.agentFilterSelect) {
        els.agentFilterSelect.addEventListener('change', function () {
            loadTickets(true);
        });
    }

    if (els.scopeMineBtn && els.scopeAllBtn && canManageAgents) {
        els.scopeMineBtn.addEventListener('click', function () {
            if (state.ticketScope === 'mine') return;
            state.ticketScope = 'mine';
            els.scopeMineBtn.classList.add('is-active');
            els.scopeMineBtn.setAttribute('aria-selected', 'true');
            els.scopeAllBtn.classList.remove('is-active');
            els.scopeAllBtn.setAttribute('aria-selected', 'false');
            if (els.agentFilterSelect) {
                els.agentFilterSelect.classList.add('hc-cs-hidden');
            }
            closeMobileDetail();
            loadTickets(false);
        });

        els.scopeAllBtn.addEventListener('click', function () {
            if (state.ticketScope === 'all') return;
            state.ticketScope = 'all';
            els.scopeAllBtn.classList.add('is-active');
            els.scopeAllBtn.setAttribute('aria-selected', 'true');
            els.scopeMineBtn.classList.remove('is-active');
            els.scopeMineBtn.setAttribute('aria-selected', 'false');
            if (els.agentFilterSelect) {
                els.agentFilterSelect.classList.remove('hc-cs-hidden');
            }
            if (!state.managedAgents.length) {
                loadManagedAgents();
            }
            closeMobileDetail();
            loadTickets(false);
        });
    }

    if (els.refreshBtn) {
        els.refreshBtn.addEventListener('click', function () {
            loadTickets(true);
            if (state.selectedTicketId) {
                selectTicket(state.selectedTicketId, false);
            }
        });
    }

    if (els.mobileBackBtn) {
        els.mobileBackBtn.addEventListener('click', closeMobileDetail);
    }

    if (els.mobileInfoToggle) {
        els.mobileInfoToggle.addEventListener('click', function () {
            toggleMobileInfoDrawer();
        });
    }

    if (els.thread) {
        els.thread.addEventListener('scroll', function () {
            const nearBottom = (els.thread.scrollHeight - els.thread.scrollTop - els.thread.clientHeight) < 84;
            if (nearBottom && els.newMsgBtn) {
                els.newMsgBtn.classList.add('hc-cs-hidden');
            }
        }, { passive: true });
    }

    if (els.newMsgBtn && els.thread) {
        els.newMsgBtn.addEventListener('click', function () {
            els.thread.scrollTo({
                top: els.thread.scrollHeight,
                behavior: 'smooth',
            });
            els.newMsgBtn.classList.add('hc-cs-hidden');
        });
    }

    if (els.replyForm) {
        els.replyForm.addEventListener('submit', handleReplySubmit);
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
                handleCsPhotoSelected(file);
            }
        });
    }

    if (els.photoClearBtn) {
        els.photoClearBtn.addEventListener('click', clearPendingPhoto);
    }

    if (els.replyInput) {
        els.replyInput.addEventListener('input', syncComposerUi);
        els.replyInput.addEventListener('focus', function () {
            setTimeout(function () {
                syncVisualViewportHeight();
                if (els.thread) {
                    const nearBottom = (els.thread.scrollHeight - els.thread.scrollTop - els.thread.clientHeight) < 120;
                    if (nearBottom) {
                        els.thread.scrollTop = els.thread.scrollHeight;
                    }
                }
            }, 160);
        });
        syncComposerUi();
    }

    if (els.reopenBtn) {
        els.reopenBtn.addEventListener('click', handleReopenTicket);
    }

    if (els.tgToggleBtn && els.tgPanel) {
        els.tgToggleBtn.addEventListener('click', function () {
            els.tgPanel.classList.toggle('hc-cs-hidden');
        });
    }

    if (els.availabilitySelect) {
        els.availabilitySelect.addEventListener('change', function () {
            updateAgentAvailability(els.availabilitySelect.value);
        });
    }

    if (els.tgGenerateBtn) {
        els.tgGenerateBtn.addEventListener('click', generateTelegramCode);
    }

    if (els.tgCheckBtn) {
        els.tgCheckBtn.addEventListener('click', refreshTelegramStatus);
    }

    if (els.tgDisconnectBtn) {
        els.tgDisconnectBtn.addEventListener('click', disconnectOwnTelegram);
    }

    if (els.tgCopyBtn) {
        els.tgCopyBtn.addEventListener('click', async function () {
            const cmd = els.tgCommandText ? els.tgCommandText.textContent || '' : '';
            if (!cmd) {
                return;
            }
            try {
                await navigator.clipboard.writeText(cmd);
                const originalText = els.tgCopyBtn.textContent;
                els.tgCopyBtn.textContent = 'Tersalin';
                setTimeout(function () {
                    els.tgCopyBtn.textContent = originalText;
                }, 1800);
                showFeedback('Perintah verifikasi disalin ke clipboard.', 'success');
            } catch (e) {
                showFeedback('Salin manual perintah: ' + cmd, 'success');
            }
        });
    }

    /* Hubin Settings Dropdown & Modal Listeners */
    if (canManageAgents) {
        if (els.settingsBtn) {
            els.settingsBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleSettingsDropdown();
            });
        }

        if (els.openAddAccessBtn) {
            els.openAddAccessBtn.addEventListener('click', function () {
                openSettingsModal('add');
            });
        }

        if (els.openGrantedListBtn) {
            els.openGrantedListBtn.addEventListener('click', function () {
                openSettingsModal('list');
            });
        }

        if (els.modalCloseBtn) {
            els.modalCloseBtn.addEventListener('click', closeSettingsModal);
        }

        if (els.settingsModal) {
            els.settingsModal.addEventListener('click', function (e) {
                if (e.target === els.settingsModal) {
                    closeSettingsModal();
                }
            });
        }

        if (els.modalTabAdd) {
            els.modalTabAdd.addEventListener('click', function () {
                switchModalTab('add');
            });
        }

        if (els.modalTabList) {
            els.modalTabList.addEventListener('click', function () {
                switchModalTab('list');
                loadManagedAgents();
            });
        }

        if (els.grantRoleSelect) {
            els.grantRoleSelect.addEventListener('change', function () {
                state.selectedCandidate = null;
                renderSelectedCandidateCard();
                if (els.grantSearchInput) {
                    els.grantSearchInput.value = '';
                }
                const hasRole = els.grantRoleSelect.value.trim() !== '';
                if (els.grantStepSearch) {
                    els.grantStepSearch.classList.toggle('hc-cs-hidden', !hasRole);
                }
                if (hasRole) {
                    searchCandidates();
                    if (els.grantSearchInput) {
                        els.grantSearchInput.focus();
                    }
                }
            });
        }

        if (els.grantSearchInput) {
            els.grantSearchInput.addEventListener('input', function () {
                clearTimeout(state.candidateSearchTimer);
                state.candidateSearchTimer = setTimeout(searchCandidates, 250);
            });
        }

        if (els.grantResetBtn) {
            els.grantResetBtn.addEventListener('click', function () {
                state.selectedCandidate = null;
                renderSelectedCandidateCard();
                renderCandidateList();
                if (els.grantSearchInput) {
                    els.grantSearchInput.focus();
                }
            });
        }

        if (els.grantSubmitBtn) {
            els.grantSubmitBtn.addEventListener('click', handleGrantAccessSubmit);
        }

        document.addEventListener('click', function (e) {
            if (els.settingsDropdown && !els.settingsDropdown.contains(e.target)) {
                closeSettingsDropdown();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSettingsDropdown();
                if (els.settingsModal && !els.settingsModal.classList.contains('hc-cs-hidden')) {
                    closeSettingsModal();
                }
            }
        });
    }

    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', syncVisualViewportHeight, { passive: true });
        window.visualViewport.addEventListener('scroll', syncVisualViewportHeight, { passive: true });
    }

    window.addEventListener('resize', syncVisualViewportHeight, { passive: true });

    document.addEventListener('hc:message-menu-closed', function () {
        if (state.selectedDetail && state.editingMessageId === null) {
            renderTicketDetail();
        }
    });

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden && shouldPollChat()) {
            selectTicket(state.selectedTicketId, true);
        }
        syncChatPolling();
    });

    window.addEventListener('webpkl:help-notif-updated', function () {
        if (isRegisteredCs || (canManageAgents && canMonitorTickets)) {
            loadTickets(true, { silent: true });
            if (shouldPollChat()) {
                selectTicket(state.selectedTicketId, true);
            }
        }
    });

    function applyScopeUiState(targetScope) {
        state.ticketScope = targetScope === 'all' && canManageAgents ? 'all' : 'mine';
        if (els.scopeMineBtn) {
            const isMine = state.ticketScope === 'mine';
            els.scopeMineBtn.classList.toggle('is-active', isMine);
            els.scopeMineBtn.setAttribute('aria-selected', isMine ? 'true' : 'false');
        }
        if (els.scopeAllBtn) {
            const isAll = state.ticketScope === 'all';
            els.scopeAllBtn.classList.toggle('is-active', isAll);
            els.scopeAllBtn.setAttribute('aria-selected', isAll ? 'true' : 'false');
        }
        if (els.agentFilterSelect) {
            els.agentFilterSelect.classList.toggle('hc-cs-hidden', state.ticketScope !== 'all');
        }
    }

    window.__hcCsOpenTicketFromNotification = async function (ticketId, useAllScope) {
        const numericId = Number(ticketId || 0);
        if (!numericId || !endpoints.tickets_index) {
            return;
        }
        const desiredScope = useAllScope && canManageAgents ? 'all' : (isRegisteredCs ? 'mine' : 'all');
        applyScopeUiState(desiredScope);
        if (desiredScope === 'all' && canManageAgents && !state.managedAgents.length) {
            loadManagedAgents();
        }
        await loadTickets(false);
        await selectTicket(numericId, false);
    };

    if (isRegisteredCs || (canManageAgents && canMonitorTickets)) {
        syncVisualViewportHeight();
        if (isRegisteredCs) {
            renderTelegramState();
        }
        applyScopeUiState(state.ticketScope);
        loadTickets(false).then(function () {
            if (initialRequestedTicketId > 0) {
                selectTicket(initialRequestedTicketId, false);
            }
        });
    }

    if (canManageAgents) {
        loadManagedAgents();
    }
})();
