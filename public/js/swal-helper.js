/**
 * WebPKL – SweetAlert2 Global Helper (PklAlert)
 * Provides a consistent, typed API for all SweetAlert2 popups.
 *
 * Usage examples:
 *   PklAlert.success('Berhasil', 'Data berhasil disimpan');
 *   PklAlert.error('Gagal', 'Terjadi kesalahan saat menyimpan data');
 *   PklAlert.warning('Peringatan', 'Pastikan data sudah benar');
 *   PklAlert.confirm('Hapus Data?', 'Tindakan ini tidak bisa diurungkan', 'Ya, Hapus!', { confirmButtonColor: '#dc2626' })
 *       .then(result => { if (result.isConfirmed) { ... } });
 *   PklAlert.info('Informasi', 'Silakan lengkapi data pribadi Anda terlebih dahulu');
 *   PklAlert.loading('Memproses...');
 *   PklAlert.close();
 */

(function (window) {
    'use strict';

    // ── Base defaults shared by all popup types ──────────────────────────
    var _base = {
        customClass: {
            popup:          'pkl-swal-popup',
            title:          'pkl-swal-title',
            htmlContainer:  'pkl-swal-body',
            confirmButton:  'pkl-swal-confirm',
            cancelButton:   'pkl-swal-cancel',
            denyButton:     'pkl-swal-deny',
            actions:        'pkl-swal-actions',
            closeButton:    'pkl-swal-close'
        },
        buttonsStyling: true,
        showCloseButton: false,
        allowOutsideClick: true,
        allowEscapeKey: true,
        reverseButtons: false,
        focusConfirm: true,
        scrollbarPadding: false,
        heightAuto: false
    };

    // ── Merge helper (shallow) ──────────────────────────────────────────
    function _merge(target) {
        var args = Array.prototype.slice.call(arguments, 1);
        args.forEach(function (src) {
            if (src && typeof src === 'object') {
                Object.keys(src).forEach(function (k) {
                    target[k] = src[k];
                });
            }
        });
        return target;
    }

    // ── Public API ─────────────────────────────────────────────────────
    var PklAlert = {

        /**
         * Success popup – green icon, blue confirm button.
         * @param {string}  title
         * @param {string}  [text]
         * @param {object}  [opts]  – forwarded to Swal.fire()
         * @returns {Promise}
         */
        success: function (title, text, opts) {
            return Swal.fire(_merge({}, _base, {
                icon: 'success',
                title: title || 'Berhasil',
                text: text || '',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#2563eb',
                showCancelButton: false,
                timer: opts && opts.timer !== undefined ? undefined : undefined
            }, opts || {}));
        },

        /**
         * Error popup – red icon, red confirm button.
         */
        error: function (title, text, opts) {
            return Swal.fire(_merge({}, _base, {
                icon: 'error',
                title: title || 'Terjadi Kesalahan',
                text: text || '',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#dc2626',
                showCancelButton: false
            }, opts || {}));
        },

        /**
         * Warning popup – amber icon, blue confirm button.
         */
        warning: function (title, text, opts) {
            return Swal.fire(_merge({}, _base, {
                icon: 'warning',
                title: title || 'Perhatian',
                text: text || '',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#2563eb',
                showCancelButton: false
            }, opts || {}));
        },

        /**
         * Confirmation popup – question/warning icon, two buttons.
         * @param {string}  title
         * @param {string}  [text]
         * @param {string}  [confirmText]  – label for confirm button (default: 'Ya, Lanjutkan!')
         * @param {object}  [opts]         – forwarded to Swal.fire(); set confirmButtonColor '#dc2626' for destructive actions
         * @returns {Promise<SweetAlertResult>}
         */
        confirm: function (title, text, confirmText, opts) {
            return Swal.fire(_merge({}, _base, {
                icon: 'warning',
                title: title || 'Konfirmasi',
                text: text || 'Apakah Anda yakin ingin melanjutkan?',
                showCancelButton: true,
                confirmButtonText: confirmText || 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#ffffff',
                reverseButtons: false,
                focusCancel: true
            }, opts || {}));
        },

        /**
         * Info / information popup – blue icon, blue confirm button.
         */
        info: function (title, text, opts) {
            return Swal.fire(_merge({}, _base, {
                icon: 'info',
                title: title || 'Informasi',
                text: text || '',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#2563eb',
                showCancelButton: false
            }, opts || {}));
        },

        /**
         * Loading popup – no icon, no buttons, cannot be dismissed.
         * Call PklAlert.close() or Swal.close() when done.
         * @param {string} [title]
         */
        loading: function (title) {
            return Swal.fire(_merge({}, _base, {
                title: title || 'Memproses...',
                html: '<div class="pkl-swal-spinner"></div>',
                showConfirmButton: false,
                showCancelButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: function () {
                    Swal.showLoading();
                }
            }));
        },

        /**
         * Close the currently open SweetAlert2 popup.
         */
        close: function () {
            Swal.close();
        }
    };

    // ── Expose globally ─────────────────────────────────────────────────
    window.PklAlert = PklAlert;

}(window));

