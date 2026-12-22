(function () {
    'use strict';

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    function sendDismiss(url) {
        if (!url) {
            return Promise.resolve(false);
        }

        return fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({})
        }).then(function (res) {
            return res.ok;
        }).catch(function () {
            return false;
        });
    }

    /* Alert banners */
    document.querySelectorAll('[data-ann-alert-dismiss]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var banner = btn.closest('[data-ann-alert-item]');
            var url = btn.getAttribute('data-dismiss-url') || '';
            if (!banner || btn.disabled) return;

            btn.disabled = true;
            sendDismiss(url).then(function (ok) {
                if (!ok) {
                    btn.disabled = false;
                    return;
                }

                banner.classList.add('is-dismissing');
                setTimeout(function () {
                    banner.remove();
                    var stack = document.getElementById('ann-alert-stack');
                    if (stack && stack.querySelectorAll('[data-ann-alert-item]').length === 0) {
                        stack.remove();
                    }
                }, 180);
            });
        });
    });

    /* Poster-only popup queue */
    var dataNode = document.getElementById('ann-popups-bootstrap');
    var backdrop = document.getElementById('ann-popup-backdrop');
    var posterWrap = document.getElementById('ann-popup-poster-wrap');
    if (!dataNode || !backdrop) {
        return;
    }

    var queue = [];
    try {
        var parsed = JSON.parse(dataNode.textContent || '[]');
        if (Array.isArray(parsed)) {
            queue = parsed.filter(function (item) {
                return item && item.image_url;
            });
        }
    } catch (e) {
        queue = [];
    }

    if (queue.length === 0) {
        return;
    }

    var currentIndex = 0;
    var isClosing = false;

    var mediaImg = document.getElementById('ann-popup-img');
    var closeBtns = backdrop.querySelectorAll('[data-ann-popup-close]');

    function renderCurrent() {
        var item = queue[currentIndex];
        if (!item) {
            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            return;
        }

        mediaImg.src = item.image_url;
        closeBtns.forEach(function (b) { b.disabled = false; });
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function dismissCurrent() {
        if (isClosing || !queue[currentIndex]) {
            return;
        }

        var item = queue[currentIndex];
        isClosing = true;
        closeBtns.forEach(function (b) { b.disabled = true; });

        sendDismiss(item.dismiss_url).then(function (ok) {
            if (!ok) {
                isClosing = false;
                closeBtns.forEach(function (b) { b.disabled = false; });
                return;
            }

            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            setTimeout(function () {
                currentIndex += 1;
                isClosing = false;
                if (currentIndex < queue.length) {
                    renderCurrent();
                }
            }, 180);
        });
    }

    closeBtns.forEach(function (btn) {
        btn.addEventListener('click', dismissCurrent);
    });

    backdrop.addEventListener('click', function (event) {
        if (event.target === backdrop || event.target === posterWrap) {
            dismissCurrent();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && backdrop.classList.contains('is-open')) {
            dismissCurrent();
        }
    });

    renderCurrent();
})();
