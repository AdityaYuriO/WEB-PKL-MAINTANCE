(function (global) {
    'use strict';

    var MAX_UPLOAD_BYTES = 5 * 1024 * 1024;
    var MAX_RAW_INPUT_BYTES = 25 * 1024 * 1024;
    var MAX_DIMENSION_PX = 1600;
    var ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    var SVG_NS = 'http://www.w3.org/2000/svg';

    function createSvgIcon(paths, size) {
        var svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('width', String(size || 15));
        svg.setAttribute('height', String(size || 15));
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '2');
        svg.setAttribute('stroke-linecap', 'round');
        svg.setAttribute('stroke-linejoin', 'round');
        svg.setAttribute('aria-hidden', 'true');

        (paths || []).forEach(function (d) {
            var path = document.createElementNS(SVG_NS, 'path');
            path.setAttribute('d', d);
            svg.appendChild(path);
        });

        return svg;
    }

    function formatBytes(bytes) {
        var value = Number(bytes || 0);
        if (!value || value < 1) {
            return '';
        }
        if (value < 1024) {
            return value + ' B';
        }
        if (value < 1024 * 1024) {
            return (value / 1024).toFixed(1) + ' KB';
        }
        return (value / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function canvasToBlob(canvas, mime, quality) {
        return new Promise(function (resolve) {
            if (!canvas || typeof canvas.toBlob !== 'function') {
                resolve(null);
                return;
            }
            try {
                canvas.toBlob(function (blob) {
                    resolve(blob || null);
                }, mime, quality);
            } catch (e) {
                resolve(null);
            }
        });
    }

    function loadImageElement(file) {
        return new Promise(function (resolve, reject) {
            var objectUrl = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () {
                URL.revokeObjectURL(objectUrl);
                resolve(img);
            };
            img.onerror = function () {
                URL.revokeObjectURL(objectUrl);
                reject(new Error('File foto tidak dapat dibaca atau rusak.'));
            };
            img.src = objectUrl;
        });
    }

    async function validateAndCompressPhoto(file) {
        if (!file) {
            throw new Error('Tidak ada file foto yang dipilih.');
        }

        var mime = String(file.type || '').toLowerCase();
        if (ALLOWED_MIMES.indexOf(mime) === -1) {
            throw new Error('Format foto hanya mendukung JPEG, PNG, atau WebP.');
        }

        if (file.size > MAX_RAW_INPUT_BYTES) {
            throw new Error('Ukuran file foto mentah terlalu besar (maksimal 25 MB sebelum kompresi).');
        }

        var img = await loadImageElement(file);
        var srcWidth = img.naturalWidth || img.width || 0;
        var srcHeight = img.naturalHeight || img.height || 0;

        if (srcWidth < 1 || srcHeight < 1) {
            throw new Error('Dimensi foto tidak valid.');
        }

        var scale = Math.min(1, MAX_DIMENSION_PX / Math.max(srcWidth, srcHeight));
        var targetWidth = Math.max(1, Math.round(srcWidth * scale));
        var targetHeight = Math.max(1, Math.round(srcHeight * scale));

        var canvas = document.createElement('canvas');
        canvas.width = targetWidth;
        canvas.height = targetHeight;

        var ctx = canvas.getContext('2d');
        var finalBlob = file;
        var finalMime = mime;

        if (ctx) {
            ctx.drawImage(img, 0, 0, targetWidth, targetHeight);
            // Gunakan WebP untuk PNG/WebP agar transparansi tetap terjaga & ukuran hemat, JPEG untuk JPEG
            var preferredMime = mime === 'image/jpeg' ? 'image/jpeg' : 'image/webp';
            var candidateBlob = await canvasToBlob(canvas, preferredMime, 0.82);

            if (candidateBlob && candidateBlob.type && ALLOWED_MIMES.indexOf(candidateBlob.type) !== -1) {
                if (candidateBlob.size > MAX_UPLOAD_BYTES) {
                    var secondPass = await canvasToBlob(canvas, preferredMime, 0.68);
                    if (secondPass && secondPass.size < candidateBlob.size) {
                        candidateBlob = secondPass;
                    }
                }

                if (candidateBlob.size < file.size || scale < 1 || file.size > MAX_UPLOAD_BYTES) {
                    finalBlob = candidateBlob;
                    finalMime = candidateBlob.type;
                }
            }
        }

        if (finalBlob.size > MAX_UPLOAD_BYTES) {
            throw new Error('Ukuran foto setelah kompresi masih melebihi batas 5 MB.');
        }

        var ext = finalMime === 'image/png' ? 'png' : (finalMime === 'image/webp' ? 'webp' : 'jpg');
        var rawBase = String(file.name || 'foto').replace(/\.[^/.]+$/, '').trim() || 'foto';
        var finalName = rawBase.slice(0, 80) + '.' + ext;

        var uploadFile = finalBlob instanceof File
            ? finalBlob
            : new File([finalBlob], finalName, { type: finalMime });

        var previewUrl = URL.createObjectURL(uploadFile);

        return {
            file: uploadFile,
            fileName: finalName,
            mimeType: finalMime,
            originalSize: file.size,
            compressedSize: uploadFile.size,
            previewUrl: previewUrl,
        };
    }

    function createPhotoBubbleElement(attachment) {
        if (!attachment || !attachment.url) {
            return null;
        }

        var wrap = document.createElement('div');
        wrap.className = 'hc-msg-photo-wrap';

        var link = document.createElement('a');
        link.className = 'hc-msg-photo-link';
        link.href = attachment.url;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.title = 'Klik untuk membuka foto ukuran penuh';

        var img = document.createElement('img');
        img.className = 'hc-msg-photo-img';
        img.src = attachment.url;
        img.alt = attachment.name || 'Foto lampiran percakapan';
        img.loading = 'lazy';

        img.addEventListener('error', function () {
            wrap.textContent = '';
            var expiredBox = document.createElement('div');
            expiredBox.className = 'hc-msg-photo-expired';
            expiredBox.textContent = 'Foto tidak tersedia atau telah dihapus setelah 48 jam.';
            wrap.appendChild(expiredBox);
        });

        link.appendChild(img);
        wrap.appendChild(link);

        var captionMeta = document.createElement('div');
        captionMeta.className = 'hc-msg-photo-caption';
        var sizeStr = formatBytes(attachment.size);
        captionMeta.textContent = (sizeStr ? sizeStr + ' • ' : '') + 'Otomatis terhapus dalam 48 jam';
        wrap.appendChild(captionMeta);

        return wrap;
    }

    function closeAllMessageMenus(exceptWrap) {
        var openMenus = document.querySelectorAll('.hc-msg-menu-dropdown.is-open');
        var closedAny = false;
        for (var i = 0; i < openMenus.length; i++) {
            var menu = openMenus[i];
            if (exceptWrap && exceptWrap.contains(menu)) {
                continue;
            }
            menu.classList.remove('is-open');
            closedAny = true;
        }
        if (closedAny && exceptWrap === null) {
            try {
                document.dispatchEvent(new CustomEvent('hc:message-menu-closed'));
            } catch (e) {
                // abaikan
            }
        }
    }

    if (!global.__hcMsgMenuOutsideBound) {
        global.__hcMsgMenuOutsideBound = true;
        document.addEventListener('click', function (event) {
            var insideMenu = event.target && event.target.closest ? event.target.closest('.hc-msg-menu-wrap') : null;
            if (!insideMenu) {
                closeAllMessageMenus(null);
            }
        });
    }

    function createMessageActionControls(msg, handlers) {
        var canEdit = Boolean(msg && msg.can_edit);
        var canDelete = Boolean(msg && msg.can_delete);
        if (!canEdit && !canDelete) {
            return null;
        }

        var container = document.createElement('div');
        container.className = 'hc-msg-actions';

        // Desktop: tombol ikon hapus langsung pada pesan milik sendiri
        if (canDelete) {
            var quickDeleteBtn = document.createElement('button');
            quickDeleteBtn.type = 'button';
            quickDeleteBtn.className = 'hc-msg-action-icon hc-msg-quick-delete';
            quickDeleteBtn.title = 'Hapus pesan';
            quickDeleteBtn.setAttribute('aria-label', 'Hapus pesan');
            quickDeleteBtn.appendChild(createSvgIcon([
                'M3 6h18',
                'M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6',
                'M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2',
            ], 14));
            quickDeleteBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                closeAllMessageMenus(null);
                if (handlers && typeof handlers.onDelete === 'function') {
                    handlers.onDelete(msg);
                }
            });
            container.appendChild(quickDeleteBtn);
        }

        // Mobile & CS: menu titik tiga (edit untuk CS & hapus/batal kirim)
        var menuWrap = document.createElement('div');
        menuWrap.className = 'hc-msg-menu-wrap' + (canEdit ? ' has-edit-option' : '');

        var dotsBtn = document.createElement('button');
        dotsBtn.type = 'button';
        dotsBtn.className = 'hc-msg-action-icon hc-msg-menu-trigger';
        dotsBtn.title = 'Opsi pesan';
        dotsBtn.setAttribute('aria-label', 'Opsi pesan');
        dotsBtn.appendChild(createSvgIcon([
            'M12 12h.01',
            'M12 5h.01',
            'M12 19h.01',
        ], 15));

        var dropdown = document.createElement('div');
        dropdown.className = 'hc-msg-menu-dropdown';
        dropdown.setAttribute('role', 'menu');

        if (canEdit) {
            var editItem = document.createElement('button');
            editItem.type = 'button';
            editItem.className = 'hc-msg-menu-item';
            editItem.setAttribute('role', 'menuitem');
            editItem.appendChild(createSvgIcon([
                'M12 20h9',
                'M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z',
            ], 13));
            var editLbl = document.createElement('span');
            editLbl.textContent = 'Edit Pesan';
            editItem.appendChild(editLbl);
            editItem.addEventListener('click', function (e) {
                e.stopPropagation();
                closeAllMessageMenus(null);
                if (handlers && typeof handlers.onEdit === 'function') {
                    handlers.onEdit(msg);
                }
            });
            dropdown.appendChild(editItem);
        }

        if (canDelete) {
            var delItem = document.createElement('button');
            delItem.type = 'button';
            delItem.className = 'hc-msg-menu-item is-danger';
            delItem.setAttribute('role', 'menuitem');
            delItem.appendChild(createSvgIcon([
                'M3 6h18',
                'M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6',
                'M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2',
            ], 13));
            var delLbl = document.createElement('span');
            delLbl.textContent = canEdit ? 'Batalkan / Hapus' : 'Hapus Pesan';
            delItem.appendChild(delLbl);
            delItem.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                closeAllMessageMenus(null);
                if (handlers && typeof handlers.onDelete === 'function') {
                    handlers.onDelete(msg);
                }
            });
            dropdown.appendChild(delItem);
        }

        dotsBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var willOpen = !dropdown.classList.contains('is-open');
            closeAllMessageMenus(menuWrap);
            if (willOpen) {
                var rect = menuWrap.getBoundingClientRect();
                var threadEl = menuWrap.closest ? menuWrap.closest('.hc-cs-thread, .hc-stu-thread') : null;
                var bounds = threadEl ? threadEl.getBoundingClientRect() : null;
                var topEdge = bounds ? Math.max(0, bounds.top) : 0;
                var bottomEdge = bounds ? Math.min(window.innerHeight, bounds.bottom) : window.innerHeight;
                var leftEdge = bounds ? Math.max(0, bounds.left) : 0;
                var spaceBelow = bottomEdge - rect.bottom;
                var spaceAbove = rect.top - topEdge;
                dropdown.classList.toggle('is-open-right', (rect.left - leftEdge) < 175);
                dropdown.classList.toggle('is-open-up', spaceBelow < 135 && spaceAbove > spaceBelow);
            }
            dropdown.classList.toggle('is-open', willOpen);
            if (!willOpen) {
                try {
                    document.dispatchEvent(new CustomEvent('hc:message-menu-closed'));
                } catch (err) {
                    // abaikan
                }
            }
        });

        menuWrap.appendChild(dotsBtn);
        menuWrap.appendChild(dropdown);
        container.appendChild(menuWrap);

        return container;
    }

    global.HelpCenterMedia = {
        validateAndCompressPhoto: validateAndCompressPhoto,
        createPhotoBubbleElement: createPhotoBubbleElement,
        createMessageActionControls: createMessageActionControls,
        formatBytes: formatBytes,
    };
})(window);
