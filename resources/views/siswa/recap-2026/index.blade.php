<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0c0f14">
    <title>WEBPKL Recap 2026 — {{ $recap['student_name'] }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        :root {
            --bg-opening: #0c0f14;
            --bg-photos: #17120e;
            --bg-attendance: #0b1424;
            --bg-journal: #0c1a16;
            --bg-predicate: #141120;
            --bg-closing: #0a0f18;
            --paper: #f4eee1;
            --paper-muted: rgba(244, 238, 225, 0.74);
            --paper-dim: rgba(244, 238, 225, 0.46);
            --brass: #e3c06f;
            --brass-hi: #f2d99a;
            --uniform-blue: #2553a8;
            --hairline: rgba(244, 238, 225, 0.14);
            --font-display: 'Instrument Serif', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            overflow-x: clip;
            background-color: var(--bg-opening);
            color: var(--paper);
            font-family: var(--font-sans);
            -webkit-font-smoothing: antialiased;
        }

        /* =====================================================================
           SINGLE PINNED IMMERSIVE STAGE
           One viewport stage holds ALL background curtains, persistent actors,
           morphing transition objects, and act layers.
        ===================================================================== */
        .recap-app {
            position: relative;
            width: 100%;
            min-height: 100svh;
            background-color: var(--bg-opening);
        }

        .recap-stage {
            position: relative;
            width: 100%;
            height: 100svh;
            overflow: hidden;
            background-color: var(--bg-opening);
        }

        /* Persistent Fixed Editorial Topbar */
        .recap-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 60;
            padding: max(14px, env(safe-area-inset-top)) clamp(16px, 4vw, 44px) 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            pointer-events: none;
        }

        .recap-brand-lockup,
        .recap-chapter-readout {
            pointer-events: auto;
        }

        .recap-brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--paper);
        }

        .recap-circle-icon {
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            border: 1px solid rgba(227, 192, 111, 0.55);
            background-color: rgba(12, 15, 20, 0.68);
            color: var(--brass);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .recap-brand-lockup:hover .recap-circle-icon {
            background-color: rgba(227, 192, 111, 0.16);
            border-color: var(--brass);
        }

        .recap-brand-text {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--paper-muted);
            white-space: nowrap;
        }

        .recap-chapter-readout {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--paper-dim);
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        /* Minimalist GPU Vertical Progress Rail */
        .recap-rail {
            position: fixed;
            right: clamp(10px, 2vw, 26px);
            top: 50%;
            transform: translateY(-50%);
            z-index: 60;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 11px;
            padding: 8px 4px;
        }

        .recap-rail-track {
            position: relative;
            width: 1.5px;
            height: 96px;
            background-color: rgba(244, 238, 225, 0.16);
            overflow: hidden;
        }

        .recap-rail-fill {
            display: block;
            width: 100%;
            height: 100%;
            background-color: var(--brass);
            transform-origin: top center;
            transform: scaleY(0);
            will-change: transform;
        }

        .recap-rail-dots {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 9px;
        }

        .recap-rail-dot {
            appearance: none;
            border: 0;
            padding: 0;
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: rgba(244, 238, 225, 0.28);
            cursor: pointer;
            transition: transform 0.22s ease, background-color 0.22s ease;
        }

        .recap-rail-dot.is-current {
            background-color: var(--brass);
            transform: scale(1.65);
        }

        .recap-rail-dot:focus-visible {
            outline: 1.5px solid var(--brass);
            outline-offset: 4px;
        }

        /* Clip-Path Background Curtain Layers */
        .stage-curtains {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
        }

        .stage-curtain {
            position: absolute;
            inset: 0;
            will-change: clip-path;
        }

        .curtain-opening { background-color: var(--bg-opening); }
        .curtain-photos { background-color: var(--bg-photos); }
        .curtain-attendance { background-color: var(--bg-attendance); }
        .curtain-journal { background-color: var(--bg-journal); }
        .curtain-predicate { background-color: var(--bg-predicate); }
        .curtain-closing { background-color: var(--bg-closing); }

        /* Persistent Morphing Objects Layer (crosses between acts) */
        .stage-morph-layer {
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
            overflow: hidden;
        }

        .hero-2026-portal {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            will-change: transform, opacity;
        }

        .hero-2026-svg {
            width: min(88vw, 940px);
            height: auto;
            overflow: visible;
        }

        .morph-cal-ribbon {
            position: absolute;
            left: 50%;
            top: 22%;
            transform: translate(-50%, -50%);
            width: min(74vw, 520px);
            display: flex;
            justify-content: center;
            gap: clamp(8px, 1.5vw, 14px);
            opacity: 0;
            will-change: transform, opacity;
        }

        .morph-cal-day {
            width: clamp(32px, 5vw, 48px);
            height: clamp(44px, 6.4vw, 62px);
            border: 1px solid rgba(227, 192, 111, 0.36);
            border-radius: 7px;
            background-color: rgba(11, 20, 36, 0.72);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--paper);
        }

        .morph-cal-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background-color: var(--brass);
        }

        .morph-bridge-frame {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 140px;
            height: 140px;
            margin-left: -70px;
            margin-top: -70px;
            border: 1.5px solid var(--brass);
            border-radius: 8px;
            opacity: 0;
            will-change: transform, opacity, border-radius;
        }

        .closing-horizon-svg {
            position: absolute;
            left: 50%;
            bottom: -10px;
            transform: translateX(-50%);
            width: min(122vw, 1340px);
            pointer-events: none;
        }

        /* Shared Architectural Datum Lines */
        .stage-datum-top,
        .stage-datum-bottom {
            position: absolute;
            left: clamp(20px, 6vw, 76px);
            right: clamp(20px, 6vw, 76px);
            height: 1px;
            background-color: rgba(244, 238, 225, 0.1);
            z-index: 4;
            pointer-events: none;
            transform-origin: left center;
        }
        .stage-datum-top { top: calc(70px + env(safe-area-inset-top)); }
        .stage-datum-bottom { bottom: calc(46px + env(safe-area-inset-bottom)); }

        /* Act Layers stacked identically inside the pinned stage */
        .stage-act {
            position: absolute;
            inset: 0;
            z-index: 12;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: calc(78px + env(safe-area-inset-top)) clamp(22px, 6vw, 76px) calc(56px + env(safe-area-inset-bottom));
            pointer-events: none;
            will-change: transform, opacity;
        }

        .stage-act.is-interactive {
            pointer-events: auto;
        }

        .act-inner {
            position: relative;
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
        }

        .story-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.06fr) minmax(0, 0.94fr);
            gap: clamp(20px, 4.5vw, 68px);
            align-items: center;
        }

        .story-grid.is-reverse {
            grid-template-columns: minmax(0, 0.94fr) minmax(0, 1.06fr);
        }

        .act-copy {
            position: relative;
            z-index: 3;
            will-change: transform, opacity;
        }

        .scene-chapter-meta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 14px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--brass);
            font-variant-numeric: tabular-nums;
        }

        .meta-dash {
            display: inline-block;
            width: 24px;
            height: 1px;
            background-color: var(--brass);
            transform-origin: left center;
        }

        /* Masked Kinetic Typography */
        .k-line {
            display: block;
            overflow: hidden;
            padding-bottom: 0.06em;
            margin-bottom: -0.06em;
        }

        .k-line-inner {
            display: block;
            will-change: transform, opacity;
        }

        .opening-title {
            font-family: var(--font-display);
            font-size: clamp(2.8rem, 6.8vw, 5.6rem);
            font-weight: 400;
            line-height: 0.95;
            letter-spacing: -0.02em;
            margin: 0;
            color: var(--paper);
        }

        .opening-title em {
            font-style: italic;
            color: var(--brass-hi);
        }

        .opening-subtitle {
            margin: 18px 0 0;
            font-size: clamp(0.95rem, 1.8vw, 1.15rem);
            line-height: 1.56;
            color: var(--paper-muted);
            max-width: 34ch;
        }

        .opening-dedication {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid var(--hairline);
            display: inline-flex;
            flex-direction: column;
            gap: 3px;
        }

        .opening-dedication-label {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--paper-dim);
        }

        .opening-dedication-name {
            font-size: clamp(1.06rem, 2.2vw, 1.38rem);
            font-weight: 700;
            color: var(--brass);
        }

        .scroll-cue {
            margin-top: 28px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.66rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--paper-dim);
        }

        .scroll-cue-line {
            width: 32px;
            height: 1px;
            background-color: var(--brass);
            display: inline-block;
            transform-origin: left center;
        }

        /* Character Wrapper (Outer: Scroll Position | Inner: Autonomous SVG) */
        .char-stage {
            position: relative;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            will-change: transform, opacity;
        }

        .char-svg {
            width: 100%;
            height: auto;
            display: block;
            overflow: visible;
        }

        /* Beat 02 — Photos Deck -> Stack -> Curated Gallery */
        .photos-stage-layout {
            display: grid;
            grid-template-columns: minmax(0, 0.72fr) minmax(0, 1.28fr);
            gap: clamp(20px, 4vw, 56px);
            align-items: center;
        }

        .section-display {
            font-family: var(--font-display);
            font-size: clamp(2.1rem, 4.6vw, 3.5rem);
            font-weight: 400;
            line-height: 1.02;
            letter-spacing: -0.018em;
            margin: 0;
        }

        .editorial-footnote {
            margin: 12px 0 0;
            font-size: clamp(0.88rem, 1.6vw, 1.02rem);
            line-height: 1.58;
            color: var(--paper-muted);
            max-width: 42ch;
        }

        .photo-deck-arena {
            position: relative;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(12px, 2vw, 22px);
            align-items: center;
        }

        .photo-deck-arena.is-single {
            grid-template-columns: minmax(0, 1fr);
            max-width: 480px;
            margin: 0 auto;
        }

        .photo-card {
            margin: 0;
            position: relative;
            will-change: transform, opacity;
        }

        .photo-card.is-extra {
            display: none;
        }

        .photo-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background-color: #211a14;
            overflow: hidden;
            border: 1px solid rgba(242, 217, 154, 0.24);
        }

        .photo-frame::before,
        .photo-frame::after {
            content: '';
            position: absolute;
            width: 11px;
            height: 11px;
            z-index: 2;
            border-color: rgba(242, 217, 154, 0.72);
            border-style: solid;
            pointer-events: none;
        }
        .photo-frame::before { top: 6px; left: 6px; border-width: 1.5px 0 0 1.5px; }
        .photo-frame::after { bottom: 6px; right: 6px; border-width: 0 1.5px 1.5px 0; }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-meta {
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 0.66rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--brass);
            font-variant-numeric: tabular-nums;
        }

        .photo-meta-caption {
            margin: 2px 0 0;
            font-size: 0.76rem;
            color: var(--paper-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Beat 03 — Attendance Stats */
        .stat-ledgers {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 32px;
            margin-top: 24px;
        }

        .stat-ledger-item {
            position: relative;
            padding-top: 14px;
        }

        .stat-hairline {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background-color: var(--hairline);
            transform-origin: left center;
        }

        .stat-label {
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--paper-dim);
        }

        .stat-num {
            margin-top: 6px;
            font-size: clamp(2.9rem, 7.2vw, 5.2rem);
            font-weight: 800;
            line-height: 0.94;
            letter-spacing: -0.045em;
            font-variant-numeric: tabular-nums;
            color: var(--paper);
            will-change: transform;
        }

        .stat-num.is-brass {
            color: var(--brass);
        }

        .stat-unit {
            margin-top: 5px;
            font-size: 0.8rem;
            color: var(--paper-muted);
        }

        .inline-metric {
            margin: 18px 0 0;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--brass-hi);
        }

        /* Beat 04 — Journals */
        .journal-monument {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 10px 20px;
            margin-top: 6px;
        }

        .journal-big-num {
            font-family: var(--font-display);
            font-size: clamp(4.2rem, 11vw, 8.2rem);
            font-weight: 400;
            line-height: 0.85;
            letter-spacing: -0.03em;
            color: var(--brass);
            font-variant-numeric: tabular-nums;
        }

        .journal-big-label {
            font-size: clamp(0.96rem, 2vw, 1.32rem);
            font-weight: 600;
            line-height: 1.25;
            max-width: 15ch;
            color: var(--paper);
        }

        .activity-index {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid var(--hairline);
        }

        .activity-list {
            margin-top: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px 16px;
        }

        .activity-tag {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--paper);
            padding-bottom: 2px;
            border-bottom: 1px solid rgba(227, 192, 111, 0.55);
        }

        /* Beat 05 — Predicate Variants */
        .pred-art {
            display: none;
            width: 100%;
        }

        .pred-art.is-active {
            display: block;
        }

        .predicate-title {
            font-family: var(--font-display);
            font-style: italic;
            font-size: clamp(2.5rem, 6.2vw, 4.9rem);
            font-weight: 400;
            letter-spacing: -0.02em;
            line-height: 0.98;
            color: var(--brass-hi);
            margin: 4px 0 0;
            will-change: transform, opacity;
        }

        .predicate-rule {
            width: 72px;
            height: 1.5px;
            background-color: var(--brass);
            margin: 18px 0 14px;
            transform-origin: left center;
        }

        .predicate-reason {
            font-size: clamp(0.96rem, 1.9vw, 1.2rem);
            font-weight: 600;
            line-height: 1.48;
            color: var(--paper);
            max-width: 42ch;
            margin: 0;
        }

        .predicate-appreciation {
            margin: 10px 0 0;
            font-size: clamp(0.88rem, 1.6vw, 1rem);
            line-height: 1.6;
            color: var(--paper-muted);
            max-width: 44ch;
        }

        .predicate-source {
            margin-top: 16px;
            font-size: 0.66rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--paper-dim);
        }

        /* Beat 06 — Closing */
        .closing-title {
            font-family: var(--font-display);
            font-size: clamp(2.1rem, 5vw, 3.9rem);
            font-weight: 400;
            letter-spacing: -0.02em;
            line-height: 1.02;
            margin: 0;
            max-width: 17ch;
        }

        .closing-subtext {
            margin: 16px 0 0;
            font-size: clamp(0.9rem, 1.7vw, 1.06rem);
            line-height: 1.58;
            color: var(--paper-muted);
            max-width: 42ch;
        }

        .closing-actions {
            margin-top: 26px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .recap-primary-pill {
            appearance: none;
            border: 1px solid var(--brass);
            background-color: var(--brass);
            color: #0c0f14;
            font-family: var(--font-sans);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 9999px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }

        .recap-primary-pill:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .recap-ghost-link {
            border: 1px solid var(--hairline);
            background-color: transparent;
            color: var(--paper);
            font-family: var(--font-sans);
            font-size: 0.83rem;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 9999px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: border-color 0.18s ease, background-color 0.18s ease;
        }

        .recap-ghost-link:hover {
            border-color: rgba(244, 238, 225, 0.38);
            background-color: rgba(244, 238, 225, 0.06);
        }

        /* Progressive enhancement: before JS pin activates, allow readable static stack */
        .recap-app:not(.is-pinned-mode) .recap-stage {
            height: auto;
            overflow: visible;
        }

        .recap-app:not(.is-pinned-mode) .stage-curtains,
        .recap-app:not(.is-pinned-mode) .stage-morph-layer,
        .recap-app:not(.is-pinned-mode) .stage-datum-top,
        .recap-app:not(.is-pinned-mode) .stage-datum-bottom {
            display: none;
        }

        .recap-app:not(.is-pinned-mode) .stage-act {
            position: relative;
            min-height: 85svh;
            pointer-events: auto;
            opacity: 1 !important;
        }

        .recap-app:not(.is-pinned-mode) .photo-card.is-extra {
            display: block;
        }

        /* Hide non-opening acts strictly once GSAP pin timeline takes over */
        .recap-app.is-pinned-mode .stage-act:not([data-act="opening"]) {
            opacity: 0;
        }

        /* Responsive Mobile Choreography inside the Pinned Stage */
        @media (max-width: 900px) {
            .photos-stage-layout {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .photos-stage-layout .char-stage {
                display: none;
            }
            .photo-deck-arena {
                gap: 10px;
            }
            .photo-meta-caption {
                display: none;
            }
        }

        @media (max-width: 767.98px) {
            .stage-act {
                padding: calc(70px + env(safe-area-inset-top)) 26px calc(44px + env(safe-area-inset-bottom)) 18px;
            }
            .story-grid,
            .story-grid.is-reverse {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .char-stage {
                max-width: 245px;
                order: -1;
            }
            .opening-title {
                font-size: clamp(2.35rem, 10vw, 3.2rem);
            }
            .section-display {
                font-size: clamp(1.85rem, 7.6vw, 2.5rem);
            }
            .predicate-title {
                font-size: clamp(2.1rem, 8.8vw, 3rem);
            }
            .closing-title {
                font-size: clamp(1.85rem, 7.8vw, 2.5rem);
            }
            .stat-ledgers {
                margin-top: 14px;
                gap: 14px 20px;
            }
            .stat-num {
                font-size: clamp(2.4rem, 11vw, 3.4rem);
            }
            .journal-big-num {
                font-size: clamp(3.4rem, 14vw, 4.6rem);
            }
            .editorial-footnote {
                font-size: 0.84rem;
                line-height: 1.48;
            }
            .morph-cal-ribbon {
                top: 18%;
                width: 90vw;
            }
            .recap-brand-text {
                display: none;
            }
            .recap-rail {
                right: 6px;
                gap: 7px;
            }
            .recap-rail-track {
                height: 54px;
            }
            .closing-actions {
                margin-top: 18px;
            }
            .recap-primary-pill,
            .recap-ghost-link {
                padding: 10px 18px;
                font-size: 0.8rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>
</head>
<body>
@if (empty($recap['has_any_data']))
    <main class="recap-app" style="display:flex;align-items:center;justify-content:center;padding:32px 24px;">
        <div class="act-inner" style="max-width:560px;text-align:center;">
            <p class="scene-chapter-meta" style="justify-content:center;">
                <span class="meta-dash"></span>
                <span>TATA RIKSA K-ONE &middot; 2026</span>
            </p>
            <h1 class="closing-title" style="margin:0 auto;">Belum Ada Cerita Tercatat di 2026</h1>
            <p class="closing-subtext" style="margin:18px auto 0;">
                Hai, {{ $recap['student_name'] }}. Sepanjang periode 1 Januari–31 Desember 2026 belum ada catatan absensi maupun jurnal PKL pada akunmu. Semoga perjalanan PKL-mu segera terisi banyak pengalaman berharga.
            </p>
            <div class="closing-actions" style="justify-content:center;">
                <a href="{{ $dashboardUrl }}" class="recap-primary-pill">Kembali ke Dashboard</a>
                <a href="{{ $jurnalUrl }}" class="recap-ghost-link">Buka Jurnal</a>
                <a href="{{ $absensiUrl }}" class="recap-ghost-link">Buka Absensi</a>
            </div>
        </div>
    </main>
@else
    @php
        $hasPhotos = !empty($recap['has_photos']) && count($recap['photos']) > 0;
        $scenesMeta = [
            ['key' => 'opening', 'label' => 'Pembukaan'],
        ];
        if ($hasPhotos) {
            $scenesMeta[] = ['key' => 'photos', 'label' => 'Kenangan Foto'];
        }
        $scenesMeta[] = ['key' => 'attendance', 'label' => 'Kehadiran'];
        $scenesMeta[] = ['key' => 'journal', 'label' => 'Jurnal PKL'];
        $scenesMeta[] = ['key' => 'predicate', 'label' => 'Predikat'];
        $scenesMeta[] = ['key' => 'closing', 'label' => 'Penutup'];

        $totalScenes = count($scenesMeta);
        $att = $recap['attendance'];
        $jur = $recap['journals'];
        $aiStatus = $predicate['status'] ?? 'completed';
        $onTimePct = $att['ketepatan_waktu_persen'] !== null
            ? max(0, min(100, (int) $att['ketepatan_waktu_persen']))
            : ((int) $att['total_hari_kehadiran'] > 0 ? 100 : 0);

        $predStatsPayload = [
            'tw' => (int) ($att['tepat_waktu'] ?? 0),
            'tl' => (int) ($att['terlambat'] ?? 0),
            'tj' => (int) ($jur['total_jurnal'] ?? 0),
            'total_hari' => (int) ($att['total_hari_kehadiran'] ?? 0),
        ];

        $resolvePredicateVariant = static function (string $title, array $s): string {
            $t = mb_strtolower(trim($title), 'UTF-8');

            if (str_contains($t, 'gercep') || str_contains($t, 'absen') || str_contains($t, 'sigap') || str_contains($t, 'kilat') || str_contains($t, 'cepat')) {
                return 'gercep_absen';
            }
            if (str_contains($t, 'tepat waktu') || str_contains($t, 'on time') || str_contains($t, 'paling tepat') || str_contains($t, 'punctual') || str_contains($t, 'awal waktu')) {
                return 'tepat_waktu';
            }
            if (str_contains($t, 'konsisten') || str_contains($t, 'teratur') || str_contains($t, 'stabil') || str_contains($t, 'disiplin') || str_contains($t, 'rutin')) {
                return 'konsisten';
            }
            if (str_contains($t, 'produktif') || str_contains($t, 'kreatif') || str_contains($t, 'cekatan') || str_contains($t, 'aktif') || str_contains($t, 'inisiatif') || str_contains($t, 'karya')) {
                return 'produktif';
            }
            if (str_contains($t, 'rajin') || str_contains($t, 'teliti') || str_contains($t, 'penulis') || str_contains($t, 'jurnal') || str_contains($t, 'catat') || str_contains($t, 'dokumentasi') || str_contains($t, 'rapi')) {
                return 'rajin';
            }
            if (str_contains($t, 'pejuang') || str_contains($t, 'tangguh') || str_contains($t, 'gigih') || str_contains($t, 'semangat') || str_contains($t, 'pantang') || str_contains($t, 'bangkit') || str_contains($t, 'bertahan')) {
                return 'pejuang';
            }

            if ($s['tw'] >= 5 && $s['tl'] === 0 && $s['tj'] >= 5) {
                return 'konsisten';
            }
            if ($s['tw'] >= 3 && $s['tl'] === 0) {
                return 'tepat_waktu';
            }
            if ($s['tj'] >= 10) {
                return 'produktif';
            }
            if ($s['tj'] >= 3 && $s['tw'] === 0 && $s['tl'] === 0) {
                return 'rajin';
            }
            if ($s['tl'] > 0) {
                return 'pejuang';
            }

            return 'apresiasi';
        };

        $predicateVariant = $resolvePredicateVariant((string) ($predicate['predikat'] ?? ''), $predStatsPayload);
    @endphp

    <main class="recap-app"
          id="recapApp"
          data-total-scenes="{{ $totalScenes }}"
          data-has-photos="{{ $hasPhotos ? '1' : '0' }}"
          data-ai-status="{{ $aiStatus }}"
          data-status-url="{{ $statusUrl }}"
          data-ontime-pct="{{ $onTimePct }}"
          data-stats-tw="{{ $predStatsPayload['tw'] }}"
          data-stats-tl="{{ $predStatsPayload['tl'] }}"
          data-stats-tj="{{ $predStatsPayload['tj'] }}"
          data-stats-total="{{ $predStatsPayload['total_hari'] }}">

        {{-- Persistent Topbar & Progress Rail --}}
        <header class="recap-topbar">
            <a href="{{ $dashboardUrl }}" class="recap-brand-lockup" aria-label="Kembali ke Dashboard">
                <span class="recap-circle-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>
                    </svg>
                </span>
                <span class="recap-brand-text">WEBPKL Recap 2026</span>
            </a>
            <span class="recap-chapter-readout" id="chapterReadout">01 / {{ str_pad((string) $totalScenes, 2, '0', STR_PAD_LEFT) }}</span>
        </header>

        <aside class="recap-rail" aria-label="Progres cerita">
            <div class="recap-rail-track" aria-hidden="true">
                <span class="recap-rail-fill" id="railProgressFill"></span>
            </div>
            <div class="recap-rail-dots">
                @foreach ($scenesMeta as $idx => $meta)
                    <button type="button"
                            class="recap-rail-dot{{ $idx === 0 ? ' is-current' : '' }}"
                            data-act-index="{{ $idx }}"
                            data-act-key="{{ $meta['key'] }}"
                            aria-label="Lompat ke {{ $meta['label'] }}"
                            title="{{ $meta['label'] }}"></button>
                @endforeach
            </div>
        </aside>

        {{-- =====================================================================
             THE SINGLE PINNED STAGE
             All acts, curtains, morph objects, and living characters coexist here.
        ====================================================================== --}}
        <div class="recap-stage" id="recapStage">

            {{-- LAYER 1: Clip-Path Curtain Transitions (not flat bg swap!) --}}
            <div class="stage-curtains" aria-hidden="true">
                <div class="stage-curtain curtain-opening"></div>
                @if ($hasPhotos)
                    <div class="stage-curtain curtain-photos" id="curtainPhotos"></div>
                @endif
                <div class="stage-curtain curtain-attendance" id="curtainAttendance"></div>
                <div class="stage-curtain curtain-journal" id="curtainJournal"></div>
                <div class="stage-curtain curtain-predicate" id="curtainPredicate"></div>
                <div class="stage-curtain curtain-closing" id="curtainClosing"></div>
            </div>

            <span class="stage-datum-top" id="datumTop" aria-hidden="true"></span>
            <span class="stage-datum-bottom" id="datumBottom" aria-hidden="true"></span>

            {{-- LAYER 2: Persistent Morphing Visuals across Acts --}}
            <div class="stage-morph-layer" aria-hidden="true">
                {{-- Monumental 2026 Portal numeral that shrinks into backdrop & exits --}}
                <div class="hero-2026-portal" id="hero2026Portal">
                    <svg class="hero-2026-svg" viewBox="0 0 800 320" fill="none">
                        <defs>
                            <clipPath id="op-2026-fill-clip">
                                <rect id="op-2026-clip-rect" x="0" y="0" width="800" height="320"/>
                            </clipPath>
                        </defs>
                        <text x="400" y="242" text-anchor="middle"
                              font-family="Instrument Serif, Georgia, serif" font-size="270" font-weight="400" letter-spacing="-8"
                              fill="none" stroke="rgba(227,192,111,0.34)" stroke-width="1.4">2026</text>
                        <text clip-path="url(#op-2026-fill-clip)" x="400" y="242" text-anchor="middle"
                              font-family="Instrument Serif, Georgia, serif" font-size="270" font-weight="400" letter-spacing="-8"
                              fill="rgba(227,192,111,0.08)">2026</text>
                    </svg>
                </div>

                {{-- Morph bridge tile (condenses from photo deck into circular clock dial!) --}}
                <div class="morph-bridge-frame" id="morphBridgeFrame"></div>

                {{-- Calendar ribbon that glides in & morphs into Attendance Chronograph --}}
                <div class="morph-cal-ribbon" id="morphCalRibbon">
                    @foreach (['SEN','SEL','RAB','KAM','JUM','SAB','MIN'] as $dLabel)
                        <div class="morph-cal-day">
                            <span>{{ $dLabel }}</span>
                            <span class="morph-cal-dot"></span>
                        </div>
                    @endforeach
                </div>

                {{-- Dawn horizon arc drawn during Closing Act --}}
                <svg class="closing-horizon-svg" viewBox="0 0 1200 320" fill="none">
                    <path pathLength="100" id="close-horizon-arc" d="M40 318 A560 560 0 0 1 1160 318" stroke="rgba(227,192,111,0.32)" stroke-width="1.5" stroke-dasharray="100" stroke-dashoffset="100"/>
                    <path pathLength="100" id="close-horizon-inner" d="M190 318 A410 410 0 0 1 1010 318" stroke="rgba(244,238,225,0.1)" stroke-width="1" stroke-dasharray="100" stroke-dashoffset="100"/>
                </svg>
            </div>

            {{-- ACT 01 — OPENING --}}
            <section id="scene-opening" class="stage-act is-interactive" data-act="opening" data-scene-key="opening" aria-label="Pembukaan Recap 2026">
                <div class="act-inner story-grid">
                    <div class="act-copy" id="opCopy">
                        <p class="scene-chapter-meta">
                            <span class="meta-dash"></span>
                            <span>Edisi Tahunan &middot; SMKN 1 Kawali</span>
                        </p>
                        <h1 class="opening-title" aria-label="2026, Setahun Penuh Cerita.">
                            <span class="k-line" aria-hidden="true"><span class="k-line-inner js-op-line">2026, Setahun</span></span>
                            <span class="k-line" aria-hidden="true"><span class="k-line-inner js-op-line"><em>Penuh Cerita.</em></span></span>
                        </h1>
                        <p class="opening-subtitle js-op-meta">Ini perjalanan PKL kamu sepanjang tahun 2026.</p>
                        <div class="opening-dedication js-op-meta">
                            <span class="opening-dedication-label">Disusun khusus untuk</span>
                            <span class="opening-dedication-name">{{ $recap['student_name'] }}</span>
                        </div>
                        <div class="scroll-cue" id="opScrollCue" aria-hidden="true">
                            <span class="scroll-cue-line" id="opCueLine"></span>
                            <span>Scroll untuk memulai cerita</span>
                        </div>
                    </div>

                    <div class="char-stage js-stage-scroll" id="opActorStage" aria-hidden="true">
                        <svg class="char-svg" viewBox="0 0 360 320" fill="none">
                            <defs><clipPath id="op-horizon-clip"><rect x="16" y="260" width="328" height="28"/></clipPath></defs>
                            <g id="op-skyline" opacity="0.22">
                                <path d="M-40 258 L-40 218 L14 218 L14 198 L58 198 L58 228 L94 228 L94 182 L134 182 L134 258 M168 258 L168 206 L216 206 L216 186 L254 186 L254 218 L302 218 L302 194 L350 194 L350 258 M382 258 L382 212 L428 212 L428 258"
                                      stroke="#f4eee1" stroke-width="1.2"/>
                            </g>
                            <line x1="16" y1="258" x2="344" y2="258" stroke="rgba(244,238,225,0.22)" stroke-width="1.5"/>
                            <g clip-path="url(#op-horizon-clip)">
                                <g id="op-road-marks">
                                    @for ($ri = 0; $ri < 8; $ri++)
                                        <line x1="{{ 16 + $ri * 64 }}" y1="272" x2="{{ 42 + $ri * 64 }}" y2="272" stroke="#e3c06f" stroke-width="1.8" stroke-linecap="round" opacity="0.55"/>
                                    @endfor
                                </g>
                            </g>
                            <g id="op-walker">
                                <ellipse id="op-shadow" cx="176" cy="258" rx="38" ry="6" fill="rgba(0,0,0,0.48)"/>
                                <g id="op-leg-back">
                                    <path d="M168 184 L164 219" stroke="#1b2434" stroke-width="14" stroke-linecap="round"/>
                                    <g id="op-shin-back">
                                        <path d="M164 219 L161 249" stroke="#1b2434" stroke-width="12" stroke-linecap="round"/>
                                        <path d="M156 250 L177 251" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                        <line x1="156" y1="248" x2="163" y2="248" stroke="#e3c06f" stroke-width="3" stroke-linecap="round"/>
                                    </g>
                                </g>
                                <g id="op-arm-back">
                                    <path d="M164 134 L152 162" stroke="#d6d1c6" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="150" cy="166" r="5.5" fill="#d9aa84"/>
                                </g>
                                <g id="op-torso">
                                    <rect x="132" y="124" width="24" height="58" rx="9" fill="#6b4423"/>
                                    <rect x="135" y="136" width="13" height="22" rx="4" fill="#82532b"/>
                                    <path d="M152 124 L188 124 C194 124 198 130 198 136 L195 186 L150 186 L149 136 C149 129 150 124 152 124 Z" fill="#eae6dc"/>
                                    <path id="op-tie" d="M179 128 L187 128 L192 166 L184 174 L179 164 Z" fill="#2553a8"/>
                                    <rect x="182" y="152" width="11" height="14" rx="2" fill="#e3c06f"/>
                                    <line x1="156" y1="126" x2="188" y2="178" stroke="#53331a" stroke-width="5.5" stroke-linecap="round"/>
                                </g>
                                <g id="op-leg-front">
                                    <path d="M178 184 L184 218" stroke="#263246" stroke-width="14.5" stroke-linecap="round"/>
                                    <g id="op-shin-front">
                                        <path d="M184 218 L186 249" stroke="#263246" stroke-width="12.5" stroke-linecap="round"/>
                                        <path d="M180 250 L203 251" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                        <line x1="180" y1="248" x2="188" y2="248" stroke="#e3c06f" stroke-width="3" stroke-linecap="round"/>
                                    </g>
                                </g>
                                <g id="op-arm-front">
                                    <path d="M174 134 L186 164" stroke="#eae6dc" stroke-width="11" stroke-linecap="round"/>
                                    <g id="op-fore-front">
                                        <path d="M186 164 L204 174" stroke="#eae6dc" stroke-width="10" stroke-linecap="round"/>
                                        <rect x="196" y="160" width="24" height="18" rx="2.5" fill="#1b2434" stroke="#e3c06f" stroke-width="1.5" transform="rotate(-14 208 169)"/>
                                        <circle cx="204" cy="175" r="5.5" fill="#edc09b"/>
                                    </g>
                                </g>
                                <g id="op-head">
                                    <rect x="168" y="110" width="14" height="16" rx="5" fill="#e1b18b"/>
                                    <circle cx="176" cy="94" r="24" fill="#edc09b"/>
                                    <circle cx="155" cy="96" r="4.5" fill="#e1b18b"/>
                                    <path d="M150 93 C150 67 202 64 203 91 C195 79 175 78 166 84 C160 88 156 90 150 93 Z" fill="#11161f"/>
                                    <g id="op-eye-blink">
                                        <circle cx="187" cy="94" r="2.6" fill="#11161f"/>
                                    </g>
                                    <path d="M180 105 Q187 110 194 104" stroke="#85442b" stroke-width="2.1" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>
                    </div>
                </div>
            </section>

            {{-- ACT 02 — KENANGAN DALAM FOTO (Deck -> Polaroid Stack -> Curated Gallery) --}}
            @if ($hasPhotos)
                <section id="scene-photos" class="stage-act" data-act="photos" data-scene-key="photos" aria-label="Kenangan dalam Foto">
                    <div class="act-inner photos-stage-layout">
                        <div class="act-copy" id="photoCopy">
                            <p class="scene-chapter-meta">
                                <span class="meta-dash"></span>
                                <span>Kenangan dalam Foto</span>
                            </p>
                            <h2 class="section-display">
                                <span class="k-line"><span class="k-line-inner js-ph-line">Momen nyata</span></span>
                                <span class="k-line"><span class="k-line-inner js-ph-line">dari jurnal PKL-mu.</span></span>
                            </h2>
                            <p class="editorial-footnote">Dokumentasi yang terverifikasi dari {{ count($recap['photos']) }} unggahan jurnal selama 2026.</p>

                            <div class="char-stage" style="max-width:250px;margin:14px 0 0;" aria-hidden="true">
                                <svg class="char-svg" viewBox="0 0 280 230" fill="none">
                                    <ellipse cx="140" cy="212" rx="44" ry="5.5" fill="rgba(0,0,0,0.42)"/>
                                    <g id="cam-student">
                                        <path d="M124 166 L118 206" stroke="#1b2434" stroke-width="14" stroke-linecap="round"/>
                                        <path d="M156 166 L162 206" stroke="#263246" stroke-width="14" stroke-linecap="round"/>
                                        <g id="cam-torso">
                                            <path d="M110 108 L170 108 L166 170 L114 170 Z" fill="#eae6dc"/>
                                            <path d="M135 108 L145 108 L144 152 L140 158 L136 152 Z" fill="#2553a8"/>
                                            <rect x="133" y="138" width="14" height="15" rx="2" fill="#e3c06f"/>
                                        </g>
                                        <g id="cam-arm-photo">
                                            <path d="M112 120 L82 138 L76 118" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                            <rect x="52" y="88" width="38" height="44" rx="2.5" fill="#f4eee1" transform="rotate(-10 71 110)"/>
                                            <rect x="56" y="92" width="30" height="28" rx="1" fill="#2553a8" opacity="0.65" transform="rotate(-10 71 106)"/>
                                            <circle cx="76" cy="120" r="5.5" fill="#edc09b"/>
                                        </g>
                                        <g id="cam-arm-camera">
                                            <path d="M168 120 L194 138 L200 112" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                            <rect x="176" y="84" width="46" height="32" rx="6" fill="#1b2434" stroke="#e3c06f" stroke-width="1.6"/>
                                            <circle cx="199" cy="100" r="9.5" fill="#0c0f14" stroke="#f4eee1" stroke-width="1.8"/>
                                            <circle id="cam-flash" cx="212" cy="92" r="3" fill="#f2d99a" opacity="0.6"/>
                                            <circle id="cam-shutter-ring" cx="199" cy="100" r="9.5" stroke="#e3c06f" stroke-width="1.5" fill="none" opacity="0"/>
                                            <circle cx="201" cy="114" r="5.5" fill="#edc09b"/>
                                        </g>
                                        <g id="cam-head">
                                            <circle cx="140" cy="78" r="24" fill="#edc09b"/>
                                            <path d="M115 76 C115 50 165 48 166 76 C156 63 130 63 115 76 Z" fill="#11161f"/>
                                            <g id="cam-eyes">
                                                <circle cx="132" cy="78" r="2.5" fill="#11161f"/>
                                                <circle cx="148" cy="78" r="2.5" fill="#11161f"/>
                                            </g>
                                            <path d="M133 88 Q140 94 147 88" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>

                        <div class="photo-deck-arena{{ count($recap['photos']) === 1 ? ' is-single' : '' }}" id="photoDeckArena">
                            @foreach ($recap['photos'] as $pIdx => $photo)
                                <figure class="photo-card js-deck-card{{ $pIdx >= 4 ? ' is-extra' : '' }}" data-card-idx="{{ $pIdx }}">
                                    <div class="photo-frame">
                                        <img src="{{ $photo['url'] }}"
                                             alt="Dokumentasi jurnal tanggal {{ $photo['date_label'] }}"
                                             loading="lazy"
                                             decoding="async">
                                    </div>
                                    <figcaption>
                                        <div class="photo-meta">
                                            <span>{{ $photo['date_label'] }}</span>
                                            <span>{{ str_pad((string) ($pIdx + 1), 2, '0', STR_PAD_LEFT) }}/{{ str_pad((string) count($recap['photos']), 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <p class="photo-meta-caption">{{ $photo['excerpt'] }}</p>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- ACT 03 — KEHADIRAN (Calendar morph -> Chronograph Dial + Runner) --}}
            <section id="scene-attendance" class="stage-act" data-act="attendance" data-scene-key="attendance" aria-label="Statistik Kehadiran">
                <div class="act-inner story-grid is-reverse">
                    <div class="char-stage" id="attActorStage" aria-hidden="true">
                        <svg class="char-svg" viewBox="0 0 360 310" fill="none">
                            <g id="att-dial" transform="translate(238, 92)">
                                <circle cx="0" cy="0" r="64" fill="rgba(11,20,36,0.72)" stroke="rgba(244,238,225,0.14)" stroke-width="1.5"/>
                                <circle cx="0" cy="0" r="56" fill="none" stroke="rgba(244,238,225,0.08)" stroke-width="6"/>
                                <circle id="att-dial-arc" cx="0" cy="0" r="56" fill="none" stroke="#e3c06f" stroke-width="6"
                                        stroke-linecap="round" pathLength="100" stroke-dasharray="100" stroke-dashoffset="100"
                                        transform="rotate(-90)"/>
                                @for ($tick = 0; $tick < 12; $tick++)
                                    @php $ang = deg2rad($tick * 30); $x1 = round(cos($ang)*46, 2); $y1 = round(sin($ang)*46, 2); $x2 = round(cos($ang)*50, 2); $y2 = round(sin($ang)*50, 2); @endphp
                                    <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" stroke="rgba(244,238,225,0.34)" stroke-width="1.4"/>
                                @endfor
                                <line id="att-sec-hand" x1="0" y1="6" x2="0" y2="-38" stroke="#f2d99a" stroke-width="1.8" stroke-linecap="round"/>
                                <circle cx="0" cy="0" r="3.2" fill="#e3c06f"/>
                                <text x="0" y="28" text-anchor="middle" fill="#f4eee1" font-size="13" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">{{ $onTimePct }}%</text>
                            </g>
                            <g id="att-slipstream">
                                <line x1="22" y1="146" x2="86" y2="146" stroke="rgba(58,107,196,0.55)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="12" y1="176" x2="68" y2="176" stroke="rgba(227,192,111,0.6)" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="28" y1="206" x2="90" y2="206" stroke="rgba(244,238,225,0.32)" stroke-width="1.5" stroke-linecap="round"/>
                            </g>
                            <line x1="18" y1="262" x2="342" y2="262" stroke="rgba(244,238,225,0.2)" stroke-width="1.5"/>
                            <g id="att-runner">
                                <ellipse id="att-shadow" cx="152" cy="262" rx="38" ry="6" fill="rgba(0,0,0,0.48)"/>
                                <g id="att-leg-back">
                                    <path d="M144 184 L126 218" stroke="#1b2434" stroke-width="14" stroke-linecap="round"/>
                                    <g id="att-shin-back">
                                        <path d="M126 218 L104 244" stroke="#1b2434" stroke-width="12" stroke-linecap="round"/>
                                        <path d="M98 244 L118 249" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                    </g>
                                </g>
                                <g id="att-arm-back">
                                    <path d="M146 132 L118 156" stroke="#d6d1c6" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="116" cy="158" r="5.5" fill="#d9aa84"/>
                                </g>
                                <g id="att-torso" transform="rotate(7 152 158)">
                                    <path d="M134 124 L172 124 L168 186 L130 186 Z" fill="#eae6dc"/>
                                    <path id="att-tie" d="M161 128 L169 128 L164 170 L156 174 L154 166 Z" fill="#2553a8"/>
                                    <rect x="155" y="152" width="11" height="14" rx="2" fill="#e3c06f"/>
                                </g>
                                <g id="att-leg-front">
                                    <path d="M156 184 L182 214" stroke="#263246" stroke-width="14.5" stroke-linecap="round"/>
                                    <g id="att-shin-front">
                                        <path d="M182 214 L180 250" stroke="#263246" stroke-width="12.5" stroke-linecap="round"/>
                                        <path d="M174 251 L197 252" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                        <line x1="174" y1="249" x2="182" y2="249" stroke="#e3c06f" stroke-width="3" stroke-linecap="round"/>
                                    </g>
                                </g>
                                <g id="att-arm-front">
                                    <path d="M160 132 L188 148" stroke="#eae6dc" stroke-width="11" stroke-linecap="round"/>
                                    <g id="att-fore-front">
                                        <path d="M188 148 L206 132" stroke="#eae6dc" stroke-width="10" stroke-linecap="round"/>
                                        <rect x="197" y="133" width="9" height="6" rx="1.5" fill="#e3c06f" transform="rotate(-38 201 136)"/>
                                        <circle cx="208" cy="130" r="5.5" fill="#edc09b"/>
                                    </g>
                                </g>
                                <g id="att-head">
                                    <rect x="156" y="110" width="13" height="15" rx="5" fill="#e1b18b"/>
                                    <circle cx="166" cy="92" r="23" fill="#edc09b"/>
                                    <path d="M142 90 C142 66 190 64 191 89 C182 77 162 76 154 83 Z" fill="#11161f"/>
                                    <g id="att-eye-blink">
                                        <circle cx="176" cy="92" r="2.6" fill="#11161f"/>
                                    </g>
                                    <path d="M170 102 Q176 107 183 101" stroke="#85442b" stroke-width="2.1" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>
                    </div>

                    <div class="act-copy" id="attCopy">
                        <p class="scene-chapter-meta">
                            <span class="meta-dash"></span>
                            <span>Kehadiran 2026</span>
                        </p>
                        <h2 class="section-display">
                            <span class="k-line"><span class="k-line-inner js-att-line">Setiap langkah hadir</span></span>
                            <span class="k-line"><span class="k-line-inner js-att-line">yang tercatat.</span></span>
                        </h2>
                        <div class="stat-ledgers">
                            <div class="stat-ledger-item">
                                <span class="stat-hairline js-att-rule"></span>
                                <div class="stat-label">Tepat Waktu</div>
                                <div class="stat-num is-brass js-count" id="attStatTw" data-target="{{ (int) $att['tepat_waktu'] }}">{{ (int) $att['tepat_waktu'] }}</div>
                                <div class="stat-unit">hari tepat waktu</div>
                            </div>
                            <div class="stat-ledger-item">
                                <span class="stat-hairline js-att-rule"></span>
                                <div class="stat-label">Terlambat</div>
                                <div class="stat-num js-count" id="attStatTl" data-target="{{ (int) $att['terlambat'] }}">{{ (int) $att['terlambat'] }}</div>
                                <div class="stat-unit">hari terlambat</div>
                            </div>
                        </div>
                        @if ((int) $att['total_hari_kehadiran'] > 0)
                            <p class="inline-metric">
                                Total hari kehadiran tercatat: {{ number_format((int) $att['total_hari_kehadiran'], 0, ',', '.') }} hari
                                @if ($att['active_months'] > 0)
                                    &middot; tersebar di {{ $att['active_months'] }} bulan
                                @endif
                            </p>
                        @endif
                        <p class="editorial-footnote">{{ $recap['attendance_narrative'] }}</p>
                    </div>
                </div>
            </section>

            {{-- ACT 04 — PRODUKTIVITAS JURNAL --}}
            <section id="scene-journal" class="stage-act" data-act="journal" data-scene-key="journal" aria-label="Produktivitas Jurnal">
                <div class="act-inner story-grid">
                    <div class="act-copy" id="jurCopy">
                        <p class="scene-chapter-meta">
                            <span class="meta-dash"></span>
                            <span>Produktivitas Jurnal</span>
                        </p>
                        <div class="journal-monument">
                            <span class="journal-big-num js-count" id="jurStatTotal" data-target="{{ (int) $jur['total_jurnal'] }}">{{ (int) $jur['total_jurnal'] }}</span>
                            <span class="journal-big-label">catatan jurnal PKL sepanjang 2026</span>
                        </div>
                        <p class="editorial-footnote">{{ $recap['journal_narrative'] }}</p>
                        @if (!empty($jur['top_activities']))
                            <div class="activity-index">
                                <div class="stat-label">Aktivitas yang Sering Muncul</div>
                                <div class="activity-list">
                                    @foreach ($jur['top_activities'] as $activity)
                                        <span class="activity-tag">{{ $activity }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="char-stage" id="jurActorStage" aria-hidden="true">
                        <svg class="char-svg" viewBox="0 0 360 300" fill="none">
                            <g id="jur-peel-sheet">
                                <rect x="112" y="138" width="44" height="30" rx="2.5" fill="#f4eee1" stroke="#e3c06f" stroke-width="1.2"/>
                                <line x1="119" y1="148" x2="148" y2="148" stroke="#2553a8" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="119" y1="156" x2="142" y2="156" stroke="#64748b" stroke-width="1.5" stroke-linecap="round"/>
                            </g>
                            <rect x="26" y="218" width="308" height="10" rx="3" fill="#182724"/>
                            <line x1="26" y1="218" x2="334" y2="218" stroke="rgba(227,192,111,0.34)" stroke-width="1.2"/>
                            <rect x="52" y="228" width="10" height="44" fill="#111b19"/>
                            <rect x="298" y="228" width="10" height="44" fill="#111b19"/>
                            <g id="jur-body">
                                <path d="M128 134 L190 134 L186 218 L132 218 Z" fill="#eae6dc"/>
                                <path d="M153 134 L165 134 L163 184 L159 190 L155 184 Z" fill="#2553a8"/>
                                <rect x="151" y="168" width="16" height="16" rx="2" fill="#e3c06f"/>
                            </g>
                            <g id="jur-head">
                                <rect x="152" y="118" width="14" height="18" rx="5" fill="#e1b18b"/>
                                <circle cx="159" cy="98" r="24" fill="#edc09b"/>
                                <path d="M134 96 C134 70 184 68 185 96 C175 83 149 83 134 96 Z" fill="#11161f"/>
                                <g id="jur-eyes-blink">
                                    <circle cx="151" cy="99" r="2.5" fill="#11161f"/>
                                    <circle cx="167" cy="99" r="2.5" fill="#11161f"/>
                                </g>
                                <path d="M152 109 Q159 114 166 109" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                            </g>
                            <g id="jur-book">
                                <path d="M58 214 L110 206 L162 214 L162 218 L58 218 Z" fill="#f4eee1"/>
                                <line x1="110" y1="206" x2="110" y2="218" stroke="#c8a454" stroke-width="1.5"/>
                                <line pathLength="100" id="jur-ink-1" x1="68" y1="210" x2="104" y2="209" stroke="#2553a8" stroke-width="1.4" stroke-dasharray="100" stroke-dashoffset="100"/>
                                <line pathLength="100" id="jur-ink-2" x1="116" y1="209" x2="150" y2="211" stroke="#2553a8" stroke-width="1.4" stroke-dasharray="100" stroke-dashoffset="100"/>
                            </g>
                            <g id="jur-write-arm">
                                <path d="M138 156 L112 188 L122 204" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="122" cy="204" r="5.5" fill="#edc09b"/>
                                <line x1="122" y1="204" x2="106" y2="188" stroke="#e3c06f" stroke-width="3.2" stroke-linecap="round"/>
                            </g>
                            <g id="jur-stack">
                                <rect x="38" y="209" width="38" height="9" rx="1.5" fill="#2553a8"/>
                                <rect x="40" y="200" width="36" height="9" rx="1.5" fill="#e3c06f"/>
                                <rect id="jur-stack-top" x="39" y="191" width="37" height="9" rx="1.5" fill="#f4eee1"/>
                            </g>
                            <g id="jur-laptop">
                                <path d="M196 218 L286 218 L296 164 L206 164 Z" fill="#263246"/>
                                <rect x="208" y="168" width="76" height="44" rx="3" fill="#0c0f14"/>
                                <line id="jur-code-1" x1="218" y1="180" x2="256" y2="180" stroke="#e3c06f" stroke-width="2.4" stroke-linecap="round"/>
                                <line id="jur-code-2" x1="218" y1="190" x2="270" y2="190" stroke="#3a6bc4" stroke-width="2.4" stroke-linecap="round"/>
                                <line id="jur-code-3" x1="218" y1="200" x2="246" y2="200" stroke="rgba(244,238,225,0.45)" stroke-width="2.2" stroke-linecap="round"/>
                                <rect id="jur-cursor" x="250" y="198" width="6" height="4" fill="#f2d99a"/>
                            </g>
                        </svg>
                    </div>
                </div>
            </section>

            {{-- ACT 05 — PREDIKAT "SI PALING" (7 Bespoke Choreographies, Unified Student) --}}
            <section id="scene-predicate" class="stage-act" data-act="predicate" data-scene-key="predicate" data-pred-variant="{{ $predicateVariant }}" aria-label="Predikat Unik">
                <div class="act-inner story-grid is-reverse">
                    <div class="char-stage" id="predActorStage" aria-hidden="true">
                        {{-- 1) KONSISTEN --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'konsisten' ? ' is-active' : '' }}" data-pred-variant="konsisten" viewBox="0 0 360 300" fill="none">
                            <defs><clipPath id="pk-kon-cal-clip"><rect x="28" y="34" width="304" height="72" rx="8"/></clipPath></defs>
                            <rect x="28" y="34" width="304" height="72" rx="8" fill="rgba(12,15,20,0.55)" stroke="rgba(244,238,225,0.16)" stroke-width="1.2"/>
                            <g clip-path="url(#pk-kon-cal-clip)">
                                <g id="pk-kon-cal-strip">
                                    @foreach (['S','S','R','K','J','S','M','S','S','R','K','J','S','M'] as $ci => $dayLbl)
                                        @php $cx = 40 + ($ci * 44); @endphp
                                        <g>
                                            <rect x="{{ $cx }}" y="44" width="34" height="52" rx="6" fill="rgba(27,36,52,0.88)" stroke="rgba(244,238,225,0.12)" stroke-width="1"/>
                                            <text x="{{ $cx + 17 }}" y="62" text-anchor="middle" fill="#f4eee1" font-size="10" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">{{ $dayLbl }}</text>
                                            <circle cx="{{ $cx + 17 }}" cy="81" r="7" fill="rgba(227,192,111,0.18)"/>
                                            <path d="M{{ $cx + 13.5 }} 81 L{{ $cx + 16 }} 83.8 L{{ $cx + 21 }} 78.2" stroke="#e3c06f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </g>
                                    @endforeach
                                </g>
                            </g>
                            <line x1="22" y1="256" x2="338" y2="256" stroke="rgba(244,238,225,0.2)" stroke-width="1.5"/>
                            <ellipse id="pk-kon-shadow" cx="176" cy="256" rx="38" ry="6" fill="rgba(0,0,0,0.48)"/>
                            <g id="pk-kon-walker">
                                <g id="pk-kon-leg-back">
                                    <path d="M168 182 L164 218 L161 247" stroke="#1b2434" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M156 248 L177 249" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                </g>
                                <g id="pk-kon-arm-back">
                                    <path d="M164 134 L148 166" stroke="#d6d1c6" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="146" cy="169" r="5.5" fill="#d9aa84"/>
                                </g>
                                <g id="pk-kon-torso">
                                    <rect x="132" y="124" width="22" height="54" rx="8" fill="#6b4423"/>
                                    <path d="M152 124 L190 124 L188 184 L150 184 Z" fill="#eae6dc"/>
                                    <path d="M177 128 L185 128 L188 166 L181 172 L177 164 Z" fill="#2553a8"/>
                                    <rect x="179" y="150" width="11" height="14" rx="2" fill="#e3c06f"/>
                                </g>
                                <g id="pk-kon-leg-front">
                                    <path d="M178 182 L184 218 L186 247" stroke="#263246" stroke-width="14" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M180 248 L203 249" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                    <line x1="180" y1="246" x2="188" y2="246" stroke="#e3c06f" stroke-width="3" stroke-linecap="round"/>
                                </g>
                                <g id="pk-kon-arm-front">
                                    <path d="M174 134 L194 166" stroke="#eae6dc" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="195" cy="169" r="5.5" fill="#edc09b"/>
                                </g>
                                <g id="pk-kon-head">
                                    <circle cx="176" cy="96" r="23" fill="#edc09b"/>
                                    <path d="M151 94 C151 69 201 66 202 93 C194 81 174 80 164 86 Z" fill="#11161f"/>
                                    <g id="pk-kon-eye"><circle cx="186" cy="96" r="2.6" fill="#11161f"/></g>
                                    <path d="M179 107 Q186 112 193 106" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>

                        {{-- 2) TEPAT WAKTU --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'tepat_waktu' ? ' is-active' : '' }}" data-pred-variant="tepat_waktu" viewBox="0 0 360 300" fill="none">
                            <rect x="256" y="114" width="12" height="142" fill="#263246"/>
                            <rect x="242" y="246" width="40" height="10" rx="2" fill="#1b2434"/>
                            <circle cx="262" cy="84" r="42" fill="rgba(12,15,20,0.75)" stroke="#e3c06f" stroke-width="2.2"/>
                            <line id="pk-tw-hour" x1="262" y1="84" x2="262" y2="62" stroke="#e3c06f" stroke-width="2.8" stroke-linecap="round"/>
                            <line id="pk-tw-min" x1="262" y1="84" x2="284" y2="84" stroke="#f2d99a" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="262" cy="84" r="3" fill="#f2d99a"/>
                            <g id="pk-tw-check-badge">
                                <circle cx="298" cy="48" r="14" fill="#10b981"/>
                                <path d="M291 48 L296 53 L306 43" stroke="#f4eee1" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <g id="pk-tw-lines">
                                <line x1="22" y1="142" x2="78" y2="142" stroke="rgba(58,107,196,0.55)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="12" y1="168" x2="64" y2="168" stroke="rgba(227,192,111,0.6)" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="26" y1="194" x2="76" y2="194" stroke="rgba(244,238,225,0.32)" stroke-width="1.6" stroke-linecap="round"/>
                            </g>
                            <line x1="20" y1="256" x2="340" y2="256" stroke="rgba(244,238,225,0.2)" stroke-width="1.5"/>
                            <g id="pk-tw-runner">
                                <ellipse id="pk-tw-shadow" cx="144" cy="256" rx="38" ry="6" fill="rgba(0,0,0,0.48)"/>
                                <g id="pk-tw-leg-back">
                                    <path d="M136 180 L114 214 L92 238" stroke="#1b2434" stroke-width="13.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M88 238 L108 244" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                </g>
                                <g id="pk-tw-arm-back">
                                    <path d="M138 130 L108 152" stroke="#d6d1c6" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="106" cy="154" r="5.5" fill="#d9aa84"/>
                                </g>
                                <g id="pk-tw-torso" transform="rotate(6 144 156)">
                                    <path d="M126 122 L166 122 L162 182 L122 182 Z" fill="#eae6dc"/>
                                    <path d="M153 126 L161 126 L158 168 L150 172 Z" fill="#2553a8"/>
                                    <rect x="148" y="150" width="11" height="14" rx="2" fill="#e3c06f"/>
                                </g>
                                <g id="pk-tw-leg-front">
                                    <path d="M148 180 L176 210 L174 246" stroke="#263246" stroke-width="14.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M168 247 L192 248" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                </g>
                                <g id="pk-tw-arm-front">
                                    <path d="M154 130 L186 142 L200 122" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="190" y="124" width="9" height="7" rx="1.5" fill="#e3c06f"/>
                                    <circle cx="201" cy="120" r="5.5" fill="#edc09b"/>
                                </g>
                                <g id="pk-tw-head">
                                    <circle cx="158" cy="92" r="23" fill="#edc09b"/>
                                    <path d="M134 90 C134 66 182 64 183 89 C174 77 154 76 146 83 Z" fill="#11161f"/>
                                    <g id="pk-tw-eye"><circle cx="168" cy="92" r="2.6" fill="#11161f"/></g>
                                    <path d="M162 102 Q168 107 175 101" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>

                        {{-- 3) GERCEP ABSEN --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'gercep_absen' ? ' is-active' : '' }}" data-pred-variant="gercep_absen" viewBox="0 0 360 300" fill="none">
                            <g id="pk-grc-signals">
                                <line x1="278" y1="74" x2="298" y2="62" stroke="#e3c06f" stroke-width="2.2" stroke-linecap="round"/>
                                <line x1="286" y1="98" x2="308" y2="94" stroke="#10b981" stroke-width="2.2" stroke-linecap="round"/>
                                <line x1="48" y1="138" x2="88" y2="138" stroke="rgba(58,107,196,0.5)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="36" y1="158" x2="76" y2="158" stroke="rgba(227,192,111,0.55)" stroke-width="1.8" stroke-linecap="round"/>
                            </g>
                            <ellipse id="pk-grc-shadow" cx="152" cy="256" rx="40" ry="6" fill="rgba(0,0,0,0.48)"/>
                            <g id="pk-grc-body">
                                <path d="M136 184 L130 248" stroke="#1b2434" stroke-width="14" stroke-linecap="round"/>
                                <path d="M118 249 L140 249" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                <path d="M168 184 L176 248" stroke="#263246" stroke-width="14" stroke-linecap="round"/>
                                <path d="M166 249 L189 249" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                <g id="pk-grc-torso">
                                    <path d="M124 122 L180 122 L176 186 L128 186 Z" fill="#eae6dc"/>
                                    <path d="M147 122 L157 122 L156 168 L152 174 L148 168 Z" fill="#2553a8"/>
                                    <rect x="145" y="152" width="14" height="15" rx="2" fill="#e3c06f"/>
                                </g>
                                <g id="pk-grc-arm-left">
                                    <path d="M126 134 L108 172" stroke="#d6d1c6" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="107" cy="175" r="5.5" fill="#d9aa84"/>
                                </g>
                                <g id="pk-grc-arm-phone">
                                    <path d="M178 134 L210 152 L232 118" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                    <g id="pk-grc-phone">
                                        <rect x="220" y="76" width="46" height="78" rx="9" fill="#0c0f14" stroke="#e3c06f" stroke-width="2"/>
                                        <rect x="226" y="85" width="34" height="54" rx="4" fill="#1b2434"/>
                                        <circle id="pk-grc-ripple" cx="243" cy="112" r="10" stroke="#10b981" stroke-width="2" fill="none" opacity="0"/>
                                        <circle id="pk-grc-screen-ok" cx="243" cy="112" r="11" fill="#10b981"/>
                                        <path pathLength="100" id="pk-grc-check-stroke" d="M237.5 112 L241.5 116 L249 108" stroke="#f4eee1" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="100" stroke-dashoffset="0"/>
                                        <rect x="238" y="144" width="10" height="2.8" rx="1.4" fill="rgba(244,238,225,0.45)"/>
                                    </g>
                                    <circle id="pk-grc-thumb" cx="223" cy="116" r="6.5" fill="#edc09b"/>
                                </g>
                                <g id="pk-grc-head">
                                    <circle cx="152" cy="92" r="24" fill="#edc09b"/>
                                    <path d="M127 90 C127 64 177 62 178 90 C168 77 142 77 127 90 Z" fill="#11161f"/>
                                    <g id="pk-grc-eyes">
                                        <circle cx="145" cy="92" r="2.5" fill="#11161f"/>
                                        <circle cx="160" cy="92" r="2.5" fill="#11161f"/>
                                    </g>
                                    <path d="M145 103 Q153 109 161 102" stroke="#85442b" stroke-width="2.1" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>

                        {{-- 4) PRODUKTIF --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'produktif' ? ' is-active' : '' }}" data-pred-variant="produktif" viewBox="0 0 360 300" fill="none">
                            <g id="pk-pro-gear" opacity="0.68">
                                <circle cx="68" cy="84" r="18" stroke="#e3c06f" stroke-width="4" stroke-dasharray="7 5"/>
                                <circle cx="68" cy="84" r="6" fill="#e3c06f"/>
                            </g>
                            <g id="pk-pro-task-1">
                                <rect x="234" y="64" width="74" height="26" rx="5" fill="rgba(16,185,129,0.16)" stroke="rgba(110,231,183,0.6)" stroke-width="1.2"/>
                                <circle cx="247" cy="77" r="5" fill="#10b981"/>
                                <line x1="258" y1="77" x2="296" y2="77" stroke="#f4eee1" stroke-width="2.2" stroke-linecap="round"/>
                            </g>
                            <g id="pk-pro-task-2">
                                <rect x="248" y="102" width="66" height="24" rx="5" fill="rgba(227,192,111,0.14)" stroke="rgba(227,192,111,0.55)" stroke-width="1.2"/>
                                <circle cx="261" cy="114" r="4.5" fill="#e3c06f"/>
                                <line x1="271" y1="114" x2="302" y2="114" stroke="#f2d99a" stroke-width="2" stroke-linecap="round"/>
                            </g>
                            <rect x="28" y="220" width="304" height="10" rx="3" fill="#182130"/>
                            <line x1="28" y1="220" x2="332" y2="220" stroke="rgba(227,192,111,0.3)" stroke-width="1.2"/>
                            <rect x="56" y="230" width="10" height="40" fill="#101722"/>
                            <rect x="294" y="230" width="10" height="40" fill="#101722"/>
                            <g id="pk-pro-torso">
                                <path d="M118 134 L178 134 L174 220 L122 220 Z" fill="#eae6dc"/>
                                <path d="M142 134 L154 134 L152 184 L148 190 L144 184 Z" fill="#2553a8"/>
                                <rect x="140" y="168" width="16" height="16" rx="2" fill="#e3c06f"/>
                            </g>
                            <g id="pk-pro-head">
                                <circle cx="148" cy="100" r="24" fill="#edc09b"/>
                                <path d="M123 98 C123 72 173 70 174 98 C164 85 138 85 123 98 Z" fill="#11161f"/>
                                <g id="pk-pro-eyes">
                                    <circle cx="140" cy="101" r="2.5" fill="#11161f"/>
                                    <circle cx="156" cy="101" r="2.5" fill="#11161f"/>
                                </g>
                                <path d="M142 111 Q148 116 154 111" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                            </g>
                            <g id="pk-pro-arm-l">
                                <path d="M128 160 L152 194 L184 204" stroke="#eae6dc" stroke-width="10.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="186" cy="204" r="5.5" fill="#edc09b"/>
                            </g>
                            <g id="pk-pro-arm-r">
                                <path d="M168 160 L190 192 L212 202" stroke="#d6d1c6" stroke-width="10.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="214" cy="202" r="5.5" fill="#d9aa84"/>
                            </g>
                            <path d="M180 220 L274 220 L286 162 L192 162 Z" fill="#263246"/>
                            <rect x="194" y="166" width="80" height="46" rx="3" fill="#0c0f14"/>
                            <line id="pk-pro-bar-1" x1="204" y1="179" x2="260" y2="179" stroke="#10b981" stroke-width="3" stroke-linecap="round"/>
                            <line id="pk-pro-bar-2" x1="204" y1="190" x2="248" y2="190" stroke="#e3c06f" stroke-width="3" stroke-linecap="round"/>
                            <line id="pk-pro-bar-3" x1="204" y1="201" x2="240" y2="201" stroke="#3a6bc4" stroke-width="2.6" stroke-linecap="round"/>
                        </svg>

                        {{-- 5) RAJIN --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'rajin' ? ' is-active' : '' }}" data-pred-variant="rajin" viewBox="0 0 360 300" fill="none">
                            <circle id="pk-raj-glow" cx="84" cy="78" r="42" fill="rgba(227,192,111,0.1)"/>
                            <path d="M62 218 L62 112 L88 90" stroke="#94a3b8" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M72 88 L108 88 L98 70 L82 70 Z" fill="#e3c06f"/>
                            <rect x="28" y="218" width="304" height="10" rx="3" fill="#182724"/>
                            <line x1="28" y1="218" x2="332" y2="218" stroke="rgba(227,192,111,0.3)" stroke-width="1.2"/>
                            <rect x="56" y="228" width="10" height="40" fill="#111b19"/>
                            <rect x="294" y="228" width="10" height="40" fill="#111b19"/>
                            <g id="pk-raj-stack">
                                <rect x="228" y="208" width="68" height="10" rx="1.5" fill="#2553a8"/>
                                <rect x="231" y="198" width="62" height="10" rx="1.5" fill="#e3c06f"/>
                                <rect x="229" y="188" width="66" height="10" rx="1.5" fill="#d6d1c6"/>
                                <rect id="pk-raj-sheet-top" x="232" y="178" width="60" height="10" rx="1.5" fill="#f4eee1"/>
                            </g>
                            <g id="pk-raj-falling-sheet">
                                <rect x="238" y="102" width="44" height="26" rx="2.5" fill="#f4eee1" stroke="#e3c06f" stroke-width="1.2"/>
                                <line x1="245" y1="111" x2="274" y2="111" stroke="#2553a8" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="245" y1="119" x2="268" y2="119" stroke="#64748b" stroke-width="1.6" stroke-linecap="round"/>
                            </g>
                            <path d="M108 214 L148 206 L188 214 L188 218 L108 218 Z" fill="#f4eee1"/>
                            <line x1="148" y1="206" x2="148" y2="218" stroke="#c8a454" stroke-width="1.4"/>
                            <line pathLength="100" id="pk-raj-ink" x1="116" y1="210" x2="142" y2="209" stroke="#2553a8" stroke-width="1.5" stroke-dasharray="100" stroke-dashoffset="100"/>
                            <g id="pk-raj-torso">
                                <path d="M126 134 L186 134 L182 218 L130 218 Z" fill="#eae6dc"/>
                                <path d="M150 134 L162 134 L160 184 L156 190 L152 184 Z" fill="#2553a8"/>
                                <rect x="148" y="168" width="16" height="16" rx="2" fill="#e3c06f"/>
                            </g>
                            <g id="pk-raj-head">
                                <circle cx="156" cy="100" r="24" fill="#edc09b"/>
                                <path d="M131 98 C131 72 181 70 182 98 C172 85 146 85 131 98 Z" fill="#11161f"/>
                                <g id="pk-raj-eyes">
                                    <circle cx="148" cy="101" r="2.5" fill="#11161f"/>
                                    <circle cx="164" cy="101" r="2.5" fill="#11161f"/>
                                </g>
                                <path d="M150 111 Q156 116 162 111" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                            </g>
                            <g id="pk-raj-arm">
                                <path d="M170 158 L156 194 L138 206" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="138" cy="206" r="5.5" fill="#edc09b"/>
                                <line x1="138" y1="206" x2="120" y2="188" stroke="#e3c06f" stroke-width="3.2" stroke-linecap="round"/>
                            </g>
                        </svg>

                        {{-- 6) PEJUANG --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'pejuang' ? ' is-active' : '' }}" data-pred-variant="pejuang" viewBox="0 0 360 300" fill="none">
                            <path d="M16 264 L126 226 L236 178 L344 146 L344 282 L16 282 Z" fill="rgba(27,36,52,0.82)" stroke="rgba(244,238,225,0.2)" stroke-width="1.4"/>
                            <path d="M40 280 L154 238 L266 192 L344 168" stroke="rgba(227,192,111,0.18)" stroke-width="1" stroke-dasharray="4 5"/>
                            <line x1="286" y1="84" x2="286" y2="162" stroke="#f4eee1" stroke-width="3.5" stroke-linecap="round"/>
                            <path id="pk-pej-flag" d="M288 88 L328 99 L288 112 Z" fill="#e3c06f"/>
                            <circle id="pk-pej-beacon" cx="286" cy="80" r="5.5" fill="#f2d99a"/>
                            <g id="pk-pej-wind">
                                <line x1="234" y1="92" x2="186" y2="92" stroke="rgba(58,107,196,0.55)" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="252" y1="126" x2="200" y2="126" stroke="rgba(244,238,225,0.42)" stroke-width="1.6" stroke-linecap="round"/>
                                <line x1="120" y1="142" x2="64" y2="142" stroke="rgba(227,192,111,0.5)" stroke-width="1.8" stroke-linecap="round"/>
                            </g>
                            <ellipse id="pk-pej-shadow" cx="142" cy="226" rx="30" ry="5" fill="rgba(0,0,0,0.46)"/>
                            <g id="pk-pej-hiker" transform="rotate(6 142 194)">
                                <g id="pk-pej-leg-back">
                                    <path d="M136 164 L116 200 L102 222" stroke="#1b2434" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M100 222 L118 222" stroke="#d9d2c5" stroke-width="8" stroke-linecap="round"/>
                                </g>
                                <g id="pk-pej-arm-back">
                                    <path d="M138 122 L114 146" stroke="#d6d1c6" stroke-width="10" stroke-linecap="round"/>
                                    <circle cx="112" cy="148" r="5.2" fill="#d9aa84"/>
                                </g>
                                <g id="pk-pej-torso">
                                    <rect x="112" y="110" width="21" height="48" rx="7" fill="#6b4423"/>
                                    <path d="M128 110 L166 110 L164 166 L126 166 Z" fill="#eae6dc"/>
                                    <path d="M153 114 L161 114 L158 152 L150 156 Z" fill="#2553a8"/>
                                    <rect x="148" y="138" width="11" height="13" rx="2" fill="#e3c06f"/>
                                </g>
                                <path id="pk-pej-scarf" d="M134 112 Q108 118 82 110" stroke="#e3c06f" stroke-width="5.5" stroke-linecap="round" fill="none"/>
                                <g id="pk-pej-leg-front">
                                    <path d="M148 164 L168 194 L166 222" stroke="#263246" stroke-width="13.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M164 222 L183 220" stroke="#eae6dc" stroke-width="8" stroke-linecap="round"/>
                                    <line x1="164" y1="220" x2="171" y2="220" stroke="#e3c06f" stroke-width="2.8" stroke-linecap="round"/>
                                </g>
                                <g id="pk-pej-arm-front">
                                    <path d="M154 122 L184 134" stroke="#eae6dc" stroke-width="10.5" stroke-linecap="round"/>
                                    <circle cx="186" cy="135" r="5.5" fill="#edc09b"/>
                                </g>
                                <g id="pk-pej-head">
                                    <circle cx="150" cy="84" r="22" fill="#edc09b"/>
                                    <path d="M128 82 C128 62 172 60 173 82 C164 71 139 71 128 82 Z" fill="#11161f"/>
                                    <g id="pk-pej-eye"><circle cx="159" cy="84" r="2.5" fill="#11161f"/></g>
                                    <path d="M154 93 Q160 97 166 92" stroke="#85442b" stroke-width="2" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>

                        {{-- 7) APRESIASI (Fallback) --}}
                        <svg class="char-svg pred-art{{ $predicateVariant === 'apresiasi' ? ' is-active' : '' }}" data-pred-variant="apresiasi" viewBox="0 0 360 300" fill="none">
                            <path d="M56 244 A124 124 0 0 1 304 244" stroke="rgba(227,192,111,0.34)" stroke-width="1.5" fill="none"/>
                            <path d="M84 244 A96 96 0 0 1 276 244" stroke="rgba(244,238,225,0.12)" stroke-width="1" fill="none" stroke-dasharray="3 6"/>
                            <g id="pk-apr-star" transform="translate(180, 56)">
                                <path d="M0 -18 L4.8 -5.5 L18 -5.5 L7.2 2.8 L11 16 L0 8 L-11 16 L-7.2 2.8 L-18 -5.5 L-4.8 -5.5 Z" fill="#e3c06f"/>
                            </g>
                            <ellipse id="pk-apr-shadow" cx="180" cy="256" rx="38" ry="6" fill="rgba(0,0,0,0.48)"/>
                            <g id="pk-apr-character">
                                <path d="M166 184 L160 248" stroke="#1b2434" stroke-width="14" stroke-linecap="round"/>
                                <path d="M148 249 L169 249" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                <path d="M194 184 L200 248" stroke="#263246" stroke-width="14" stroke-linecap="round"/>
                                <path d="M191 249 L212 249" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                <g id="pk-apr-arm-left">
                                    <path d="M156 132 L134 106 L128 84" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="127" cy="82" r="5.5" fill="#edc09b"/>
                                </g>
                                <g id="pk-apr-arm-right">
                                    <path d="M204 132 L226 106 L232 84" stroke="#eae6dc" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="233" cy="82" r="5.5" fill="#edc09b"/>
                                </g>
                                <g id="pk-apr-torso">
                                    <path d="M152 122 L208 122 L204 186 L156 186 Z" fill="#eae6dc"/>
                                    <path d="M175 122 L185 122 L184 168 L180 174 L176 168 Z" fill="#2553a8"/>
                                    <rect x="173" y="152" width="14" height="15" rx="2" fill="#e3c06f"/>
                                </g>
                                <g id="pk-apr-head">
                                    <circle cx="180" cy="94" r="24" fill="#edc09b"/>
                                    <path d="M155 92 C155 66 205 64 206 92 C196 79 170 79 155 92 Z" fill="#11161f"/>
                                    <g id="pk-apr-eyes">
                                        <circle cx="172" cy="94" r="2.5" fill="#11161f"/>
                                        <circle cx="188" cy="94" r="2.5" fill="#11161f"/>
                                    </g>
                                    <path d="M172 104 Q180 111 188 104" stroke="#85442b" stroke-width="2.2" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>
                    </div>

                    <div class="act-copy" id="predCopy">
                        <p class="scene-chapter-meta" id="predicateEyebrow">
                            <span class="meta-dash"></span>
                            <span>{{ !empty($predicate['has_specific_predicate']) ? 'Predikat Unik 2026' : 'Apresiasi 2026' }}</span>
                        </p>
                        <h2 class="predicate-title" id="predicateTitle">{{ $predicate['predikat'] }}</h2>
                        <div class="predicate-rule" id="predRule"></div>
                        <p class="predicate-reason" id="predicateReason">{{ $predicate['alasan'] }}</p>
                        <p class="predicate-appreciation" id="predicateAppreciation">{{ $predicate['apresiasi'] }}</p>
                        <p class="predicate-source" id="predicateSource">
                            @if (in_array($aiStatus, ['pending', 'processing'], true))
                                Sedang memproses personalisasi AI...
                            @elseif (($predicate['source'] ?? 'fallback') === 'ai')
                                Disusun oleh AI dari ringkasan data aktual (tanpa data sensitif)
                            @else
                                Ringkasan otomatis berdasarkan data aktual tahun 2026
                            @endif
                        </p>
                    </div>
                </div>
            </section>

            {{-- ACT 06 — CLOSING --}}
            <section id="scene-closing" class="stage-act" data-act="closing" data-scene-key="closing" aria-label="Penutup Recap 2026">
                <div class="act-inner story-grid">
                    <div class="act-copy" id="closeCopy">
                        <p class="scene-chapter-meta">
                            <span class="meta-dash"></span>
                            <span>Penutup Recap 2026</span>
                        </p>
                        <h2 class="closing-title" aria-label="Terima Kasih Sudah Menjadi Bagian dari Perjalanan 2026.">
                            <span class="k-line" aria-hidden="true"><span class="k-line-inner js-cl-line">Terima Kasih Sudah</span></span>
                            <span class="k-line" aria-hidden="true"><span class="k-line-inner js-cl-line">Menjadi Bagian dari</span></span>
                            <span class="k-line" aria-hidden="true"><span class="k-line-inner js-cl-line">Perjalanan 2026.</span></span>
                        </h2>
                        <p class="closing-subtext">Sampai jumpa di cerita berikutnya. Terus bertumbuh, belajar, dan ciptakan lebih banyak pengalaman.</p>
                        <div class="closing-actions" id="closeActions">
                            <button type="button" id="btnReplayRecap" class="recap-primary-pill">
                                Lihat Lagi Recap-ku
                            </button>
                            <a href="{{ $dashboardUrl }}" class="recap-ghost-link">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>

                    <div class="char-stage" id="closeActorStage" aria-hidden="true">
                        <svg class="char-svg" viewBox="0 0 340 300" fill="none">
                            <ellipse id="close-shadow" cx="170" cy="256" rx="38" ry="6" fill="rgba(0,0,0,0.48)"/>
                            <g id="close-student">
                                <path d="M156 184 L152 248" stroke="#1b2434" stroke-width="14" stroke-linecap="round"/>
                                <path d="M138 249 L161 249" stroke="#d9d2c5" stroke-width="8.5" stroke-linecap="round"/>
                                <path d="M184 184 L188 248" stroke="#263246" stroke-width="14" stroke-linecap="round"/>
                                <path d="M179 249 L202 249" stroke="#eae6dc" stroke-width="8.5" stroke-linecap="round"/>
                                <g id="close-arm-left">
                                    <path d="M144 134 L126 176" stroke="#d6d1c6" stroke-width="11" stroke-linecap="round"/>
                                    <circle cx="125" cy="179" r="5.5" fill="#d9aa84"/>
                                </g>
                                <g id="close-torso">
                                    <path d="M142 122 L198 122 L194 186 L146 186 Z" fill="#eae6dc"/>
                                    <path id="close-tie" d="M165 122 L175 122 L174 168 L170 174 L166 168 Z" fill="#2553a8"/>
                                    <rect x="163" y="152" width="14" height="15" rx="2" fill="#e3c06f"/>
                                </g>
                                <g id="close-arm-wave">
                                    <path d="M196 132 L226 112" stroke="#eae6dc" stroke-width="11" stroke-linecap="round"/>
                                    <g id="close-forearm-wave">
                                        <path d="M226 112 L242 78" stroke="#eae6dc" stroke-width="10" stroke-linecap="round"/>
                                        <circle cx="244" cy="74" r="6.5" fill="#edc09b"/>
                                    </g>
                                </g>
                                <g id="close-head">
                                    <circle cx="170" cy="94" r="24" fill="#edc09b"/>
                                    <path d="M145 92 C145 66 195 64 196 92 C186 79 160 79 145 92 Z" fill="#11161f"/>
                                    <g id="close-eyes-blink">
                                        <circle cx="162" cy="94" r="2.5" fill="#11161f"/>
                                        <circle cx="178" cy="94" r="2.5" fill="#11161f"/>
                                    </g>
                                    <path d="M162 104 Q170 112 178 104" stroke="#85442b" stroke-width="2.2" stroke-linecap="round" fill="none"/>
                                </g>
                            </g>
                        </svg>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            'use strict';

            var appEl = document.getElementById('recapApp');
            var stageEl = document.getElementById('recapStage');
            var railFill = document.getElementById('railProgressFill');
            var railDots = Array.prototype.slice.call(document.querySelectorAll('.recap-rail-dot'));
            var chapterReadout = document.getElementById('chapterReadout');
            var btnReplay = document.getElementById('btnReplayRecap');

            var hasPhotos = appEl && appEl.getAttribute('data-has-photos') === '1';
            var actKeys = hasPhotos
                ? ['opening', 'photos', 'attendance', 'journal', 'predicate', 'closing']
                : ['opening', 'attendance', 'journal', 'predicate', 'closing'];
            var totalActs = actKeys.length;
            var totalPadded = String(totalActs).padStart(2, '0');

            var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var autoCtx = null;
            var scrollCtx = null;
            var masterST = null;
            var masterTl = null;
            var sceneTimelines = Object.create(null);
            var activeActKey = 'opening';
            var actAnchors = Object.create(null);

            function setCurrentActUI(key) {
                if (activeActKey === key) return;
                activeActKey = key;
                var idx = actKeys.indexOf(key);
                railDots.forEach(function (dot, i) {
                    dot.classList.toggle('is-current', i === idx);
                });
                if (chapterReadout && idx >= 0) {
                    chapterReadout.textContent = String(idx + 1).padStart(2, '0') + ' / ' + totalPadded;
                }
                document.querySelectorAll('.stage-act').forEach(function (el) {
                    el.classList.toggle('is-interactive', el.getAttribute('data-act') === key);
                });
                syncAutonomousPlayback();
            }

            function registerSceneAnim(actKey, anim) {
                if (!sceneTimelines[actKey]) sceneTimelines[actKey] = [];
                sceneTimelines[actKey].push(anim);
                return anim;
            }

            function killSceneAnims(actKey) {
                if (!sceneTimelines[actKey]) return;
                sceneTimelines[actKey].forEach(function (anim) {
                    if (anim && typeof anim.kill === 'function') anim.kill();
                });
                delete sceneTimelines[actKey];
            }

            function syncAutonomousPlayback() {
                var canRun = !reducedMotion && !document.hidden;
                Object.keys(sceneTimelines).forEach(function (key) {
                    var shouldPlay = canRun && (key === activeActKey);
                    sceneTimelines[key].forEach(function (anim) {
                        if (!anim) return;
                        if (shouldPlay) {
                            if (anim.paused()) anim.play();
                        } else {
                            if (!anim.paused()) anim.pause();
                        }
                    });
                });
            }

            function readStudentStats() {
                if (!appEl) return { tw: 0, tl: 0, tj: 0, total_hari: 0 };
                return {
                    tw: Number(appEl.getAttribute('data-stats-tw') || 0),
                    tl: Number(appEl.getAttribute('data-stats-tl') || 0),
                    tj: Number(appEl.getAttribute('data-stats-tj') || 0),
                    total_hari: Number(appEl.getAttribute('data-stats-total') || 0)
                };
            }

            function resolvePredicateVariant(title, s) {
                var t = String(title || '').toLowerCase().trim();
                if (t.indexOf('gercep') !== -1 || t.indexOf('absen') !== -1 || t.indexOf('sigap') !== -1 || t.indexOf('kilat') !== -1 || t.indexOf('cepat') !== -1) return 'gercep_absen';
                if (t.indexOf('tepat waktu') !== -1 || t.indexOf('on time') !== -1 || t.indexOf('paling tepat') !== -1 || t.indexOf('punctual') !== -1 || t.indexOf('awal waktu') !== -1) return 'tepat_waktu';
                if (t.indexOf('konsisten') !== -1 || t.indexOf('teratur') !== -1 || t.indexOf('stabil') !== -1 || t.indexOf('disiplin') !== -1 || t.indexOf('rutin') !== -1) return 'konsisten';
                if (t.indexOf('produktif') !== -1 || t.indexOf('kreatif') !== -1 || t.indexOf('cekatan') !== -1 || t.indexOf('aktif') !== -1 || t.indexOf('inisiatif') !== -1 || t.indexOf('karya') !== -1) return 'produktif';
                if (t.indexOf('rajin') !== -1 || t.indexOf('teliti') !== -1 || t.indexOf('penulis') !== -1 || t.indexOf('jurnal') !== -1 || t.indexOf('catat') !== -1 || t.indexOf('dokumentasi') !== -1 || t.indexOf('rapi') !== -1) return 'rajin';
                if (t.indexOf('pejuang') !== -1 || t.indexOf('tangguh') !== -1 || t.indexOf('gigih') !== -1 || t.indexOf('semangat') !== -1 || t.indexOf('pantang') !== -1 || t.indexOf('bangkit') !== -1 || t.indexOf('bertahan') !== -1) return 'pejuang';
                if (s.tw >= 5 && s.tl === 0 && s.tj >= 5) return 'konsisten';
                if (s.tw >= 3 && s.tl === 0) return 'tepat_waktu';
                if (s.tj >= 10) return 'produktif';
                if (s.tj >= 3 && s.tw === 0 && s.tl === 0) return 'rajin';
                if (s.tl > 0) return 'pejuang';
                return 'apresiasi';
            }

            function createBlinkTimeline(gsap, sel, origin, gap) {
                var tl = gsap.timeline({ repeat: -1, repeatDelay: gap, paused: true });
                tl.to(sel, { scaleY: 0.08, duration: 0.07, ease: 'power1.in', svgOrigin: origin })
                  .to(sel, { scaleY: 1, duration: 0.11, ease: 'power1.out', svgOrigin: origin });
                return tl;
            }

            // Placeholder hook for progressive compatibility
            function playSceneEntrance() {}

            // =========================================================================
            // SISTEM 1: AUTONOMOUS LIVING TIMELINES (terus berjalan saat scroll diam)
            // =========================================================================
            function buildPredicateAutonomous(gsap, predScene, variant) {
                var key = 'predicate';
                killSceneAnims(key);

                if (variant === 'konsisten') {
                    var konWalk = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    konWalk.fromTo('#pk-kon-leg-front', { rotation: -15, svgOrigin: '178 182' }, { rotation: 15, duration: 0.54, ease: 'sine.inOut', svgOrigin: '178 182' }, 0)
                           .fromTo('#pk-kon-leg-back', { rotation: 15, svgOrigin: '168 182' }, { rotation: -15, duration: 0.54, ease: 'sine.inOut', svgOrigin: '168 182' }, 0)
                           .fromTo('#pk-kon-arm-front', { rotation: 12, svgOrigin: '174 134' }, { rotation: -12, duration: 0.54, ease: 'sine.inOut', svgOrigin: '174 134' }, 0)
                           .fromTo('#pk-kon-arm-back', { rotation: -12, svgOrigin: '164 134' }, { rotation: 12, duration: 0.54, ease: 'sine.inOut', svgOrigin: '164 134' }, 0);
                    registerSceneAnim(key, konWalk);
                    registerSceneAnim(key, gsap.to('#pk-kon-torso, #pk-kon-head', { y: -3, duration: 0.27, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-kon-shadow', { scaleX: 0.9, duration: 0.27, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '176 256', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-kon-eye', '186 96', 3.2));
                    registerSceneAnim(key, gsap.fromTo('#pk-kon-cal-strip', { x: 0 }, { x: -308, duration: 6.2, repeat: -1, ease: 'none', paused: true }));
                } else if (variant === 'tepat_waktu') {
                    var twRun = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    twRun.fromTo('#pk-tw-leg-front', { rotation: -22, svgOrigin: '148 180' }, { rotation: 20, duration: 0.34, ease: 'sine.inOut', svgOrigin: '148 180' }, 0)
                         .fromTo('#pk-tw-leg-back', { rotation: 20, svgOrigin: '136 180' }, { rotation: -22, duration: 0.34, ease: 'sine.inOut', svgOrigin: '136 180' }, 0)
                         .fromTo('#pk-tw-arm-front', { rotation: 16, svgOrigin: '154 130' }, { rotation: -16, duration: 0.34, ease: 'sine.inOut', svgOrigin: '154 130' }, 0)
                         .fromTo('#pk-tw-arm-back', { rotation: -18, svgOrigin: '138 130' }, { rotation: 16, duration: 0.34, ease: 'sine.inOut', svgOrigin: '138 130' }, 0);
                    registerSceneAnim(key, twRun);
                    registerSceneAnim(key, gsap.fromTo('#pk-tw-runner', { x: -10, y: 0 }, { x: 16, y: -4, duration: 1.4, repeat: -1, yoyo: true, ease: 'power1.inOut', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-tw-min', { rotation: 360, duration: 5.5, repeat: -1, ease: 'none', svgOrigin: '262 84', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-tw-hour', { rotation: 360, duration: 28, repeat: -1, ease: 'none', svgOrigin: '262 84', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-tw-check-badge', { scale: 0.92 }, { scale: 1.12, duration: 0.72, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '298 48', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-tw-eye', '168 92', 2.8));
                    predScene.querySelectorAll('#pk-tw-lines line').forEach(function (line, i) {
                        registerSceneAnim(key, gsap.fromTo(line, { x: 16, opacity: 0 }, { x: -32, opacity: 0.72, duration: 0.65 + (i * 0.1), repeat: -1, delay: i * 0.18, ease: 'power1.inOut', paused: true }));
                    });
                } else if (variant === 'gercep_absen') {
                    var grcSeq = gsap.timeline({ repeat: -1, repeatDelay: 0.5, paused: true });
                    grcSeq.fromTo('#pk-grc-arm-phone', { rotation: 16, svgOrigin: '178 134' }, { rotation: -4, duration: 0.36, ease: 'back.out(1.6)', svgOrigin: '178 134' })
                          .to('#pk-grc-thumb', { x: 9, y: -4, duration: 0.15, ease: 'power2.in' })
                          .fromTo('#pk-grc-check-stroke', { strokeDashoffset: 100 }, { strokeDashoffset: 0, duration: 0.35, ease: 'power2.out' })
                          .fromTo('#pk-grc-ripple', { scale: 0.6, opacity: 0.9, svgOrigin: '243 112' }, { scale: 2.35, opacity: 0, duration: 0.55, ease: 'power2.out', svgOrigin: '243 112' }, '<')
                          .fromTo('#pk-grc-screen-ok', { scale: 0.85, svgOrigin: '243 112' }, { scale: 1.12, duration: 0.2, yoyo: true, repeat: 1, ease: 'sine.inOut', svgOrigin: '243 112' }, '<')
                          .to('#pk-grc-thumb', { x: 0, y: 0, duration: 0.22, ease: 'power1.out' }, '<')
                          .to('#pk-grc-arm-phone', { rotation: 9, duration: 0.55, ease: 'sine.inOut', svgOrigin: '178 134' }, '+=0.35');
                    registerSceneAnim(key, grcSeq);
                    registerSceneAnim(key, gsap.to('#pk-grc-torso', { scaleY: 1.022, y: -1.5, duration: 1.5, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '152 186', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-grc-eyes', '152.5 92', 2.9));
                    predScene.querySelectorAll('#pk-grc-signals line').forEach(function (line, i) {
                        registerSceneAnim(key, gsap.fromTo(line, { opacity: 0.14, x: i >= 2 ? 10 : -4 }, { opacity: 0.85, x: i >= 2 ? -12 : 4, duration: 0.65 + (i * 0.12), repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    });
                } else if (variant === 'produktif') {
                    var proType = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    proType.to('#pk-pro-arm-l', { y: -3.5, duration: 0.16, ease: 'sine.inOut' }, 0)
                           .to('#pk-pro-arm-r', { y: 2.5, duration: 0.16, ease: 'sine.inOut' }, 0)
                           .to('#pk-pro-arm-l', { y: 2, duration: 0.16, ease: 'sine.inOut' }, 0.16)
                           .to('#pk-pro-arm-r', { y: -3.5, duration: 0.16, ease: 'sine.inOut' }, 0.16);
                    registerSceneAnim(key, proType);
                    registerSceneAnim(key, gsap.to('#pk-pro-gear', { rotation: 360, duration: 7.5, repeat: -1, ease: 'none', svgOrigin: '68 84', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-pro-bar-1', { scaleX: 0.25 }, { scaleX: 1, duration: 1.6, repeat: -1, yoyo: true, ease: 'power1.inOut', svgOrigin: '204 179', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-pro-bar-2', { scaleX: 0.9 }, { scaleX: 0.38, duration: 1.9, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '204 190', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-pro-task-1', { y: 14, opacity: 0.35 }, { y: -16, opacity: 1, duration: 2.7, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-pro-task-2', { y: -6, opacity: 0.85 }, { y: 14, opacity: 0.35, duration: 3.1, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-pro-eyes', '148 101', 3.4));
                } else if (variant === 'rajin') {
                    var rajInk = gsap.timeline({ repeat: -1, repeatDelay: 0.35, paused: true });
                    rajInk.fromTo('#pk-raj-ink', { strokeDashoffset: 100 }, { strokeDashoffset: 0, duration: 0.95, ease: 'power1.inOut' }, 0)
                          .to('#pk-raj-arm', { rotation: -6, duration: 0.3, ease: 'sine.inOut', svgOrigin: '170 158' }, 0)
                          .to('#pk-raj-arm', { rotation: 2.5, duration: 0.3, ease: 'sine.inOut', svgOrigin: '170 158' }, 0.3)
                          .to('#pk-raj-arm', { rotation: -4, duration: 0.35, ease: 'sine.inOut', svgOrigin: '170 158' }, 0.6);
                    registerSceneAnim(key, rajInk);
                    var rajStack = gsap.timeline({ repeat: -1, repeatDelay: 0.4, paused: true });
                    rajStack.fromTo('#pk-raj-falling-sheet', { y: -16, rotation: -8, opacity: 0 }, { y: 26, rotation: 3, opacity: 1, duration: 0.65, ease: 'power1.out', svgOrigin: '260 115' })
                            .to('#pk-raj-falling-sheet', { y: 56, rotation: 0, opacity: 0.15, duration: 0.85, ease: 'power2.in', svgOrigin: '260 115' })
                            .fromTo('#pk-raj-sheet-top', { scaleY: 1, y: 0 }, { scaleY: 1.2, y: -2, duration: 0.2, ease: 'power1.out', svgOrigin: '262 188' }, '-=0.1')
                            .to('#pk-raj-sheet-top', { scaleY: 1, y: 0, duration: 0.28, ease: 'power1.out', svgOrigin: '262 188' });
                    registerSceneAnim(key, rajStack);
                    registerSceneAnim(key, gsap.to('#pk-raj-glow', { scale: 1.16, opacity: 0.72, duration: 2.6, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '84 78', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-raj-eyes', '156 101', 3.6));
                } else if (variant === 'pejuang') {
                    var pejClimb = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    pejClimb.fromTo('#pk-pej-leg-front', { rotation: -20, svgOrigin: '148 164' }, { rotation: 20, duration: 0.46, ease: 'sine.inOut', svgOrigin: '148 164' }, 0)
                            .fromTo('#pk-pej-leg-back', { rotation: 20, svgOrigin: '136 164' }, { rotation: -20, duration: 0.46, ease: 'sine.inOut', svgOrigin: '136 164' }, 0)
                            .fromTo('#pk-pej-arm-front', { rotation: 16, svgOrigin: '154 122' }, { rotation: -16, duration: 0.46, ease: 'sine.inOut', svgOrigin: '154 122' }, 0)
                            .fromTo('#pk-pej-arm-back', { rotation: -18, svgOrigin: '138 122' }, { rotation: 18, duration: 0.46, ease: 'sine.inOut', svgOrigin: '138 122' }, 0);
                    registerSceneAnim(key, pejClimb);
                    registerSceneAnim(key, gsap.fromTo('#pk-pej-hiker', { y: 0, x: 0 }, { y: -6, x: 10, duration: 0.92, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-pej-scarf', { skewY: 9, scaleX: 1.09, duration: 0.48, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '134 112', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-pej-flag', { skewY: -8, scaleX: 0.92, duration: 0.62, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '288 99', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-pej-beacon', { scale: 1.45, opacity: 0.45, duration: 1.35, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '286 80', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-pej-eye', '159 84', 3.0));
                    predScene.querySelectorAll('#pk-pej-wind line').forEach(function (line, i) {
                        registerSceneAnim(key, gsap.fromTo(line, { x: 24, opacity: 0 }, { x: -58, opacity: 0.72, duration: 0.9 + (i * 0.16), repeat: -1, delay: i * 0.28, ease: 'power1.inOut', paused: true }));
                    });
                } else {
                    registerSceneAnim(key, gsap.to('#pk-apr-character', { y: -7, duration: 0.7, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-apr-shadow', { scaleX: 0.84, duration: 0.7, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '180 256', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-apr-arm-left', { rotation: -6, svgOrigin: '156 132' }, { rotation: 8, duration: 0.7, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '156 132', paused: true }));
                    registerSceneAnim(key, gsap.fromTo('#pk-apr-arm-right', { rotation: 6, svgOrigin: '204 132' }, { rotation: -8, duration: 0.7, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '204 132', paused: true }));
                    registerSceneAnim(key, gsap.to('#pk-apr-star', { y: -8, rotation: 10, scale: 1.08, duration: 1.8, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '180 56', paused: true }));
                    registerSceneAnim(key, createBlinkTimeline(gsap, '#pk-apr-eyes', '180 94', 3.3));
                }
            }

            function initAutonomousSystem(gsap) {
                autoCtx = gsap.context(function () {
                    // Opening actor living loop
                    var opWalk = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    opWalk.fromTo('#op-leg-front', { rotation: -16, svgOrigin: '178 184' }, { rotation: 16, duration: 0.56, ease: 'sine.inOut', svgOrigin: '178 184' }, 0)
                          .fromTo('#op-shin-front', { rotation: 4, svgOrigin: '184 218' }, { rotation: 18, duration: 0.56, ease: 'sine.inOut', svgOrigin: '184 218' }, 0)
                          .fromTo('#op-leg-back', { rotation: 16, svgOrigin: '168 184' }, { rotation: -16, duration: 0.56, ease: 'sine.inOut', svgOrigin: '168 184' }, 0)
                          .fromTo('#op-shin-back', { rotation: 18, svgOrigin: '164 219' }, { rotation: 4, duration: 0.56, ease: 'sine.inOut', svgOrigin: '164 219' }, 0)
                          .fromTo('#op-arm-front', { rotation: 11, svgOrigin: '174 134' }, { rotation: -12, duration: 0.56, ease: 'sine.inOut', svgOrigin: '174 134' }, 0)
                          .fromTo('#op-arm-back', { rotation: -12, svgOrigin: '164 134' }, { rotation: 12, duration: 0.56, ease: 'sine.inOut', svgOrigin: '164 134' }, 0);
                    registerSceneAnim('opening', opWalk);
                    registerSceneAnim('opening', gsap.to('#op-torso, #op-head', { y: -3.5, duration: 0.28, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim('opening', gsap.to('#op-shadow', { scaleX: 0.9, duration: 0.28, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '176 258', paused: true }));
                    registerSceneAnim('opening', gsap.to('#op-tie', { rotation: 4, duration: 0.28, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '183 128', paused: true }));
                    registerSceneAnim('opening', createBlinkTimeline(gsap, '#op-eye-blink', '187 94', 3.4));
                    registerSceneAnim('opening', gsap.to('#op-road-marks', { x: -64, duration: 1.12, repeat: -1, ease: 'none', paused: true }));
                    registerSceneAnim('opening', gsap.fromTo('#op-skyline', { x: 0 }, { x: -48, duration: 9, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    if (document.getElementById('opCueLine')) {
                        registerSceneAnim('opening', gsap.fromTo('#opCueLine', { scaleX: 0.35 }, { scaleX: 1, duration: 1.4, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    }

                    // Photos photographer loop
                    if (hasPhotos) {
                        var camSeq = gsap.timeline({ repeat: -1, repeatDelay: 1.6, paused: true });
                        camSeq.to('#cam-arm-camera', { rotation: -5, duration: 0.45, ease: 'power2.out', svgOrigin: '168 120' })
                              .fromTo('#cam-shutter-ring', { scale: 0.85, opacity: 0.9, svgOrigin: '199 100' }, { scale: 2.1, opacity: 0, duration: 0.55, ease: 'power2.out', svgOrigin: '199 100' })
                              .fromTo('#cam-flash', { opacity: 0.4 }, { opacity: 1, duration: 0.1, yoyo: true, repeat: 1 }, '<')
                              .to('#cam-arm-camera', { rotation: 0, duration: 0.65, ease: 'sine.inOut', svgOrigin: '168 120' }, '+=0.35');
                        registerSceneAnim('photos', camSeq);
                        registerSceneAnim('photos', gsap.to('#cam-arm-photo', { rotation: 3.5, duration: 2.4, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '112 120', paused: true }));
                        registerSceneAnim('photos', createBlinkTimeline(gsap, '#cam-eyes', '140 78', 3.4));
                    }

                    // Attendance dynamic runner loop
                    var attRun = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    attRun.fromTo('#att-leg-front', { rotation: -22, svgOrigin: '156 184' }, { rotation: 20, duration: 0.36, ease: 'sine.inOut', svgOrigin: '156 184' }, 0)
                          .fromTo('#att-shin-front', { rotation: 16, svgOrigin: '182 214' }, { rotation: -4, duration: 0.36, ease: 'sine.inOut', svgOrigin: '182 214' }, 0)
                          .fromTo('#att-leg-back', { rotation: 20, svgOrigin: '144 184' }, { rotation: -22, duration: 0.36, ease: 'sine.inOut', svgOrigin: '144 184' }, 0)
                          .fromTo('#att-shin-back', { rotation: -4, svgOrigin: '126 218' }, { rotation: 18, duration: 0.36, ease: 'sine.inOut', svgOrigin: '126 218' }, 0)
                          .fromTo('#att-arm-front', { rotation: 18, svgOrigin: '160 132' }, { rotation: -16, duration: 0.36, ease: 'sine.inOut', svgOrigin: '160 132' }, 0)
                          .fromTo('#att-arm-back', { rotation: -18, svgOrigin: '146 132' }, { rotation: 18, duration: 0.36, ease: 'sine.inOut', svgOrigin: '146 132' }, 0);
                    registerSceneAnim('attendance', attRun);
                    registerSceneAnim('attendance', gsap.to('#att-runner', { y: -4.5, duration: 0.18, repeat: -1, yoyo: true, ease: 'sine.inOut', paused: true }));
                    registerSceneAnim('attendance', gsap.to('#att-shadow', { scaleX: 0.84, y: 4.5, duration: 0.18, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '152 262', paused: true }));
                    registerSceneAnim('attendance', gsap.to('#att-sec-hand', { rotation: 360, duration: 7.5, repeat: -1, ease: 'none', svgOrigin: '0 0', paused: true }));
                    registerSceneAnim('attendance', createBlinkTimeline(gsap, '#att-eye-blink', '176 92', 2.9));
                    document.querySelectorAll('#att-slipstream line').forEach(function (line, i) {
                        registerSceneAnim('attendance', gsap.fromTo(line, { x: 18, opacity: 0 }, { x: -34, opacity: i === 1 ? 0.72 : 0.45, duration: 0.72 + (i * 0.12), repeat: -1, delay: i * 0.22, ease: 'power1.inOut', paused: true }));
                    });

                    // Journal live ink writing loop
                    var jurInkTl = gsap.timeline({ repeat: -1, repeatDelay: 0.5, paused: true });
                    jurInkTl.fromTo('#jur-ink-1', { strokeDashoffset: 100 }, { strokeDashoffset: 0, duration: 0.85, ease: 'power1.inOut' })
                            .to('#jur-write-arm', { rotation: -7, duration: 0.4, ease: 'sine.inOut', svgOrigin: '138 156' }, 0)
                            .to('#jur-write-arm', { rotation: 2, duration: 0.4, ease: 'sine.inOut', svgOrigin: '138 156' }, 0.4)
                            .fromTo('#jur-ink-2', { strokeDashoffset: 100 }, { strokeDashoffset: 0, duration: 0.8, ease: 'power1.inOut' })
                            .to('#jur-write-arm', { rotation: -5, duration: 0.4, ease: 'sine.inOut', svgOrigin: '138 156' }, '<')
                            .fromTo('#jur-peel-sheet', { x: 0, y: 12, rotation: 0, opacity: 0 }, { x: -36, y: -22, rotation: -12, opacity: 1, duration: 0.65, ease: 'power2.out', svgOrigin: '134 153' })
                            .to('#jur-peel-sheet', { x: -72, y: 40, rotation: 0, opacity: 0.15, duration: 0.75, ease: 'power2.in', svgOrigin: '134 153' })
                            .fromTo('#jur-stack-top', { scaleY: 1, y: 0 }, { scaleY: 1.24, y: -2, duration: 0.2, ease: 'power1.out', svgOrigin: '58 200' }, '-=0.1')
                            .to('#jur-stack-top', { scaleY: 1, y: 0, duration: 0.26, ease: 'power1.out', svgOrigin: '58 200' });
                    registerSceneAnim('journal', jurInkTl);
                    registerSceneAnim('journal', gsap.to('#jur-body', { scaleY: 1.018, y: -1.5, duration: 2.2, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '159 218', paused: true }));
                    registerSceneAnim('journal', gsap.to('#jur-head', { rotation: 3.4, duration: 2.4, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '159 124', paused: true }));
                    registerSceneAnim('journal', createBlinkTimeline(gsap, '#jur-eyes-blink', '159 99', 3.6));
                    registerSceneAnim('journal', gsap.to('#jur-cursor', { opacity: 0.1, duration: 0.55, repeat: -1, yoyo: true, ease: 'steps(1)', paused: true }));
                    registerSceneAnim('journal', gsap.fromTo('#jur-code-1', { scaleX: 0.4 }, { scaleX: 1, duration: 1.8, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '218 180', paused: true }));

                    // Predicate bespoke loop
                    var predScene = document.getElementById('scene-predicate');
                    if (predScene) {
                        buildPredicateAutonomous(gsap, predScene, predScene.getAttribute('data-pred-variant') || 'apresiasi');
                    }

                    // Closing warm two-joint wave loop
                    var waveTl = gsap.timeline({ repeat: -1, yoyo: true, paused: true });
                    waveTl.fromTo('#close-arm-wave', { rotation: -4, svgOrigin: '196 132' }, { rotation: 4, duration: 0.96, ease: 'sine.inOut', svgOrigin: '196 132' }, 0)
                          .fromTo('#close-forearm-wave', { rotation: -16, svgOrigin: '226 112' }, { rotation: 24, duration: 0.48, repeat: 1, yoyo: true, ease: 'sine.inOut', svgOrigin: '226 112' }, 0);
                    registerSceneAnim('closing', waveTl);
                    registerSceneAnim('closing', gsap.to('#close-torso', { scaleY: 1.02, y: -1.5, duration: 2.1, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '170 186', paused: true }));
                    registerSceneAnim('closing', gsap.to('#close-tie', { rotation: 3.5, duration: 1.9, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '170 122', paused: true }));
                    registerSceneAnim('closing', gsap.to('#close-head', { rotation: -3.6, duration: 2.4, repeat: -1, yoyo: true, ease: 'sine.inOut', svgOrigin: '170 118', paused: true }));
                    registerSceneAnim('closing', createBlinkTimeline(gsap, '#close-eyes-blink', '170 94', 3.4));
                }, appEl);
            }

            // =========================================================================
            // SISTEM 2: SINGLE PINNED STAGE MASTER SCRUB TIMELINE
            // Every transition connects physically (clip-path curtains, morph bridge,
            // monumental 2026 zoom portal, photo deck->stack->gallery, calendar->dial)
            // =========================================================================
            function initScrollSystem(gsap, ScrollTrigger) {
                appEl.classList.add('is-pinned-mode');

                scrollCtx = gsap.context(function () {
                    var isMobile = window.innerWidth <= 767;
                    var scrollSpan = hasPhotos ? (isMobile ? '+=440%' : '+=500%') : (isMobile ? '+=360%' : '+=420%');

                    // Initial Curtain & Layer States (only Opening is visible at scrollY = 0)
                    if (hasPhotos) gsap.set('#curtainPhotos', { clipPath: 'circle(0% at 72% 46%)' });
                    gsap.set('#curtainAttendance', { clipPath: 'inset(100% 0% 0% 0%)' });
                    gsap.set('#curtainJournal', { clipPath: 'polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)' });
                    gsap.set('#curtainPredicate', { clipPath: 'inset(0% 50% 0% 50%)' });
                    gsap.set('#curtainClosing', { clipPath: 'circle(0% at 50% 100%)' });

                    gsap.set('#hero2026Portal', { scale: 1.55, yPercent: 2, opacity: 0.92 });
                    gsap.set('#op-2026-clip-rect', { attr: { width: 800 } });
                    gsap.set('.js-op-line', { yPercent: 105, opacity: 0.01 });
                    gsap.set('.js-op-meta', { y: 18, opacity: 0 });
                    gsap.set('#opScrollCue', { y: 0, opacity: 1 });
                    gsap.set('#opActorStage', { x: 0, opacity: 0.92 });
                    gsap.set(['#datumTop', '#datumBottom'], { scaleX: 0 });

                    // Hide subsequent acts initially
                    document.querySelectorAll('.stage-act:not([data-act="opening"])').forEach(function (el) {
                        gsap.set(el, { opacity: 0 });
                    });

                    // Counters driven directly by scrubbed master timeline proxies
                    var attTwEl = document.getElementById('attStatTw');
                    var attTlEl = document.getElementById('attStatTl');
                    var jurTotEl = document.getElementById('jurStatTotal');
                    var twTarget = attTwEl ? Number(attTwEl.getAttribute('data-target') || 0) : 0;
                    var tlTarget = attTlEl ? Number(attTlEl.getAttribute('data-target') || 0) : 0;
                    var jurTarget = jurTotEl ? Number(jurTotEl.getAttribute('data-target') || 0) : 0;
                    var onTimePct = Number((appEl && appEl.getAttribute('data-ontime-pct')) || 0);
                    var statProxy = { tw: 0, tl: 0, jur: 0 };

                    // Master timeline normalized on [0 .. T]
                    masterTl = gsap.timeline({ defaults: { ease: 'power2.inOut' } });

                    // ---- BEAT 01: OPENING (0 -> 16) ----
                    actAnchors.opening = 0;
                    masterTl
                        .to('#hero2026Portal', { scale: 0.92, yPercent: -10, opacity: 0.34, duration: 5.5, ease: 'power3.out' }, 0)
                        .to(['#datumTop', '#datumBottom'], { scaleX: 1, duration: 4, stagger: 0.5, ease: 'power2.out' }, 0.5)
                        .to('.js-op-line', { yPercent: 0, opacity: 1, duration: 3.6, stagger: 0.9, ease: 'power4.out' }, 1.2)
                        .to('.js-op-meta', { y: 0, opacity: 1, duration: 3.2, stagger: 0.65, ease: 'power3.out' }, 2.6)
                        .to('#opActorStage', { x: isMobile ? 0 : 10, opacity: 1, duration: 5.5, ease: 'power3.out' }, 0.4)
                        .to('#opScrollCue', { y: -10, opacity: 0, duration: 2.2, ease: 'power2.in' }, 8.5)
                        // Exit opening smoothly as camera pushes past 2026
                        .to('#opCopy', { y: -56, opacity: 0, duration: 3.2, ease: 'power2.in' }, 11.8)
                        .to('#opActorStage', { x: isMobile ? 72 : 180, opacity: 0, duration: 3.6, ease: 'power2.in' }, 11.8)
                        .to('#hero2026Portal', { scale: 2.8, opacity: 0, duration: 4, ease: 'power2.in' }, 11.8);

                    var cursor = 13.8;

                    // ---- BEAT 02: KENANGAN DALAM FOTO (optional, 13.8 -> 33.8) ----
                    if (hasPhotos) {
                        actAnchors.photos = cursor + 6.5;
                        var deckCards = Array.prototype.slice.call(document.querySelectorAll('.js-deck-card:not(.is-extra)'));
                        var rotFan = [-9, 7, -5, 4];

                        masterTl
                            .to('#curtainPhotos', { clipPath: 'circle(150% at 72% 46%)', duration: 4.8, ease: 'power3.inOut' }, cursor)
                            .set('#scene-photos', { opacity: 1 }, cursor + 1.2)
                            .fromTo('#photoCopy', { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 3.6, ease: 'power3.out' }, cursor + 1.8)
                            .fromTo('.js-ph-line', { yPercent: 105, opacity: 0.01 }, { yPercent: 0, opacity: 1, duration: 3.2, stagger: 0.7, ease: 'power4.out' }, cursor + 1.8);

                        // Stage 1: Photos fly in and STACK into a rotated polaroid cluster
                        deckCards.forEach(function (card, idx) {
                            var targetX = idx % 2 === 0 ? (isMobile ? 28 : 54) : (isMobile ? -28 : -54);
                            var targetY = idx < 2 ? (isMobile ? 34 : 52) : (isMobile ? -34 : -52);
                            masterTl.fromTo(card,
                                { y: 180 + (idx * 24), x: targetX, rotation: rotFan[idx % rotFan.length] * 1.8, scale: 0.78, opacity: 0 },
                                { y: targetY, x: targetX * 0.45, rotation: rotFan[idx % rotFan.length], scale: 0.94, opacity: 1, duration: 3.6, ease: 'power3.out' },
                                cursor + 2.2 + (idx * 0.55)
                            );
                        });

                        // Stage 2: Stack UNFOLDS cleanly into the curated gallery grid
                        masterTl.to(deckCards, {
                            x: 0,
                            y: 0,
                            rotation: 0,
                            scale: 1,
                            duration: 4.2,
                            stagger: 0.45,
                            ease: 'power3.inOut'
                        }, cursor + 8.0);

                        // Transition out: photos pull together + brass bridge frame morphs to circle
                        var pExit = cursor + 16.0;
                        masterTl
                            .to('#photoCopy', { y: -42, opacity: 0, duration: 3, ease: 'power2.in' }, pExit)
                            .to(deckCards, { y: -64, scale: 0.72, opacity: 0, duration: 3.2, stagger: 0.25, ease: 'power2.in' }, pExit)
                            .fromTo('#morphBridgeFrame',
                                { scale: 1.5, borderRadius: '8px', opacity: 0, rotation: -8 },
                                { scale: 0.92, borderRadius: '50%', opacity: 0.85, rotation: 0, duration: 3.6, ease: 'power2.inOut' },
                                pExit + 0.5
                            );

                        cursor += 19.5;
                    }

                    // ---- BEAT 03: KEHADIRAN (Calendar morph -> Chronograph Dial + Stats) ----
                    actAnchors.attendance = cursor + 6.5;
                    masterTl
                        .to('#curtainAttendance', { clipPath: 'inset(0% 0% 0% 0%)', duration: 4.6, ease: 'power3.inOut' }, cursor)
                        .to('#morphBridgeFrame', { scale: 0.4, opacity: 0, duration: 2.2, ease: 'power2.in' }, cursor + 1.8)
                        // Calendar ribbon glides across, then condenses/morphs into the radial dial!
                        .fromTo('#morphCalRibbon',
                            { y: -36, xPercent: 8, opacity: 0, scale: 0.96 },
                            { y: 0, xPercent: -4, opacity: 1, scale: 1, duration: 3.2, ease: 'power3.out' },
                            cursor + 1.2
                        )
                        .to('#morphCalRibbon',
                            { y: 40, xPercent: isMobile ? 0 : -18, scale: 0.4, opacity: 0, duration: 2.8, ease: 'power2.in' },
                            cursor + 4.8
                        )
                        .set('#scene-attendance', { opacity: 1 }, cursor + 2.0)
                        .fromTo('#attActorStage', { x: isMobile ? -50 : -120, scale: 0.92, opacity: 0 }, { x: 0, scale: 1, opacity: 1, duration: 4.2, ease: 'power3.out' }, cursor + 2.6)
                        .fromTo('#attCopy', { y: 44, opacity: 0 }, { y: 0, opacity: 1, duration: 3.6, ease: 'power3.out' }, cursor + 3.0)
                        .fromTo('.js-att-line', { yPercent: 105, opacity: 0.01 }, { yPercent: 0, opacity: 1, duration: 3, stagger: 0.65, ease: 'power4.out' }, cursor + 3.0)
                        .fromTo('.js-att-rule', { scaleX: 0 }, { scaleX: 1, duration: 2.8, stagger: 0.5, ease: 'power2.out' }, cursor + 3.8)
                        .fromTo('#att-dial-arc', { strokeDashoffset: 100 }, { strokeDashoffset: 100 - onTimePct, duration: 5.2, ease: 'power2.out' }, cursor + 4.4)
                        .to(statProxy, {
                            tw: twTarget,
                            tl: tlTarget,
                            duration: 5.5,
                            ease: 'power2.out',
                            onUpdate: function () {
                                var twEl = document.getElementById('attStatTw');
                                var tlEl = document.getElementById('attStatTl');
                                if (twEl) twEl.textContent = Math.round(statProxy.tw).toLocaleString('id-ID');
                                if (tlEl) tlEl.textContent = Math.round(statProxy.tl).toLocaleString('id-ID');
                            }
                        }, cursor + 4.0);

                    var aExit = cursor + 14.5;
                    // Stats transform smoothly upward into the next act!
                    masterTl
                        .to('#attStatTw', { scale: 0.55, y: -42, x: isMobile ? 0 : -12, duration: 3.2, ease: 'power2.in' }, aExit)
                        .to('#attCopy', { y: -48, opacity: 0, duration: 3.0, ease: 'power2.in' }, aExit + 0.3)
                        .to('#attActorStage', { x: isMobile ? 60 : 140, scale: 0.88, opacity: 0, duration: 3.2, ease: 'power2.in' }, aExit);

                    cursor += 17.5;

                    // ---- BEAT 04: PRODUKTIVITAS JURNAL ----
                    actAnchors.journal = cursor + 6.5;
                    masterTl
                        .to('#curtainJournal', { clipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)', duration: 4.8, ease: 'power3.inOut' }, cursor)
                        .set('#scene-journal', { opacity: 1 }, cursor + 1.4)
                        .fromTo('#jurCopy', { x: isMobile ? 0 : -44, y: isMobile ? 28 : 0, opacity: 0 }, { x: 0, y: 0, opacity: 1, duration: 3.8, ease: 'power3.out' }, cursor + 2.2)
                        .fromTo('#jurActorStage', { y: 84, scale: 0.9, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 4.2, ease: 'power3.out' }, cursor + 2.4)
                        .to(statProxy, {
                            jur: jurTarget,
                            duration: 5.5,
                            ease: 'power2.out',
                            onUpdate: function () {
                                var jEl = document.getElementById('jurStatTotal');
                                if (jEl) jEl.textContent = Math.round(statProxy.jur).toLocaleString('id-ID');
                            }
                        }, cursor + 3.2);

                    var jExit = cursor + 14.0;
                    masterTl
                        .to('#jurCopy', { y: -44, opacity: 0, duration: 3.0, ease: 'power2.in' }, jExit)
                        .to('#jurActorStage', { y: 66, scale: 0.86, opacity: 0, duration: 3.0, ease: 'power2.in' }, jExit);

                    cursor += 17.0;

                    // ---- BEAT 05: PREDIKAT "SI PALING" (Slit curtain wipe + typography morph) ----
                    actAnchors.predicate = cursor + 6.5;
                    masterTl
                        .to('#curtainPredicate', { clipPath: 'inset(0% 0% 0% 0%)', duration: 4.8, ease: 'power3.inOut' }, cursor)
                        .set('#scene-predicate', { opacity: 1 }, cursor + 1.4)
                        .fromTo('#predActorStage', { y: 54, scale: 0.88, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 4.2, ease: 'back.out(1.2)' }, cursor + 2.2)
                        .fromTo('#predicateTitle', { scale: 1.24, y: 28, opacity: 0 }, { scale: 1, y: 0, opacity: 1, duration: 3.8, ease: 'power4.out' }, cursor + 2.4)
                        .fromTo('#predRule', { scaleX: 0 }, { scaleX: 1, duration: 3.2, ease: 'power2.out' }, cursor + 3.4)
                        .fromTo('#predCopy', { y: 34, opacity: 0 }, { y: 0, opacity: 1, duration: 3.6, ease: 'power3.out' }, cursor + 2.2);

                    var prExit = cursor + 14.0;
                    masterTl
                        .to('#predCopy', { y: -52, opacity: 0, duration: 3.0, ease: 'power2.in' }, prExit)
                        .to('#predActorStage', { scale: 0.86, y: 40, opacity: 0, duration: 3.0, ease: 'power2.in' }, prExit);

                    cursor += 17.0;

                    // ---- BEAT 06: CLOSING (Curved sunrise wipe + horizon arc draw + farewell wave) ----
                    actAnchors.closing = cursor + 8.5;
                    masterTl
                        .to('#curtainClosing', { clipPath: 'circle(155% at 50% 100%)', duration: 5.0, ease: 'power3.inOut' }, cursor)
                        .set('#scene-closing', { opacity: 1 }, cursor + 1.4)
                        .fromTo('#close-horizon-arc', { strokeDashoffset: 100 }, { strokeDashoffset: 0, duration: 5.2, ease: 'power2.out' }, cursor + 1.4)
                        .fromTo('#close-horizon-inner', { strokeDashoffset: 100 }, { strokeDashoffset: 0, duration: 4.6, ease: 'power2.out' }, cursor + 2.2)
                        .fromTo('#closeCopy', { y: 32, opacity: 0 }, { y: 0, opacity: 1, duration: 3.6, ease: 'power3.out' }, cursor + 2.0)
                        .fromTo('.js-cl-line', { yPercent: 105, opacity: 0.01 }, { yPercent: 0, opacity: 1, duration: 3.2, stagger: 0.7, ease: 'power4.out' }, cursor + 2.2)
                        .fromTo('#closeActorStage', { x: isMobile ? 0 : 48, y: 42, scale: 0.92, opacity: 0 }, { x: 0, y: 0, scale: 1, opacity: 1, duration: 4.2, ease: 'power3.out' }, cursor + 2.6)
                        .fromTo('#closeActions', { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 2.8, ease: 'power2.out' }, cursor + 5.2)
                        .to({}, { duration: 3.5 }); // gentle resting hold at finale

                    // Compute normalized act progress anchors for rail clicks & autonomous switching
                    var totalDur = masterTl.duration();
                    var thresholds = actKeys.map(function (k) { return (actAnchors[k] || 0) / totalDur; });

                    masterST = ScrollTrigger.create({
                        trigger: stageEl,
                        start: 'top top',
                        end: scrollSpan,
                        pin: true,
                        scrub: 0.7,
                        anticipatePin: 1,
                        animation: masterTl,
                        onEnterBack: function () { syncAutonomousPlayback(); },
                        onLeaveBack: function () { setCurrentActUI('opening'); },
                        onUpdate: function (self) {
                            var p = self.progress;
                            if (railFill) railFill.style.transform = 'scaleY(' + p.toFixed(4) + ')';

                            // Determine active act cleanly by progress midpoint
                            var activeIdx = 0;
                            for (var i = thresholds.length - 1; i >= 0; i--) {
                                var triggerAt = i === 0 ? 0 : Math.max(0, thresholds[i] - 0.08);
                                if (p >= triggerAt) {
                                    activeIdx = i;
                                    break;
                                }
                            }
                            setCurrentActUI(actKeys[activeIdx]);
                        }
                    });
                }, appEl);
            }

            function initStorytelling() {
                if (reducedMotion || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
                    return;
                }
                var gsap = window.gsap;
                var ScrollTrigger = window.ScrollTrigger;
                gsap.registerPlugin(ScrollTrigger);

                initAutonomousSystem(gsap);
                initScrollSystem(gsap, ScrollTrigger);
                activeActKey = '';
                setCurrentActUI('opening');
                ScrollTrigger.refresh();
                playSceneEntrance();
            }

            // Clicking rail dot scrolls natively to that exact act inside the master timeline
            railDots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    var key = dot.getAttribute('data-act-key') || 'opening';
                    if (masterST && masterTl) {
                        var totalDur = Math.max(0.01, masterTl.duration());
                        var ratio = Math.max(0, Math.min(1, (actAnchors[key] || 0) / totalDur));
                        var y = masterST.start + ratio * (masterST.end - masterST.start);
                        window.scrollTo({ top: y, behavior: reducedMotion ? 'auto' : 'smooth' });
                    } else {
                        var el = document.querySelector('[data-act="' + key + '"]');
                        if (el) el.scrollIntoView({ behavior: 'auto', block: 'start' });
                    }
                });
            });

            if (btnReplay) {
                btnReplay.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
                });
            }

            document.addEventListener('visibilitychange', syncAutonomousPlayback);

            // Read-only AI status polling (hot-swaps predicate SVG + living animation)
            function pollAiStatusIfNeeded() {
                if (!appEl) return;
                var status = appEl.getAttribute('data-ai-status') || 'completed';
                var statusUrl = appEl.getAttribute('data-status-url') || '';
                if (!statusUrl || (status !== 'pending' && status !== 'processing')) return;

                var polls = 0;
                function tick() {
                    if (polls >= 6) return;
                    polls++;
                    fetch(statusUrl, {
                        method: 'GET',
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin',
                        cache: 'no-store'
                    }).then(function (r) { return r.ok ? r.json() : null; }).then(function (json) {
                        if (!json || !json.predicate) return;
                        var p = json.predicate;
                        if (json.status === 'completed' || json.status === 'failed') {
                            var eyebrowSpan = document.querySelector('#predicateEyebrow span:last-child');
                            var titleEl = document.getElementById('predicateTitle');
                            var reasonEl = document.getElementById('predicateReason');
                            var appTextEl = document.getElementById('predicateAppreciation');
                            var sourceEl = document.getElementById('predicateSource');
                            if (eyebrowSpan) eyebrowSpan.textContent = p.has_specific_predicate ? 'Predikat Unik 2026' : 'Apresiasi 2026';
                            if (titleEl) titleEl.textContent = p.predikat || '';
                            if (reasonEl) reasonEl.textContent = p.alasan || '';
                            if (appTextEl) appTextEl.textContent = p.apresiasi || '';
                            if (sourceEl) {
                                sourceEl.textContent = p.source === 'ai'
                                    ? 'Disusun oleh AI dari ringkasan data aktual (tanpa data sensitif)'
                                    : 'Ringkasan otomatis berdasarkan data aktual tahun 2026';
                            }

                            var predScene = document.getElementById('scene-predicate');
                            if (predScene) {
                                var nextVariant = resolvePredicateVariant(p.predikat || '', readStudentStats());
                                var prevVariant = predScene.getAttribute('data-pred-variant') || '';
                                if (nextVariant !== prevVariant) {
                                    predScene.setAttribute('data-pred-variant', nextVariant);
                                    predScene.querySelectorAll('.pred-art').forEach(function (svg) {
                                        svg.classList.toggle('is-active', svg.getAttribute('data-pred-variant') === nextVariant);
                                    });
                                    if (!reducedMotion && typeof window.gsap !== 'undefined' && autoCtx) {
                                        autoCtx.add(function () {
                                            buildPredicateAutonomous(window.gsap, predScene, nextVariant);
                                        });
                                        syncAutonomousPlayback();
                                    }
                                }
                            }

                            appEl.setAttribute('data-ai-status', json.status);
                            return;
                        }
                        window.setTimeout(tick, 2000);
                    }).catch(function () {});
                }
                window.setTimeout(tick, 1500);
            }

            window.addEventListener('resize', function () {
                if (masterST) masterST.refresh();
            });

            pollAiStatusIfNeeded();

            var attempts = 0;
            function boot() {
                if ((typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') || reducedMotion || attempts >= 16) {
                    initStorytelling();
                    return;
                }
                attempts++;
                window.setTimeout(boot, 80);
            }
            boot();
        });
    </script>
@endif
</body>
</html>
