(function (global) {
    'use strict';

    var SVG_NS = 'http://www.w3.org/2000/svg';
    var URL_PATTERN = /\bhttps?:\/\/[^\s<>"'`]+/gi;
    var TRAILING_PUNCT_RE = /[.,;:!?\]}]+$/;

    function createSvgIcon(paths, size) {
        var svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('width', String(size || 14));
        svg.setAttribute('height', String(size || 14));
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

    function splitTrailingPunctuation(rawUrl) {
        var clean = String(rawUrl || '');
        var suffix = '';

        while (clean.length > 0) {
            var lastChar = clean.charAt(clean.length - 1);
            if (lastChar === ')') {
                var openCount = (clean.match(/\(/g) || []).length;
                var closeCount = (clean.match(/\)/g) || []).length;
                if (closeCount > openCount) {
                    clean = clean.slice(0, -1);
                    suffix = lastChar + suffix;
                    continue;
                }
                break;
            }

            if (TRAILING_PUNCT_RE.test(lastChar)) {
                clean = clean.slice(0, -1);
                suffix = lastChar + suffix;
                continue;
            }

            break;
        }

        return { url: clean, trailing: suffix };
    }

    function parseSafeHttpUrl(candidate) {
        if (typeof candidate !== 'string' || candidate === '') {
            return null;
        }

        if (/[\u0000-\u001F\u007F]/.test(candidate)) {
            return null;
        }

        try {
            var parsed = new URL(candidate);
            var proto = (parsed.protocol || '').toLowerCase();
            if (proto !== 'http:' && proto !== 'https:') {
                return null;
            }
            if (parsed.username !== '' || parsed.password !== '') {
                return null;
            }
            if (!parsed.hostname) {
                return null;
            }
            return parsed;
        } catch (e) {
            return null;
        }
    }

    function collectAllowedHosts(options) {
        var hostSet = {};

        if (global.location && global.location.hostname) {
            hostSet[global.location.hostname.toLowerCase()] = global.location.port || '';
        }

        var extraUrls = (options && Array.isArray(options.internalUrls)) ? options.internalUrls : [];
        extraUrls.forEach(function (raw) {
            var parsed = parseSafeHttpUrl(raw);
            if (parsed) {
                hostSet[parsed.hostname.toLowerCase()] = parsed.port || '';
            }
        });

        return hostSet;
    }

    function isInternalWebPklUrl(parsed, allowedHosts) {
        if (!parsed || !parsed.hostname) {
            return false;
        }

        var hostKey = parsed.hostname.toLowerCase();
        if (!Object.prototype.hasOwnProperty.call(allowedHosts, hostKey)) {
            return false;
        }

        var expectedPort = allowedHosts[hostKey];
        var actualPort = parsed.port || '';

        if (expectedPort !== actualPort) {
            return false;
        }

        return true;
    }

    function classifyRecognizedRoute(parsed) {
        var path = (parsed.pathname || '/').replace(/\/+$/, '') || '/';
        var params = parsed.searchParams;
        var hash = (parsed.hash || '').toLowerCase();
        var sectionParam = String(params.get('section') || params.get('tab') || params.get('view') || '').toLowerCase();

        // 1. Reset Password (/reset-password/...)
        if (/^\/reset-password(?:\/|$)/i.test(path)) {
            return {
                label: 'Reset Password',
                variant: 'reset-password',
                iconPaths: [
                    'M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z',
                    'M16.5 7.5h.01',
                ],
                preferSameTabForStudent: true,
            };
        }

        // 2. Detail Tiket (/help-center/tickets/{id}, /bantuan/tiket/{id}, /cs/help-center/tickets/{id}, /hubin/help-center/tickets/{id})
        if (
            /^\/help-center\/tickets\/\d+$/i.test(path)
            || /^\/bantuan\/tiket\/\d+$/i.test(path)
            || /^\/(?:cs|hubin)\/help-center\/tickets\/\d+$/i.test(path)
            || ((/^\/(?:cs|hubin)\/help-center$/i.test(path)) && /^\d+$/.test(String(params.get('ticket') || '')))
        ) {
            return {
                label: 'Buka Tiket',
                variant: 'ticket',
                iconPaths: [
                    'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z',
                ],
                preferSameTabForStudent: true,
            };
        }

        // 3. Halaman / Bagian FAQ
        if (
            /^\/(?:siswa\/)?help-center\/faqs?(?:\/\d+)?$/i.test(path)
            || /^\/bantuan\/faqs?(?:\/\d+)?$/i.test(path)
            || ((path === '/help-center' || path === '/bantuan') && (hash.indexOf('faq') !== -1 || sectionParam === 'faq' || sectionParam === 'faqs'))
        ) {
            return {
                label: 'Lihat FAQ',
                variant: 'faq',
                iconPaths: [
                    'M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z',
                    'M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3',
                    'M12 17h.01',
                ],
                preferSameTabForStudent: true,
            };
        }

        // 4. Halaman Utama Pusat Bantuan
        if (path === '/help-center' || path === '/bantuan') {
            return {
                label: 'Buka Pusat Bantuan',
                variant: 'help-center',
                iconPaths: [
                    'M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z',
                ],
                preferSameTabForStudent: true,
            };
        }

        // 5. Halaman Login
        if (path === '/login') {
            return {
                label: 'Halaman Login',
                variant: 'login',
                iconPaths: [
                    'M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4',
                    'M10 17l5-5-5-5',
                    'M15 12H3',
                ],
                preferSameTabForStudent: true,
            };
        }

        return null;
    }

    function createActionButtonNode(parsedUrl, actionMeta, context) {
        var link = document.createElement('a');
        link.className = 'hc-msg-action-btn is-' + actionMeta.variant;
        link.href = parsedUrl.href;

        var openSameTab = context === 'student' && actionMeta.preferSameTabForStudent;
        if (!openSameTab) {
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
        }

        link.setAttribute('aria-label', actionMeta.label);
        link.appendChild(createSvgIcon(actionMeta.iconPaths, 14));

        var labelSpan = document.createElement('span');
        labelSpan.className = 'hc-msg-action-label';
        labelSpan.textContent = actionMeta.label;
        link.appendChild(labelSpan);

        link.appendChild(createSvgIcon(['M5 12h14', 'm12 5 7 7-7 7'], 13));

        return link;
    }

    function createExternalLinkNode(parsedUrl, displayLabel) {
        var anchor = document.createElement('a');
        anchor.className = 'hc-msg-link';
        anchor.href = parsedUrl.href;
        anchor.target = '_blank';
        anchor.rel = 'noopener noreferrer';
        anchor.textContent = displayLabel;
        return anchor;
    }

    function renderMessageText(container, rawText, options) {
        if (!container) {
            return;
        }

        var text = String(rawText || '');
        container.textContent = '';

        if (text === '') {
            return;
        }

        var opts = options || {};
        var context = opts.context === 'cs' ? 'cs' : 'student';
        var allowedHosts = collectAllowedHosts(opts);

        URL_PATTERN.lastIndex = 0;
        var lastIndex = 0;
        var match;

        while ((match = URL_PATTERN.exec(text)) !== null) {
            var matchStart = match.index;
            var rawToken = match[0];

            if (matchStart > lastIndex) {
                container.appendChild(document.createTextNode(text.slice(lastIndex, matchStart)));
            }

            var split = splitTrailingPunctuation(rawToken);
            var parsed = parseSafeHttpUrl(split.url);

            if (!parsed) {
                container.appendChild(document.createTextNode(rawToken));
            } else {
                var recognized = isInternalWebPklUrl(parsed, allowedHosts)
                    ? classifyRecognizedRoute(parsed)
                    : null;

                if (recognized) {
                    container.appendChild(createActionButtonNode(parsed, recognized, context));
                } else {
                    container.appendChild(createExternalLinkNode(parsed, split.url));
                }

                if (split.trailing !== '') {
                    container.appendChild(document.createTextNode(split.trailing));
                }
            }

            lastIndex = matchStart + rawToken.length;
        }

        if (lastIndex < text.length) {
            container.appendChild(document.createTextNode(text.slice(lastIndex)));
        }
    }

    global.HelpCenterLinkRenderer = {
        renderMessageText: renderMessageText,
        parseSafeHttpUrl: parseSafeHttpUrl,
        classifyRecognizedRoute: classifyRecognizedRoute,
    };
})(window);
