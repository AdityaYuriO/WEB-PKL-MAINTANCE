<div id="hc-stu-app" class="hc-stu-shell">
    {{-- Navbar Khusus Student Help Center (Menggantikan Global Navbar & Bottom Nav) --}}
    <header class="hc-stu-topbar" role="banner">
        <div class="hc-stu-topbar-inner">
            <div class="hc-stu-topbar-left">
                <button
                    type="button"
                    id="hc-stu-nav-back"
                    class="hc-stu-topbar-back"
                    aria-label="Kembali ke halaman sebelumnya"
                    title="Kembali"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 19-7-7 7-7"/>
                        <path d="M19 12H5"/>
                    </svg>
                </button>
                <span id="hc-stu-topbar-title" class="hc-stu-topbar-title">Pusat Bantuan</span>
            </div>

            <div class="hc-stu-topbar-right">
                @if (!empty($isPublicHelpCenter))
                    <button type="button" id="hc-stu-anon-clear-btn" class="hc-stu-btn hc-stu-btn-ghost hc-stu-btn-sm hc-stu-hidden" title="Hapus riwayat percakapan pada browser ini">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18"/>
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                        </svg>
                        <span>Hapus Riwayat</span>
                    </button>
                @endif
                <button type="button" id="hc-stu-history-toggle" class="hc-stu-btn hc-stu-btn-ghost hc-stu-btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                        <path d="M12 7v5l4 2"/>
                    </svg>
                    <span>Riwayat</span>
                    <span id="hc-stu-header-ticket-count" class="hc-stu-count-pill">0</span>
                </button>
            </div>
        </div>
    </header>

    <main class="hc-stu-main">
        <div class="hc-stu-container">
            {{-- 1 & 2. Header Pusat Bantuan + Akses FAQ --}}
            <section id="hc-stu-hero" class="hc-stu-hero" aria-label="Ringkasan Pusat Bantuan">
                <div class="hc-stu-hero-card hc-stu-card">
                    <div class="hc-stu-hero-content">
                    </div>
                    <button type="button" id="hc-stu-open-faq-btn" class="hc-stu-faq-entry-btn">
                        <span class="hc-stu-faq-entry-left">
                            <span class="hc-stu-faq-entry-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                    <path d="M12 17h.01"/>
                                </svg>
                            </span>
                            <span class="hc-stu-faq-entry-text">
                                <span class="hc-stu-faq-entry-title">Pertanyaan Umum (FAQ)</span>
                                <span class="hc-stu-faq-entry-desc">Temukan panduan &amp; jawaban cepat sebelum menghubungi CS</span>
                            </span>
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            </section>

            <div id="hc-stu-feedback" class="hc-stu-alert hc-stu-hidden" role="status" aria-live="polite"></div>

            {{-- Daftar Tiket Aktif (Semua status selain closed tampil di halaman awal) --}}
            <section id="hc-stu-active-section" class="hc-stu-active-section{{ empty($hasActiveTickets) ? ' hc-stu-hidden' : '' }}" aria-label="Percakapan bantuan aktif">
                <div class="hc-stu-section-head">
                    <div>
                        <h2 class="hc-stu-section-title">Percakapan Aktif</h2>
                        <p class="hc-stu-section-desc">Tiket yang masih berjalan akan tampil di sini hingga ditutup.</p>
                    </div>
                    <span id="hc-stu-active-count" class="hc-stu-count-pill">0</span>
                </div>
                <div id="hc-stu-active-list" class="hc-stu-ticket-list" aria-live="polite"></div>
            </section>

            {{-- 3 & 4. Halaman / Konten FAQ (tampil di halaman awal bila belum ada tiket aktif, atau sebagai halaman khusus via tombol FAQ) --}}
            <section id="hc-stu-section-faq" class="hc-stu-faq-section{{ !empty($hasActiveTickets) ? ' hc-stu-hidden' : '' }}" aria-label="Pertanyaan yang Sering Diajukan">
                <div class="hc-stu-card hc-stu-faq-shell">
                    <div class="hc-stu-faq-toolbar">
                        <div class="hc-stu-faq-toolbar-top">
                            <div class="hc-stu-search-wrap">
                                <span class="hc-stu-search-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"/>
                                        <path d="m21 21-4.3-4.3"/>
                                    </svg>
                                </span>
                                <input
                                    type="search"
                                    id="hc-stu-faq-search"
                                    class="hc-stu-input hc-stu-search-input"
                                    maxlength="120"
                                    placeholder="Cari pertanyaan atau kata kunci FAQ..."
                                    aria-label="Cari FAQ"
                                >
                                <button type="button" id="hc-stu-faq-search-clear" class="hc-stu-search-clear hc-stu-hidden" aria-label="Hapus pencarian">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18"/>
                                        <path d="m6 6 12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <div id="hc-stu-faq-carousel-controls" class="hc-stu-carousel-controls hc-stu-hidden">
                                <span id="hc-stu-faq-page-label" class="hc-stu-carousel-counter">1 / 1</span>
                                <div class="hc-stu-carousel-nav-group">
                                    <button type="button" id="hc-stu-faq-prev" class="hc-stu-icon-btn" aria-label="Daftar FAQ sebelumnya">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m15 18-6-6 6-6"/>
                                        </svg>
                                    </button>
                                    <button type="button" id="hc-stu-faq-next" class="hc-stu-icon-btn" aria-label="Daftar FAQ berikutnya">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m9 18 6-6-6-6"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="hc-stu-faq-categories" class="hc-stu-cat-row" role="tablist" aria-label="Kategori FAQ"></div>
                    </div>

                    <div class="hc-stu-faq-stage">
                        <div id="hc-stu-faq-track" class="hc-stu-faq-track" aria-live="polite"></div>
                        <div id="hc-stu-faq-dots" class="hc-stu-carousel-dots hc-stu-hidden" aria-label="Navigasi halaman FAQ"></div>
                    </div>
                </div>
            </section>

            {{-- 6. Area Form & Chat Customer Service (tersembunyi pada kondisi awal hingga tombol ditekan) --}}
            <section id="hc-stu-support-panel" class="hc-stu-support-section hc-stu-hidden" aria-label="Layanan Customer Service">
                <div class="hc-stu-card hc-stu-support-card">
                    <div class="hc-stu-support-topbar">
                        <div class="hc-stu-support-tabs" role="tablist" aria-label="Menu layanan Customer Service">
                            <button type="button" id="hc-stu-mode-create" class="hc-stu-support-tab is-active" role="tab" aria-selected="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    <path d="M12 7v6"/>
                                    <path d="M9 10h6"/>
                                </svg>
                                <span>Buat Tiket</span>
                            </button>
                            <button type="button" id="hc-stu-mode-tickets" class="hc-stu-support-tab" role="tab" aria-selected="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 9a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"/>
                                    <path d="M18 9h2a2 2 0 0 1 2 2v11l-4-4h-6a2 2 0 0 1-2-2v-1"/>
                                </svg>
                                <span>Riwayat Tiket</span>
                                <span id="hc-stu-ticket-count-badge" class="hc-stu-count-pill">0</span>
                            </button>
                        </div>

                        <button type="button" id="hc-stu-support-close" class="hc-stu-icon-btn" aria-label="Tutup panel layanan CS" title="Tutup panel">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/>
                                <path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div id="hc-stu-panel-feedback" class="hc-stu-alert hc-stu-hidden" role="status" aria-live="polite" style="margin: 0.75rem 1rem 0;"></div>

                    {{-- Sub-view A: Form Pembuatan Tiket Baru --}}
                    <div id="hc-stu-view-create" class="hc-stu-support-body">
                        <div class="hc-stu-view-intro">
                            <h5 class="hc-stu-panel-title">Hubungi Customer Service</h5>
                            <p class="hc-stu-panel-desc">
                                Tiket Anda akan diteruskan kepada Customer Service WebPKL yang tersedia untuk segera ditangani.
                            </p>
                        </div>

                        <form id="hc-stu-create-form" novalidate>
                            <div id="hc-stu-create-topic-wrap" class="hc-stu-form-group hc-stu-hidden">
                                <span class="hc-stu-label">Topik Terkait</span>
                                <div id="hc-stu-create-topic-pills" class="hc-stu-topic-row"></div>
                            </div>

                            <div class="hc-stu-form-group">
                                <label for="hc-stu-create-subject" class="hc-stu-label">Subject</label>
                                <input
                                    type="text"
                                    id="hc-stu-create-subject"
                                    name="subject"
                                    class="hc-stu-input"
                                    minlength="3"
                                    maxlength="180"
                                    placeholder="Tuliskan ringkasan kendala Anda..."
                                    required
                                >
                                <p id="hc-stu-subject-error" class="hc-stu-field-error hc-stu-hidden"></p>
                            </div>

                            <div class="hc-stu-form-group">
                                <div class="hc-stu-label-row">
                                    <label for="hc-stu-create-message" class="hc-stu-label" style="margin-bottom: 0;">Pesan</label>
                                    <span id="hc-stu-create-charcount" class="hc-stu-char-count">0 / 4000</span>
                                </div>
                                <textarea
                                    id="hc-stu-create-message"
                                    name="message"
                                    class="hc-stu-textarea"
                                    rows="4"
                                    maxlength="4000"
                                    placeholder="Jelaskan kendala yang Anda alami agar CS dapat membantu dengan cepat..."
                                    required
                                ></textarea>
                                <p id="hc-stu-message-error" class="hc-stu-field-error hc-stu-hidden"></p>
                            </div>

                            <div class="hc-stu-form-actions">
                                <button type="button" id="hc-stu-create-cancel" class="hc-stu-btn hc-stu-btn-ghost">
                                    Tutup
                                </button>
                                <button type="submit" id="hc-stu-create-submit" class="hc-stu-btn hc-stu-btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/>
                                        <path d="m21.854 2.147-10.94 10.939"/>
                                    </svg>
                                    <span id="hc-stu-create-submit-label">Kirim Tiket</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Sub-view B: Daftar Riwayat Tiket (Hanya tiket berstatus Ditutup / closed) --}}
                    <div id="hc-stu-view-tickets" class="hc-stu-support-body hc-stu-history-body hc-stu-hidden">
                        <div class="hc-stu-history-head">
                            <div>
                                <h5 class="hc-stu-history-heading">Riwayat Bantuan</h5>
                                <p class="hc-stu-history-subheading">Berisi percakapan bantuan yang telah ditutup dan selesai ditangani.</p>
                            </div>
                        </div>

                        <div class="hc-stu-list-controls">
                            <div class="hc-stu-list-search-row">
                                <div class="hc-stu-search-wrap hc-stu-ticket-search-wrap">
                                    <span class="hc-stu-search-icon" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"/>
                                            <path d="m21 21-4.3-4.3"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="search"
                                        id="hc-stu-ticket-search"
                                        class="hc-stu-input hc-stu-search-input"
                                        maxlength="120"
                                        placeholder="Cari riwayat tiket ditutup..."
                                        aria-label="Cari riwayat tiket"
                                    >
                                </div>
                                <div class="hc-stu-ticket-filter-actions">
                                    <select id="hc-stu-ticket-status" class="hc-stu-select hc-stu-status-select hc-stu-hidden" aria-label="Filter status tiket">
                                        <option value="closed" selected>Ditutup</option>
                                    </select>
                                    <button type="button" id="hc-stu-ticket-refresh" class="hc-stu-icon-btn" title="Muat ulang daftar riwayat" aria-label="Muat ulang daftar riwayat">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                            <path d="M21 3v5h-5"/>
                                            <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/>
                                            <path d="M8 16H3v5"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="hc-stu-ticket-list" class="hc-stu-ticket-list" aria-live="polite"></div>
                    </div>

                    {{-- Sub-view C: Ruang Chat Percakapan Tiket (Viewport-height flex + Sticky Composer) --}}
                    <div id="hc-stu-view-chat" class="hc-stu-chat-view hc-stu-hidden">
                        <div class="hc-stu-chat-header">
                            <div class="hc-stu-chat-nav">
                                <button type="button" id="hc-stu-chat-back" class="hc-stu-btn hc-stu-btn-ghost hc-stu-btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m12 19-7-7 7-7"/>
                                        <path d="M19 12H5"/>
                                    </svg>
                                    <span id="hc-stu-chat-back-label">Kembali</span>
                                </button>

                                <span id="hc-stu-chat-polling" class="hc-stu-badge hc-stu-badge-neutral hc-stu-hidden">
                                    Sinkronisasi aktif
                                </span>
                            </div>

                            <div class="hc-stu-chat-header-top">
                                <div class="hc-stu-chat-title-block">
                                    <div class="hc-stu-chat-badges">
                                        <span id="hc-stu-chat-number" class="hc-stu-badge hc-stu-badge-neutral hc-stu-mono">-</span>
                                        <span id="hc-stu-chat-category" class="hc-stu-badge hc-stu-badge-neutral">-</span>
                                    </div>
                                    <h5 id="hc-stu-chat-subject" class="hc-stu-chat-subject">-</h5>
                                </div>
                                <span id="hc-stu-chat-status" class="hc-stu-badge hc-stu-badge-neutral">-</span>
                            </div>

                            <div class="hc-stu-chat-info-row">
                                <span id="hc-stu-chat-cs">-</span>
                                <span aria-hidden="true">&bull;</span>
                                <span id="hc-stu-chat-time">-</span>
                            </div>

                            <div id="hc-stu-resolved-notice" class="hc-stu-resolved-note hc-stu-hidden">
                                Tiket ini telah ditandai <strong>Selesai</strong>. Anda masih dapat mengirim balasan jika masih memerlukan tindak lanjut sebelum tiket ditutup.
                            </div>
                        </div>

                        <div class="hc-stu-thread-stage">
                            <div id="hc-stu-chat-thread" class="hc-stu-thread" aria-live="polite"></div>

                            <button type="button" id="hc-stu-new-msg-btn" class="hc-stu-new-msg-pill hc-stu-hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 5v14"/>
                                    <path d="m19 12-7 7-7-7"/>
                                </svg>
                                <span>Pesan baru</span>
                            </button>
                        </div>

                        <div id="hc-stu-composer-wrap" class="hc-stu-composer">
                            <div id="hc-stu-photo-preview-bar" class="hc-msg-photo-preview-bar hc-stu-hidden" aria-live="polite">
                                <img id="hc-stu-photo-preview-img" class="hc-msg-photo-preview-thumb" src="" alt="Preview foto sebelum dikirim">
                                <div class="hc-msg-photo-preview-info">
                                    <span id="hc-stu-photo-preview-name" class="hc-msg-photo-preview-name">-</span>
                                    <span id="hc-stu-photo-preview-meta" class="hc-msg-photo-preview-meta">-</span>
                                </div>
                                <button type="button" id="hc-stu-photo-clear-btn" class="hc-msg-photo-clear-btn" aria-label="Batalkan lampiran foto" title="Hapus foto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18"/>
                                        <path d="m6 6 12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <form id="hc-stu-reply-form" class="hc-stu-reply-form" novalidate>
                                <input type="file" id="hc-stu-photo-input" accept="image/jpeg,image/png,image/webp" class="hc-stu-hidden" aria-label="Pilih foto JPEG, PNG, atau WebP">
                                <div class="hc-stu-reply-box">
                                    <button type="button" id="hc-stu-photo-btn" class="hc-stu-btn hc-stu-btn-ghost hc-stu-photo-attach-btn" aria-label="Lampirkan foto" title="Lampirkan foto (JPEG, PNG, WebP)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                            <circle cx="9" cy="9" r="2"/>
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                        </svg>
                                    </button>
                                    <textarea
                                        id="hc-stu-reply-input"
                                        class="hc-stu-reply-textarea"
                                        rows="1"
                                        maxlength="4000"
                                        placeholder="Tulis balasan untuk Customer Service..."
                                        aria-label="Pesan balasan"
                                    ></textarea>
                                    <button type="submit" id="hc-stu-reply-submit" class="hc-stu-btn hc-stu-btn-primary hc-stu-reply-btn" aria-label="Kirim pesan" title="Kirim pesan">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/>
                                            <path d="m21.854 2.147-10.94 10.939"/>
                                        </svg>
                                    </button>
                                </div>
                                <p id="hc-stu-reply-error" class="hc-stu-field-error hc-stu-hidden"></p>
                            </form>
                        </div>

                        <div id="hc-stu-closed-notice" class="hc-stu-composer hc-stu-hidden">
                            <div class="hc-stu-closed-notice">
                                <span>Tiket ini berstatus <strong>Ditutup</strong> sehingga tidak dapat menerima pesan baru.</span>
                                <button type="button" id="hc-stu-closed-new-btn" class="hc-stu-btn hc-stu-btn-sm hc-stu-btn-primary">
                                    Buat Tiket Baru
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    {{-- 5. Tombol Kapsul Mengambang "Hubungi Customer Service" --}}
    <button
        type="button"
        id="hc-stu-float-cta"
        class="hc-stu-float-cta"
        aria-controls="hc-stu-support-panel"
        aria-expanded="false"
    >
        <span class="hc-stu-float-cta-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/>
                <path d="M21 16v2a4 4 0 0 1-4 4h-5"/>
            </svg>
        </span>
        <span class="hc-stu-float-cta-label">Hubungi Customer Service</span>
    </button>

    @php
        $hcBootstrap = [
            'endpoints' => array_merge([
                'student_dashboard' => route('siswa.dashboard'),
            ], $studentEndpoints ?? []),
            'isPublic' => ! empty($isPublicHelpCenter),
            'initialTicketId' => $initialTicketId,
            'initialSection' => $initialSection,
            'hasActiveTickets' => ! empty($hasActiveTickets),
        ];
    @endphp

    <script type="application/json" id="hc-stu-bootstrap">@json($hcBootstrap)</script>
</div>
