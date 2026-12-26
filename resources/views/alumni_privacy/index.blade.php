@extends('layout.main')

@section('content')
@php
    $startBulkUrl = route($routePrefix.'start-bulk', [], false);
    $startSingleUrlTemplate = route($routePrefix.'start-single', ['userId' => '__USER_ID__'], false);
    $batchStatusUrlTemplate = route($routePrefix.'batch-status', ['batchId' => '__BATCH_ID__'], false);
    $processChunkUrlTemplate = route($routePrefix.'process-chunk', ['batchId' => '__BATCH_ID__'], false);
    $retryFailedUrlTemplate = route($routePrefix.'retry-failed', ['batchId' => '__BATCH_ID__'], false);
    $totalCount = (int) ($stats['total'] ?? 0);
    $availableCount = (int) ($stats['available'] ?? 0);
    $cleanedCount = (int) ($stats['cleaned'] ?? 0);
    $cleanedRatio = $totalCount > 0 ? (int) round(($cleanedCount / $totalCount) * 100) : 0;
@endphp

<div id="ap-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #ap-page {
            --ap-bg: #ffffff;
            --ap-surface: #f8fafc;
            --ap-surface-muted: #f4f4f5;
            --ap-border: #e4e4e7;
            --ap-border-strong: #d4d4d8;
            --ap-text: #09090b;
            --ap-text-secondary: #3f3f46;
            --ap-muted: #71717a;
            --ap-accent: #2563eb;
            --ap-accent-bg: #eff6ff;
            --ap-accent-border: #bfdbfe;
            --ap-accent-hover: #1d4ed8;
            --ap-success-bg: #f0fdf4;
            --ap-success-border: #bbf7d0;
            --ap-success-text: #166534;
            --ap-success-solid: #16a34a;
            --ap-warn-bg: #fffbeb;
            --ap-warn-border: #fde68a;
            --ap-warn-text: #92400e;
            --ap-warn-solid: #d97706;
            --ap-danger-bg: #fef2f2;
            --ap-danger-border: #fecaca;
            --ap-danger-text: #b91c1c;
            --ap-danger-solid: #dc2626;
            --ap-danger-hover: #b91c1c;
            --ap-ring: rgba(37, 99, 235, 0.16);
            --ap-ring-danger: rgba(220, 38, 38, 0.16);
            --ap-shadow: 0 1px 2px rgba(9, 9, 11, 0.04);
            --ap-shadow-lg: 0 20px 30px -10px rgba(9, 9, 11, 0.22);
            --ap-radius: 12px;
            --ap-radius-sm: 8px;
        }

        html.dark-style #ap-page,
        [data-bs-theme="dark"] #ap-page {
            --ap-bg: #1e293b;
            --ap-surface: #0f172a;
            --ap-surface-muted: #273449;
            --ap-border: #334155;
            --ap-border-strong: #475569;
            --ap-text: #f8fafc;
            --ap-text-secondary: #cbd5e1;
            --ap-muted: #94a3b8;
            --ap-accent: #3b82f6;
            --ap-accent-bg: rgba(59, 130, 246, 0.14);
            --ap-accent-border: rgba(96, 165, 250, 0.34);
            --ap-accent-hover: #2563eb;
            --ap-success-bg: rgba(22, 163, 74, 0.14);
            --ap-success-border: rgba(74, 222, 128, 0.32);
            --ap-success-text: #86efac;
            --ap-success-solid: #22c55e;
            --ap-warn-bg: rgba(217, 119, 6, 0.14);
            --ap-warn-border: rgba(251, 191, 36, 0.32);
            --ap-warn-text: #fde68a;
            --ap-warn-solid: #f59e0b;
            --ap-danger-bg: rgba(220, 38, 38, 0.15);
            --ap-danger-border: rgba(248, 113, 113, 0.34);
            --ap-danger-text: #fca5a5;
            --ap-danger-solid: #dc2626;
            --ap-danger-hover: #ef4444;
            --ap-ring: rgba(59, 130, 246, 0.28);
            --ap-ring-danger: rgba(239, 68, 68, 0.28);
            --ap-shadow: 0 1px 2px rgba(2, 6, 23, 0.32);
            --ap-shadow-lg: 0 20px 30px -10px rgba(2, 6, 23, 0.6);
        }

        #ap-page *,
        #ap-page *::before,
        #ap-page *::after {
            box-sizing: border-box;
        }

        #ap-page .ap-shell {
            max-width: 1200px;
            margin: 0 auto;
        }

        #ap-page .ap-card {
            background-color: var(--ap-bg);
            border: 1px solid var(--ap-border);
            border-radius: var(--ap-radius);
            box-shadow: var(--ap-shadow);
            margin-bottom: 1rem;
            overflow: hidden;
        }

        /* Header / Command Bar */
        #ap-page .ap-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            padding: 1.35rem 1.5rem;
        }

        #ap-page .ap-header-copy {
            min-width: 0;
            flex: 1 1 420px;
        }

        #ap-page .ap-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.45rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ap-danger-text);
        }

        #ap-page .ap-title {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ap-text);
            line-height: 1.25;
        }

        #ap-page .ap-subtitle {
            margin: 0.4rem 0 0;
            font-size: 0.855rem;
            line-height: 1.55;
            color: var(--ap-text-secondary);
            max-width: 66ch;
        }

        #ap-page .ap-danger-zone {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0.4rem;
            padding: 0.85rem 1rem;
            border: 1px solid var(--ap-danger-border);
            background-color: var(--ap-danger-bg);
            border-radius: 10px;
            flex: 0 0 auto;
            min-width: 245px;
        }

        #ap-page .ap-danger-zone-note {
            font-size: 0.715rem;
            line-height: 1.35;
            color: var(--ap-danger-text);
            text-align: center;
            font-weight: 500;
        }

        /* Scope & Impact Disclosure Grid */
        #ap-page .ap-scope-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border-top: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
        }

        #ap-page .ap-scope-col {
            padding: 1rem 1.35rem;
        }

        #ap-page .ap-scope-col + .ap-scope-col {
            border-left: 1px solid var(--ap-border);
        }

        #ap-page .ap-scope-head {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin: 0 0 0.65rem;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ap-text);
        }

        #ap-page .ap-scope-head.is-danger { color: var(--ap-danger-text); }
        #ap-page .ap-scope-head.is-success { color: var(--ap-success-text); }

        #ap-page .ap-scope-list {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.42rem;
        }

        #ap-page .ap-scope-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-size: 0.8rem;
            line-height: 1.45;
            color: var(--ap-text-secondary);
        }

        #ap-page .ap-scope-dot {
            width: 6px;
            height: 6px;
            margin-top: 0.46rem;
            border-radius: 9999px;
            flex-shrink: 0;
            background-color: var(--ap-muted);
        }

        #ap-page .ap-scope-dot.is-danger { background-color: var(--ap-danger-solid); }
        #ap-page .ap-scope-dot.is-success { background-color: var(--ap-success-solid); }

        #ap-page .ap-policy-strip {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.85rem 1.35rem;
            border-top: 1px solid var(--ap-warn-border);
            background-color: var(--ap-warn-bg);
            color: var(--ap-warn-text);
            font-size: 0.8rem;
            line-height: 1.5;
        }

        #ap-page .ap-policy-strip svg {
            flex-shrink: 0;
            margin-top: 0.14rem;
        }

        #ap-page .ap-policy-strip code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.76rem;
            padding: 0.08rem 0.32rem;
            border-radius: 4px;
            background-color: rgba(146, 64, 14, 0.1);
            color: inherit;
        }

        /* KPI Summary */
        #ap-page .ap-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 1rem;
        }

        #ap-page .ap-stat-card {
            position: relative;
            background-color: var(--ap-bg);
            border: 1px solid var(--ap-border);
            border-radius: var(--ap-radius);
            box-shadow: var(--ap-shadow);
            padding: 1.1rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        #ap-page .ap-stat-card.is-warn { border-top: 2px solid var(--ap-warn-solid); }
        #ap-page .ap-stat-card.is-success { border-top: 2px solid var(--ap-success-solid); }
        #ap-page .ap-stat-card.is-neutral { border-top: 2px solid var(--ap-border-strong); }

        #ap-page .ap-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        #ap-page .ap-stat-label {
            font-size: 0.79rem;
            font-weight: 600;
            color: var(--ap-text-secondary);
        }

        #ap-page .ap-stat-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
            color: var(--ap-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #ap-page .ap-stat-icon.is-warn {
            background-color: var(--ap-warn-bg);
            border-color: var(--ap-warn-border);
            color: var(--ap-warn-text);
        }

        #ap-page .ap-stat-icon.is-success {
            background-color: var(--ap-success-bg);
            border-color: var(--ap-success-border);
            color: var(--ap-success-text);
        }

        #ap-page .ap-stat-value {
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--ap-text);
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        #ap-page .ap-stat-value.is-warn { color: var(--ap-warn-text); }
        #ap-page .ap-stat-value.is-success { color: var(--ap-success-text); }

        #ap-page .ap-stat-note {
            font-size: 0.76rem;
            color: var(--ap-muted);
            line-height: 1.4;
        }

        #ap-page .ap-stat-mini-bar {
            width: 100%;
            height: 4px;
            border-radius: 9999px;
            background-color: var(--ap-surface-muted);
            overflow: hidden;
            margin-top: 0.1rem;
        }

        #ap-page .ap-stat-mini-fill {
            height: 100%;
            background-color: var(--ap-success-solid);
            transition: width 0.3s ease;
        }

        /* Inline Alert */
        #ap-page .ap-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.85rem 1.05rem;
            border-radius: var(--ap-radius-sm);
            border: 1px solid var(--ap-border);
            font-size: 0.835rem;
            line-height: 1.45;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        #ap-page .ap-alert-danger { background-color: var(--ap-danger-bg); border-color: var(--ap-danger-border); color: var(--ap-danger-text); }
        #ap-page .ap-alert-success { background-color: var(--ap-success-bg); border-color: var(--ap-success-border); color: var(--ap-success-text); }

        /* Real-time Progress Console */
        #ap-page .ap-progress-card {
            border-left: 3px solid var(--ap-accent);
        }
        #ap-page .ap-progress-card.is-completed { border-left-color: var(--ap-success-solid); }
        #ap-page .ap-progress-card.is-warning { border-left-color: var(--ap-warn-solid); }
        #ap-page .ap-progress-card.is-failed { border-left-color: var(--ap-danger-solid); }

        #ap-page .ap-progress-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 1rem 1.4rem;
            border-bottom: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
        }

        #ap-page .ap-progress-title {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 600;
            color: var(--ap-text);
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        #ap-page .ap-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid var(--ap-border-strong);
            border-top-color: var(--ap-accent);
            border-radius: 9999px;
            animation: ap-spin 0.75s linear infinite;
            flex-shrink: 0;
        }

        @keyframes ap-spin {
            to { transform: rotate(360deg); }
        }

        #ap-page .ap-progress-percent {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--ap-text);
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        #ap-page .ap-progress-body {
            padding: 1.2rem 1.4rem;
        }

        /* Friendly sequential installer stage (non-terminal) */
        #ap-page .ap-stage {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            margin-bottom: 1rem;
            padding: 1rem 1.15rem;
            border: 1px solid var(--ap-border);
            border-radius: 10px;
            background-color: var(--ap-surface);
        }

        #ap-page .ap-stage-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--ap-accent-border);
            background-color: var(--ap-accent-bg);
            color: var(--ap-accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        #ap-page .ap-progress-card.is-completed .ap-stage-icon {
            border-color: var(--ap-success-border);
            background-color: var(--ap-success-bg);
            color: var(--ap-success-text);
        }

        #ap-page .ap-progress-card.is-warning .ap-stage-icon {
            border-color: var(--ap-warn-border);
            background-color: var(--ap-warn-bg);
            color: var(--ap-warn-text);
        }

        #ap-page .ap-progress-card.is-failed .ap-stage-icon {
            border-color: var(--ap-danger-border);
            background-color: var(--ap-danger-bg);
            color: var(--ap-danger-text);
        }

        #ap-page .ap-stage-content {
            min-width: 0;
            flex: 1 1 auto;
        }

        #ap-page .ap-stage-title {
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: var(--ap-muted);
            line-height: 1.35;
        }

        #ap-page .ap-stage-name {
            margin-top: 0.2rem;
            font-size: 1.06rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--ap-text);
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        #ap-page .ap-stage-status-wrap {
            margin-top: 0.35rem;
            min-height: 1.35rem;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        #ap-page .ap-stage-status {
            display: inline-block;
            font-size: 0.84rem;
            font-weight: 500;
            color: var(--ap-text-secondary);
            line-height: 1.35;
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.14s ease, transform 0.14s ease;
        }

        #ap-page .ap-stage-status.is-leaving {
            opacity: 0;
            transform: translateY(-5px);
        }

        #ap-page .ap-stage-status.is-entering {
            opacity: 0;
            transform: translateY(5px);
        }

        #ap-page .ap-stage-status.is-ok {
            color: var(--ap-success-text);
            font-weight: 600;
        }

        #ap-page .ap-stage-status.is-failed {
            color: var(--ap-danger-text);
            font-weight: 600;
        }

        #ap-page .ap-stage-status.is-skip {
            color: var(--ap-muted);
        }

        #ap-page .ap-bar-track {
            width: 100%;
            height: 10px;
            border-radius: 9999px;
            background-color: var(--ap-surface-muted);
            border: 1px solid var(--ap-border);
            overflow: hidden;
        }

        #ap-page .ap-bar-fill {
            height: 100%;
            width: 0%;
            background-color: var(--ap-accent);
            transition: width 0.25s ease;
        }
        #ap-page .ap-bar-fill.is-completed { background-color: var(--ap-success-solid); }
        #ap-page .ap-bar-fill.is-warning { background-color: var(--ap-warn-solid); }
        #ap-page .ap-bar-fill.is-failed { background-color: var(--ap-danger-solid); }

        #ap-page .ap-progress-meta {
            margin-top: 0.9rem;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            border: 1px solid var(--ap-border);
            border-radius: var(--ap-radius-sm);
            overflow: hidden;
            background-color: var(--ap-bg);
        }

        #ap-page .ap-meta-chip {
            padding: 0.7rem 0.9rem;
        }

        #ap-page .ap-meta-chip + .ap-meta-chip {
            border-left: 1px solid var(--ap-border);
        }

        #ap-page .ap-meta-label {
            font-size: 0.72rem;
            color: var(--ap-muted);
            font-weight: 500;
        }

        #ap-page .ap-meta-num {
            margin-top: 0.18rem;
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--ap-text);
            font-variant-numeric: tabular-nums;
        }

        #ap-page .ap-progress-footer {
            margin-top: 0.75rem;
            font-size: 0.78rem;
            color: var(--ap-muted);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        #ap-page .ap-failed-box {
            margin-top: 1rem;
            border: 1px solid var(--ap-danger-border);
            background-color: var(--ap-danger-bg);
            border-radius: var(--ap-radius-sm);
            padding: 0.95rem 1.05rem;
        }

        #ap-page .ap-failed-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            margin-bottom: 0.7rem;
        }

        #ap-page .ap-failed-title {
            margin: 0;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--ap-danger-text);
        }

        #ap-page .ap-failed-list {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            max-height: 220px;
            overflow-y: auto;
        }

        #ap-page .ap-failed-item {
            background-color: var(--ap-bg);
            border: 1px solid var(--ap-danger-border);
            border-radius: 6px;
            padding: 0.55rem 0.8rem;
            font-size: 0.79rem;
            color: var(--ap-text);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 0.35rem 0.75rem;
        }

        /* Buttons */
        #ap-page .ap-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 38px;
            padding: 0 0.95rem;
            border-radius: var(--ap-radius-sm);
            font-size: 0.83rem;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid var(--ap-border-strong);
            background-color: var(--ap-bg);
            color: var(--ap-text);
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, opacity 0.15s ease;
        }
        #ap-page .ap-btn:hover:not(:disabled) { background-color: var(--ap-surface); color: var(--ap-text); }
        #ap-page .ap-btn:focus-visible { outline: none; box-shadow: 0 0 0 3px var(--ap-ring); }
        #ap-page .ap-btn:disabled { opacity: 0.52; cursor: not-allowed; }
        #ap-page .ap-btn-sm { min-height: 32px; padding: 0 0.72rem; font-size: 0.78rem; }
        #ap-page .ap-btn-primary {
            border-color: var(--ap-accent);
            background-color: var(--ap-accent);
            color: #ffffff;
        }
        #ap-page .ap-btn-primary:hover:not(:disabled) { background-color: var(--ap-accent-hover); border-color: var(--ap-accent-hover); color: #ffffff; }
        #ap-page .ap-btn-danger {
            border-color: var(--ap-danger-solid);
            background-color: var(--ap-danger-solid);
            color: #ffffff;
        }
        #ap-page .ap-btn-danger:hover:not(:disabled) { background-color: var(--ap-danger-hover); border-color: var(--ap-danger-hover); color: #ffffff; }
        #ap-page .ap-btn-danger:focus-visible { box-shadow: 0 0 0 3px var(--ap-ring-danger); }
        #ap-page .ap-btn-danger-outline {
            border-color: var(--ap-danger-border);
            background-color: var(--ap-bg);
            color: var(--ap-danger-text);
        }
        #ap-page .ap-btn-danger-outline:hover:not(:disabled) { background-color: var(--ap-danger-bg); border-color: var(--ap-danger-solid); color: var(--ap-danger-text); }

        /* Section headers & filter bar */
        #ap-page .ap-section-head {
            padding: 1rem 1.4rem;
            border-bottom: 1px solid var(--ap-border);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        #ap-page .ap-section-title {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 600;
            color: var(--ap-text);
        }
        #ap-page .ap-section-sub {
            font-size: 0.77rem;
            color: var(--ap-muted);
        }

        #ap-page .ap-count-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.73rem;
            font-weight: 600;
            border: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
            color: var(--ap-text-secondary);
            font-variant-numeric: tabular-nums;
        }

        #ap-page .ap-toolbar {
            padding: 0.9rem 1.4rem;
            border-bottom: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.65rem;
        }

        #ap-page .ap-search-wrap {
            position: relative;
            flex: 1 1 240px;
            max-width: 360px;
            min-width: 210px;
        }

        #ap-page .ap-search-icon {
            position: absolute;
            left: 0.72rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ap-muted);
            pointer-events: none;
        }

        #ap-page .ap-input,
        #ap-page .ap-select {
            height: 38px;
            padding: 0 0.75rem;
            border-radius: var(--ap-radius-sm);
            border: 1px solid var(--ap-border-strong);
            background-color: var(--ap-bg);
            color: var(--ap-text);
            font-size: 0.83rem;
        }
        #ap-page .ap-search-wrap .ap-input {
            width: 100%;
            padding-left: 2.2rem;
        }
        #ap-page .ap-select { min-width: 195px; }
        #ap-page .ap-input:focus,
        #ap-page .ap-select:focus {
            outline: none;
            border-color: var(--ap-accent);
            box-shadow: 0 0 0 3px var(--ap-ring);
        }

        /* Tables */
        #ap-page .ap-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        #ap-page .ap-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.835rem;
        }
        #ap-page .ap-table th {
            text-align: left;
            padding: 0.72rem 1.15rem;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--ap-muted);
            background-color: var(--ap-surface);
            border-bottom: 1px solid var(--ap-border);
            white-space: nowrap;
        }
        #ap-page .ap-table td {
            padding: 0.86rem 1.15rem;
            border-bottom: 1px solid var(--ap-border);
            color: var(--ap-text);
            vertical-align: middle;
        }
        #ap-page .ap-table tbody tr {
            transition: background-color 0.12s ease;
        }
        #ap-page .ap-table tbody tr:hover {
            background-color: var(--ap-surface);
        }
        #ap-page .ap-table tbody tr:last-child td { border-bottom: none; }

        #ap-page .ap-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.825rem;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        #ap-page .ap-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.24rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.735rem;
            font-weight: 600;
            border: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
            color: var(--ap-muted);
            white-space: nowrap;
        }
        #ap-page .ap-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background-color: currentColor;
            flex-shrink: 0;
        }
        #ap-page .ap-badge-cleaned {
            background-color: var(--ap-success-bg);
            border-color: var(--ap-success-border);
            color: var(--ap-success-text);
        }
        #ap-page .ap-badge-available {
            background-color: var(--ap-warn-bg);
            border-color: var(--ap-warn-border);
            color: var(--ap-warn-text);
        }
        #ap-page .ap-badge-danger {
            background-color: var(--ap-danger-bg);
            border-color: var(--ap-danger-border);
            color: var(--ap-danger-text);
        }

        #ap-page .ap-scope-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.16rem 0.5rem;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            border: 1px solid var(--ap-border);
            background-color: var(--ap-surface-muted);
            color: var(--ap-text-secondary);
        }

        #ap-page .ap-pagination {
            padding: 0.9rem 1.4rem;
            border-top: 1px solid var(--ap-border);
            background-color: var(--ap-bg);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        #ap-page .ap-empty {
            padding: 2.5rem 1.25rem;
            text-align: center;
            color: var(--ap-muted);
            font-size: 0.85rem;
        }

        /* High-trust confirmation modal */
        #ap-page .ap-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1095;
            background-color: rgba(9, 9, 11, 0.58);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        #ap-page .ap-modal-backdrop.d-none { display: none; }
        #ap-page .ap-modal {
            width: 100%;
            max-width: 660px;
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            background-color: var(--ap-bg);
            border: 1px solid var(--ap-border);
            border-radius: 14px;
            box-shadow: var(--ap-shadow-lg);
        }
        #ap-page .ap-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem 1.35rem 1rem;
            border-bottom: 1px solid var(--ap-border);
        }
        #ap-page .ap-modal-head-left {
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
        }
        #ap-page .ap-modal-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--ap-danger-border);
            background-color: var(--ap-danger-bg);
            color: var(--ap-danger-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        #ap-page .ap-modal-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ap-text);
            line-height: 1.3;
        }
        #ap-page .ap-modal-desc {
            margin: 0.25rem 0 0;
            font-size: 0.83rem;
            line-height: 1.5;
            color: var(--ap-text-secondary);
        }
        #ap-page .ap-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--ap-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }
        #ap-page .ap-modal-close:hover {
            background-color: var(--ap-surface-muted);
            color: var(--ap-text);
        }
        #ap-page .ap-modal-body {
            padding: 1.15rem 1.35rem;
        }
        #ap-page .ap-modal-compare {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
        }
        #ap-page .ap-modal-box {
            padding: 0.9rem 1rem;
            border-radius: var(--ap-radius-sm);
            border: 1px solid var(--ap-success-border);
            background-color: var(--ap-success-bg);
        }
        #ap-page .ap-modal-box.is-danger {
            border-color: var(--ap-danger-border);
            background-color: var(--ap-danger-bg);
        }
        #ap-page .ap-modal-box-title {
            margin: 0 0 0.5rem;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--ap-success-text);
        }
        #ap-page .ap-modal-box.is-danger .ap-modal-box-title { color: var(--ap-danger-text); }
        #ap-page .ap-modal-list {
            margin: 0;
            padding-left: 1.1rem;
            font-size: 0.79rem;
            line-height: 1.5;
            color: var(--ap-text-secondary);
        }
        #ap-page .ap-modal-list li + li { margin-top: 0.3rem; }
        #ap-page .ap-modal-seq-note {
            margin-top: 0.9rem;
            padding: 0.65rem 0.85rem;
            border-radius: var(--ap-radius-sm);
            border: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
            font-size: 0.785rem;
            color: var(--ap-text-secondary);
            line-height: 1.45;
        }
        #ap-page .ap-confirm-check {
            margin-top: 0.95rem;
            padding: 0.8rem 0.95rem;
            border-radius: var(--ap-radius-sm);
            border: 1px solid var(--ap-border-strong);
            background-color: var(--ap-bg);
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            font-size: 0.82rem;
            line-height: 1.48;
            color: var(--ap-text);
            cursor: pointer;
        }
        #ap-page .ap-confirm-check:has(input:checked) {
            border-color: var(--ap-danger-solid);
            background-color: var(--ap-danger-bg);
        }
        #ap-page .ap-confirm-check input {
            margin-top: 3px;
            width: 16px;
            height: 16px;
            accent-color: var(--ap-danger-solid);
            flex-shrink: 0;
        }
        #ap-page .ap-modal-actions {
            padding: 0.95rem 1.35rem 1.2rem;
            border-top: 1px solid var(--ap-border);
            background-color: var(--ap-surface);
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 0.6rem;
        }

        /* Responsive Mobile Refinements */
        @media (max-width: 991.98px) {
            #ap-page .ap-scope-grid { grid-template-columns: 1fr; }
            #ap-page .ap-scope-col + .ap-scope-col {
                border-left: none;
                border-top: 1px solid var(--ap-border);
            }
            #ap-page .ap-danger-zone {
                width: 100%;
                min-width: 0;
            }
        }

        @media (max-width: 767.98px) {
            #ap-page .ap-header { padding: 1.1rem 1.1rem; }
            #ap-page .ap-stats { grid-template-columns: 1fr; }
            #ap-page .ap-progress-head,
            #ap-page .ap-progress-body,
            #ap-page .ap-section-head,
            #ap-page .ap-toolbar,
            #ap-page .ap-pagination { padding-left: 1rem; padding-right: 1rem; }
            #ap-page .ap-progress-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            #ap-page .ap-meta-chip:nth-child(3) { border-left: none; border-top: 1px solid var(--ap-border); }
            #ap-page .ap-meta-chip:nth-child(4) { border-top: 1px solid var(--ap-border); }
            #ap-page .ap-search-wrap { max-width: none; width: 100%; }
            #ap-page .ap-select { width: 100%; }
            #ap-page .ap-toolbar > .ap-btn { width: 100%; }
            #ap-page .ap-modal-compare { grid-template-columns: 1fr; }
            #ap-page .ap-modal-actions { flex-direction: column-reverse; }
            #ap-page .ap-modal-actions .ap-btn { width: 100%; min-height: 42px; }

            /* Stacked cards for Alumni table on mobile */
            #ap-page .ap-alumni-table thead { display: none; }
            #ap-page .ap-alumni-table,
            #ap-page .ap-alumni-table tbody,
            #ap-page .ap-alumni-table tr,
            #ap-page .ap-alumni-table td {
                display: block;
                width: 100%;
            }
            #ap-page .ap-alumni-table tbody tr {
                padding: 0.9rem 1rem;
                border-bottom: 1px solid var(--ap-border);
            }
            #ap-page .ap-alumni-table tbody tr:last-child { border-bottom: none; }
            #ap-page .ap-alumni-table td {
                border-bottom: none;
                padding: 0.28rem 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                text-align: right !important;
            }
            #ap-page .ap-alumni-table td::before {
                content: attr(data-label);
                font-size: 0.72rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.03em;
                color: var(--ap-muted);
                text-align: left;
                flex-shrink: 0;
            }
            #ap-page .ap-alumni-table td.ap-td-action {
                margin-top: 0.45rem;
                padding-top: 0.65rem;
                border-top: 1px dashed var(--ap-border);
                justify-content: stretch;
            }
            #ap-page .ap-alumni-table td.ap-td-action::before { display: none; }
            #ap-page .ap-alumni-table td.ap-td-action .ap-btn { width: 100%; min-height: 38px; }
            #ap-page .ap-alumni-table td.ap-empty {
                display: block;
                text-align: center !important;
                padding: 1.5rem 0.5rem;
            }
            #ap-page .ap-alumni-table td.ap-empty::before { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            #ap-page .ap-spinner { animation: none; }
            #ap-page .ap-bar-fill,
            #ap-page .ap-stat-mini-fill { transition: none; }
            #ap-page .ap-stage-status { transition: none; transform: none; opacity: 1; }
        }
    </style>

    <div class="ap-shell">
        {{-- Console Header + Scope Disclosure --}}
        <div class="ap-card">
            <div class="ap-header">
                <div class="ap-header-copy">
                    <div class="ap-eyebrow">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        <span>Keamanan Data &amp; Privasi</span>
                    </div>
                    <h1 class="ap-title">Penghapusan Data Pribadi Alumni</h1>
                    <p class="ap-subtitle">
                        Membersihkan data pribadi, kontak, foto profil, dan informasi orang tua/wali khusus akun siswa berstatus alumni untuk meminimalkan risiko kebocoran data. Akun login serta riwayat akademik/PKL tetap dipertahankan.
                    </p>
                </div>

                <div class="ap-danger-zone">
                    <button
                        type="button"
                        id="ap-btn-bulk"
                        class="ap-btn ap-btn-danger"
                        {{ $availableCount === 0 || $activeBatchData ? 'disabled' : '' }}
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/>
                        </svg>
                        <span>Hapus Massal (<span id="ap-bulk-target-count">{{ $availableCount }}</span>)</span>
                    </button>
                    <div class="ap-danger-zone-note">
                        Tindakan permanen &middot; diproses 1 akun per urutan
                    </div>
                </div>
            </div>

            <div class="ap-scope-grid">
                <div class="ap-scope-col">
                    <h2 class="ap-scope-head is-danger">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        <span>Data yang Dihapus Permanen</span>
                    </h2>
                    <ul class="ap-scope-list">
                        @foreach ($categories as $cat)
                            <li class="ap-scope-item">
                                <span class="ap-scope-dot is-danger" aria-hidden="true"></span>
                                <span><strong>{{ $cat['label'] }}:</strong> {{ $cat['detail'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="ap-scope-col">
                    <h2 class="ap-scope-head is-success">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>Data yang Tetap Dipertahankan</span>
                    </h2>
                    <ul class="ap-scope-list">
                        @foreach ($retainedItems as $retained)
                            <li class="ap-scope-item">
                                <span class="ap-scope-dot is-success" aria-hidden="true"></span>
                                <span>{{ $retained }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="ap-policy-strip" role="note">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    <strong>Catatan Lupa Password &amp; Akun Orang Tua:</strong>
                    Setelah <code>users.email</code> dan baris <code>data_pribadis</code> dibersihkan, alumni tetap dapat login dengan NIS/NIP dan password, tetapi tidak lagi dapat menggunakan reset password mandiri via OTP email (sistem tetap aman tanpa error). Reset password darurat dilakukan Administrator melalui link reset sekali pakai. Akun terpisah role <code>orangtua</code> tidak dihapus oleh fitur ini.
                </div>
            </div>
        </div>

        <div id="ap-inline-alert" class="ap-alert d-none" role="alert"></div>

        {{-- KPI Summary --}}
        <div class="ap-stats">
            <div class="ap-stat-card is-neutral">
                <div class="ap-stat-top">
                    <span class="ap-stat-label">Total Akun Alumni</span>
                    <span class="ap-stat-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </span>
                </div>
                <div class="ap-stat-value" id="ap-stat-total">{{ number_format($totalCount) }}</div>
                <div class="ap-stat-note">Role siswa dengan status alumni</div>
            </div>

            <div class="ap-stat-card is-warn">
                <div class="ap-stat-top">
                    <span class="ap-stat-label">Memenuhi Kriteria (Belum Dibersihkan)</span>
                    <span class="ap-stat-icon is-warn" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                    </span>
                </div>
                <div class="ap-stat-value is-warn" id="ap-stat-available">{{ number_format($availableCount) }}</div>
                <div class="ap-stat-note">Data pribadi masih tersimpan di database</div>
            </div>

            <div class="ap-stat-card is-success">
                <div class="ap-stat-top">
                    <span class="ap-stat-label">Sudah Dibersihkan</span>
                    <span class="ap-stat-icon is-success" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>
                        </svg>
                    </span>
                </div>
                <div class="ap-stat-value is-success" id="ap-stat-cleaned">{{ number_format($cleanedCount) }}</div>
                <div class="ap-stat-mini-bar" aria-hidden="true">
                    <div class="ap-stat-mini-fill" id="ap-stat-cleaned-bar" style="width: {{ $cleanedRatio }}%;"></div>
                </div>
                <div class="ap-stat-note"><span id="ap-stat-cleaned-pct">{{ $cleanedRatio }}</span>% dari total akun alumni tercatat bersih</div>
            </div>
        </div>

        {{-- Real-time progress panel --}}
        <div id="ap-progress-panel" class="ap-card ap-progress-card {{ $latestBatchData ? '' : 'd-none' }}" aria-live="polite">
            <div class="ap-progress-head">
                <h2 class="ap-progress-title">
                    <span id="ap-progress-spinner" class="ap-spinner d-none" aria-hidden="true"></span>
                    <span id="ap-progress-heading">Menghapus Data Pribadi Alumni</span>
                </h2>
                <span id="ap-progress-percent" class="ap-progress-percent">0%</span>
            </div>

            <div class="ap-progress-body">
                <div id="ap-stage" class="ap-stage" aria-live="polite">
                    <div class="ap-stage-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <div class="ap-stage-content">
                        <div id="ap-stage-title" class="ap-stage-title">Sedang memproses penghapusan data pribadi</div>
                        <div id="ap-stage-name" class="ap-stage-name">-</div>
                        <div class="ap-stage-status-wrap">
                            <span id="ap-stage-status" class="ap-stage-status">Menunggu proses...</span>
                        </div>
                    </div>
                </div>

                <div class="ap-bar-track" role="progressbar" id="ap-bar-role" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                    <div id="ap-bar-fill" class="ap-bar-fill"></div>
                </div>

                <div class="ap-progress-meta">
                    <div class="ap-meta-chip">
                        <div class="ap-meta-label">Diproses</div>
                        <div class="ap-meta-num" id="ap-meta-processed">0/0</div>
                    </div>
                    <div class="ap-meta-chip">
                        <div class="ap-meta-label">Berhasil</div>
                        <div class="ap-meta-num" id="ap-meta-succeeded" style="color: var(--ap-success-text);">0</div>
                    </div>
                    <div class="ap-meta-chip">
                        <div class="ap-meta-label">Gagal</div>
                        <div class="ap-meta-num" id="ap-meta-failed" style="color: var(--ap-danger-text);">0</div>
                    </div>
                    <div class="ap-meta-chip">
                        <div class="ap-meta-label">Tersisa</div>
                        <div class="ap-meta-num" id="ap-meta-remaining">0</div>
                    </div>
                </div>

                <div id="ap-progress-footer" class="ap-progress-footer"></div>

                <div id="ap-failed-box" class="ap-failed-box d-none">
                    <div class="ap-failed-head">
                        <h3 class="ap-failed-title">Daftar Akun Alumni yang Gagal Diproses</h3>
                        <button type="button" id="ap-btn-retry-failed" class="ap-btn ap-btn-danger-outline ap-btn-sm">
                            Lanjutkan yang Gagal
                        </button>
                    </div>
                    <ul id="ap-failed-list" class="ap-failed-list"></ul>
                </div>
            </div>
        </div>

        {{-- Alumni Table Card --}}
        <div class="ap-card">
            <div class="ap-section-head">
                <div>
                    <h2 class="ap-section-title">Daftar Akun Alumni</h2>
                    <div class="ap-section-sub">Hanya menampilkan identitas login minimum (NIS/NIP &amp; tahun lulus) tanpa membuka data pribadi sensitif.</div>
                </div>
                <span class="ap-count-pill">{{ number_format($alumni->total()) }} akun</span>
            </div>

            <form method="GET" action="{{ route($routePrefix.'index') }}" class="ap-toolbar">
                <div class="ap-search-wrap">
                    <svg class="ap-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        class="ap-input"
                        placeholder="Cari berdasarkan NIS / NIP..."
                        aria-label="Cari berdasarkan NIS atau NIP"
                    >
                </div>
                <select name="status" class="ap-select" aria-label="Filter status data pribadi">
                    <option value="" {{ ($filters['status'] ?? '') === '' ? 'selected' : '' }}>Semua Status Data</option>
                    <option value="available" {{ ($filters['status'] ?? '') === 'available' ? 'selected' : '' }}>Data Pribadi Tersedia</option>
                    <option value="cleaned" {{ ($filters['status'] ?? '') === 'cleaned' ? 'selected' : '' }}>Sudah Dibersihkan</option>
                </select>
                <button type="submit" class="ap-btn ap-btn-primary">Terapkan</button>
                @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? '') !== '')
                    <a href="{{ route($routePrefix.'index') }}" class="ap-btn">Reset</a>
                @endif
            </form>

            <div class="ap-table-wrap">
                <table class="ap-table ap-alumni-table">
                    <thead>
                        <tr>
                            <th>NIS / NIP Login</th>
                            <th>Tahun Lulus</th>
                            <th>Status Data Pribadi</th>
                            <th>Waktu Penghapusan</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alumni as $item)
                            @php
                                $isCleaned = ! empty($item->privacy_cleaned_at);
                                $displayNip = $item->nip !== null && trim((string) $item->nip) !== '' ? (string) $item->nip : ('#'.$item->id);
                            @endphp
                            <tr>
                                <td class="ap-mono" data-label="NIS / NIP">{{ $displayNip }}</td>
                                <td data-label="Tahun Lulus">{{ $item->tahun_lulus ?: '-' }}</td>
                                <td data-label="Status">
                                    @if ($isCleaned)
                                        <span class="ap-badge ap-badge-cleaned">
                                            <span class="ap-badge-dot" aria-hidden="true"></span>
                                            <span>Sudah Dibersihkan</span>
                                        </span>
                                    @else
                                        <span class="ap-badge ap-badge-available">
                                            <span class="ap-badge-dot" aria-hidden="true"></span>
                                            <span>Masih Tersedia</span>
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Waktu Hapus" style="color: var(--ap-muted); white-space: nowrap;">
                                    @if ($isCleaned)
                                        {{ \Illuminate\Support\Carbon::parse($item->privacy_cleaned_at)->format('d M Y H:i') }} WIB
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="ap-td-action" style="text-align: right;">
                                    @if ($isCleaned)
                                        <button type="button" class="ap-btn ap-btn-sm" disabled>Selesai</button>
                                    @else
                                        <button
                                            type="button"
                                            class="ap-btn ap-btn-danger-outline ap-btn-sm ap-btn-single"
                                            data-user-id="{{ $item->id }}"
                                            data-user-nip="{{ $displayNip }}"
                                            {{ $activeBatchData ? 'disabled' : '' }}
                                        >
                                            Hapus Data Pribadi
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="ap-empty">Tidak ada akun alumni yang cocok dengan filter saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($alumni->hasPages())
                <div class="ap-pagination">
                    <div style="font-size: 0.79rem; color: var(--ap-muted);">
                        Menampilkan {{ $alumni->firstItem() }}–{{ $alumni->lastItem() }} dari {{ $alumni->total() }} akun alumni
                    </div>
                    <div>
                        {{ $alumni->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

        {{-- Audit History Card --}}
        <div class="ap-card">
            <div class="ap-section-head">
                <div>
                    <h2 class="ap-section-title">Riwayat Audit Pembersihan Terbaru</h2>
                    <div class="ap-section-sub">Catatan eksekusi batch tanpa menyimpan ulang data pribadi alumni.</div>
                </div>
                <span class="ap-count-pill">8 batch terakhir</span>
            </div>
            <div class="ap-table-wrap">
                <table class="ap-table">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Cakupan</th>
                            <th>Pelaksana</th>
                            <th>Status</th>
                            <th>Hasil (Berhasil / Gagal / Lewat)</th>
                            <th>Kategori Dibersihkan</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($auditBatches as $batch)
                            <tr>
                                <td class="ap-mono">#{{ $batch->id }}</td>
                                <td>
                                    <span class="ap-scope-tag">{{ $batch->scope === 'bulk' ? 'Massal' : 'Satuan' }}</span>
                                </td>
                                <td>
                                    <span style="text-transform: capitalize; font-weight: 500;">{{ $batch->actor_role }}</span>
                                    <span style="color: var(--ap-muted); font-size: 0.76rem;">
                                        ({{ $batch->initiator?->nip ?: ('ID #'.$batch->initiated_by) }})
                                    </span>
                                </td>
                                <td>
                                    @if ($batch->status === 'completed')
                                        <span class="ap-badge ap-badge-cleaned">
                                            <span class="ap-badge-dot" aria-hidden="true"></span>
                                            <span>Selesai</span>
                                        </span>
                                    @elseif ($batch->status === 'completed_with_errors')
                                        <span class="ap-badge ap-badge-available">
                                            <span class="ap-badge-dot" aria-hidden="true"></span>
                                            <span>Selesai (Ada Gagal)</span>
                                        </span>
                                    @elseif ($batch->status === 'failed')
                                        <span class="ap-badge ap-badge-danger">
                                            <span class="ap-badge-dot" aria-hidden="true"></span>
                                            <span>Gagal</span>
                                        </span>
                                    @else
                                        <span class="ap-badge">
                                            <span class="ap-badge-dot" aria-hidden="true"></span>
                                            <span>{{ $batch->status === 'queued' ? 'Antre' : 'Memproses' }}</span>
                                        </span>
                                    @endif
                                </td>
                                <td style="font-variant-numeric: tabular-nums; white-space: nowrap;">
                                    <strong style="color: var(--ap-success-text);">{{ $batch->succeeded_count }}</strong>
                                    /
                                    <strong style="color: {{ $batch->failed_count > 0 ? 'var(--ap-danger-text)' : 'var(--ap-muted)' }};">{{ $batch->failed_count }}</strong>
                                    /
                                    <span style="color: var(--ap-muted);">{{ $batch->skipped_count }}</span>
                                    <span style="color: var(--ap-muted); font-size: 0.75rem;">(target {{ $batch->total_target }})</span>
                                </td>
                                <td style="font-size: 0.76rem; color: var(--ap-muted); max-width: 240px;">
                                    {{ implode(', ', (array) ($batch->cleaned_categories ?? [])) ?: '-' }}
                                </td>
                                <td style="color: var(--ap-muted); white-space: nowrap;">
                                    {{ ($batch->finished_at ?? $batch->created_at)?->format('d M Y H:i') }} WIB
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="ap-empty">Belum ada riwayat pembersihan data pribadi alumni.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Explicit confirmation modal --}}
    <div id="ap-confirm-modal" class="ap-modal-backdrop d-none" role="dialog" aria-modal="true" aria-labelledby="ap-modal-title">
        <div class="ap-modal">
            <div class="ap-modal-head">
                <div class="ap-modal-head-left">
                    <span class="ap-modal-icon" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                    </span>
                    <div>
                        <h3 id="ap-modal-title" class="ap-modal-title">Konfirmasi Penghapusan Data Pribadi Alumni</h3>
                        <p id="ap-modal-desc" class="ap-modal-desc"></p>
                    </div>
                </div>
                <button type="button" id="ap-modal-close" class="ap-modal-close" aria-label="Tutup dialog">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <div class="ap-modal-body">
                <div class="ap-modal-compare">
                    <div class="ap-modal-box is-danger">
                        <p class="ap-modal-box-title">Dihapus Permanen</p>
                        <ul class="ap-modal-list">
                            @foreach ($categories as $cat)
                                <li><strong>{{ $cat['label'] }}:</strong> {{ $cat['detail'] }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="ap-modal-box">
                        <p class="ap-modal-box-title">Tetap Dipertahankan</p>
                        <ul class="ap-modal-list">
                            @foreach ($retainedItems as $retained)
                                <li>{{ $retained }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="ap-modal-seq-note">
                    Proses berjalan <strong>satu akun per satu akun</strong> secara berurutan. Progres tersimpan di server sehingga dapat dipantau atau dilanjutkan jika koneksi terputus.
                </div>

                <label class="ap-confirm-check" for="ap-confirm-checkbox">
                    <input type="checkbox" id="ap-confirm-checkbox">
                    <span>Saya memahami bahwa penghapusan data pribadi ini bersifat <strong>permanen dan tidak dapat dibatalkan</strong>, serta hanya akan memproses akun siswa berstatus alumni yang belum dibersihkan.</span>
                </label>
            </div>

            <div class="ap-modal-actions">
                <button type="button" id="ap-modal-cancel" class="ap-btn">Batal</button>
                <button type="button" id="ap-modal-submit" class="ap-btn ap-btn-danger" disabled>Ya, Hapus Permanen</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    var urls = {
        startBulk: @json($startBulkUrl),
        startSingle: @json($startSingleUrlTemplate),
        batchStatus: @json($batchStatusUrlTemplate),
        processChunk: @json($processChunkUrlTemplate),
        retryFailed: @json($retryFailedUrlTemplate)
    };

    var initialBatch = @json($latestBatchData);
    var activeBatchId = null;
    var pollTimer = null;
    var chunkInFlight = false;
    var displayQueue = [];
    var queuedItemIds = new Set();
    var drainingQueue = false;
    var lastRenderedItemId = null;
    var latestBatchSnapshot = null;
    var pendingFinishAlert = null;
    var pendingAction = null;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var bulkBtn = document.getElementById('ap-btn-bulk');
    var bulkTargetCountEl = document.getElementById('ap-bulk-target-count');
    var statTotalEl = document.getElementById('ap-stat-total');
    var statAvailableEl = document.getElementById('ap-stat-available');
    var statCleanedEl = document.getElementById('ap-stat-cleaned');
    var statCleanedBarEl = document.getElementById('ap-stat-cleaned-bar');
    var statCleanedPctEl = document.getElementById('ap-stat-cleaned-pct');
    var inlineAlert = document.getElementById('ap-inline-alert');

    var progressPanel = document.getElementById('ap-progress-panel');
    var progressSpinner = document.getElementById('ap-progress-spinner');
    var progressHeading = document.getElementById('ap-progress-heading');
    var progressPercent = document.getElementById('ap-progress-percent');
    var barRole = document.getElementById('ap-bar-role');
    var barFill = document.getElementById('ap-bar-fill');
    var metaProcessed = document.getElementById('ap-meta-processed');
    var metaSucceeded = document.getElementById('ap-meta-succeeded');
    var metaFailed = document.getElementById('ap-meta-failed');
    var metaRemaining = document.getElementById('ap-meta-remaining');
    var stageTitle = document.getElementById('ap-stage-title');
    var stageName = document.getElementById('ap-stage-name');
    var stageStatus = document.getElementById('ap-stage-status');
    var progressFooter = document.getElementById('ap-progress-footer');
    var failedBox = document.getElementById('ap-failed-box');
    var failedList = document.getElementById('ap-failed-list');
    var retryFailedBtn = document.getElementById('ap-btn-retry-failed');

    var modal = document.getElementById('ap-confirm-modal');
    var modalDesc = document.getElementById('ap-modal-desc');
    var modalCheck = document.getElementById('ap-confirm-checkbox');
    var modalClose = document.getElementById('ap-modal-close');
    var modalCancel = document.getElementById('ap-modal-cancel');
    var modalSubmit = document.getElementById('ap-modal-submit');

    function fmt(n) {
        return Number(n || 0).toLocaleString('id-ID');
    }

    function sleep(ms) {
        return new Promise(function (resolve) {
            window.setTimeout(resolve, ms);
        });
    }

    function showAlert(type, msg) {
        if (!inlineAlert) return;
        inlineAlert.className = 'ap-alert ap-alert-' + type;
        inlineAlert.textContent = msg;
    }

    function hideAlert() {
        if (inlineAlert) inlineAlert.classList.add('d-none');
    }

    function toggleActionButtons(busy, availableCount) {
        if (bulkBtn) {
            bulkBtn.disabled = busy || Number(availableCount || 0) <= 0;
        }
        document.querySelectorAll('.ap-btn-single').forEach(function (btn) {
            btn.disabled = busy;
        });
    }

    function updateStats(stats) {
        if (!stats) return;
        var totalNum = Number(stats.total || 0);
        var cleanedNum = Number(stats.cleaned || 0);
        var pct = totalNum > 0 ? Math.round((cleanedNum / totalNum) * 100) : 0;
        if (statTotalEl) statTotalEl.textContent = fmt(stats.total);
        if (statAvailableEl) statAvailableEl.textContent = fmt(stats.available);
        if (statCleanedEl) statCleanedEl.textContent = fmt(stats.cleaned);
        if (statCleanedBarEl) statCleanedBarEl.style.width = pct + '%';
        if (statCleanedPctEl) statCleanedPctEl.textContent = String(pct);
        if (bulkTargetCountEl) bulkTargetCountEl.textContent = String(stats.available || 0);
    }

    function setStageInstant(title, name, statusText, statusTone) {
        if (stageTitle && typeof title === 'string') stageTitle.textContent = title;
        if (stageName && typeof name === 'string') stageName.textContent = name;
        if (stageStatus && typeof statusText === 'string') {
            stageStatus.className = 'ap-stage-status' + (statusTone ? (' is-' + statusTone) : '');
            stageStatus.textContent = statusText;
        }
    }

    async function transitionStageStatus(nextText, tone, leaveMs) {
        if (!stageStatus) return;
        var nextClass = 'ap-stage-status' + (tone ? (' is-' + tone) : '');

        if (reduceMotion) {
            stageStatus.className = nextClass;
            stageStatus.textContent = nextText;
            return;
        }

        stageStatus.classList.add('is-leaving');
        await sleep(typeof leaveMs === 'number' ? leaveMs : 70);

        stageStatus.className = nextClass + ' is-entering';
        stageStatus.textContent = nextText;
        // Force reflow so slide-in animation runs cleanly on every swap
        void stageStatus.offsetWidth;
        stageStatus.classList.remove('is-entering');
    }

    function showWaitingForCurrentItem(currentItem) {
        if (!currentItem) return;
        var label = currentItem.display_name || ('Alumni (NIS/NIP: ' + (currentItem.nip || '-') + ')');
        setStageInstant(
            'Sedang memproses penghapusan data pribadi',
            label,
            'Menyiapkan pembersihan data...',
            ''
        );
    }

    function updateCounterDisplayOnly(seqNo, totalTarget) {
        var total = Math.max(0, Number(totalTarget || 0));
        var seq = Math.max(0, Math.min(total, Number(seqNo || 0)));
        var pct = total > 0 ? Math.floor((seq / total) * 100) : 0;
        if (metaProcessed) metaProcessed.textContent = fmt(seq) + '/' + fmt(total);
        if (metaRemaining) metaRemaining.textContent = fmt(Math.max(0, total - seq));
        if (barFill) barFill.style.width = pct + '%';
        if (barRole) barRole.setAttribute('aria-valuenow', String(pct));
        if (progressPercent) progressPercent.textContent = pct + '%';
    }

    async function playProcessedItemStages(item, backlogSize) {
        if (!item) return;

        var label = item.display_name || ('Alumni (NIS/NIP: ' + (item.nip || '-') + ')');
        if (stageTitle) stageTitle.textContent = 'Sedang memproses penghapusan data pribadi';
        if (stageName) stageName.textContent = label;

        var rawSteps = Array.isArray(item.steps) ? item.steps : [];
        // Putar hanya tahapan yang benar-benar diproses/diverifikasi backend (bukan skipped kosong)
        var actualSteps = rawSteps.filter(function (st) {
            return st && st.status !== 'skipped' && st.label;
        });

        // Kecepatan adaptif: saat antrean visual panjang karena DB cepat, animasi tetap hidup
        // dengan jeda lebih rapat — TANPA pernah memblokir proses database berikutnya!
        var leaveMs = backlogSize > 10 ? 22 : (backlogSize > 3 ? 40 : 65);
        var holdMs = backlogSize > 10 ? 28 : (backlogSize > 3 ? 52 : 90);
        var donePauseMs = backlogSize > 10 ? 35 : (backlogSize > 3 ? 75 : 130);

        for (var i = 0; i < actualSteps.length; i++) {
            var st = actualSteps[i];
            var tone = st.status === 'failed' ? 'failed' : '';
            await transitionStageStatus(st.label, tone, leaveMs);
            if (!reduceMotion && holdMs > 0) {
                await sleep(holdMs);
            }
        }

        if (item.status === 'succeeded') {
            await transitionStageStatus('Data pribadi berhasil dibersihkan', 'ok', leaveMs);
        } else if (item.status === 'failed') {
            await transitionStageStatus('Gagal: ' + (item.error || 'Terjadi kesalahan saat membersihkan akun ini.'), 'failed', leaveMs);
        } else {
            await transitionStageStatus('Akun dilewati (sudah bersih sebelumnya)', 'skip', leaveMs);
        }

        if (item.item_id) {
            lastRenderedItemId = Number(item.item_id);
        }

        if (typeof item.sequence_no === 'number' && typeof item.total_target === 'number') {
            updateCounterDisplayOnly(item.sequence_no, item.total_target);
        }

        if (!reduceMotion && donePauseMs > 0) {
            await sleep(donePauseMs);
        }
    }

    function enqueueProcessedItems(items) {
        if (!Array.isArray(items) || items.length === 0) return;
        for (var i = 0; i < items.length; i++) {
            var item = items[i];
            if (!item) continue;
            var idNum = item.item_id ? Number(item.item_id) : 0;
            if (idNum > 0 && (idNum === lastRenderedItemId || queuedItemIds.has(idNum))) {
                continue;
            }
            if (idNum > 0) queuedItemIds.add(idNum);
            displayQueue.push(item);
        }
        drainDisplayQueue();
    }

    async function drainDisplayQueue() {
        if (drainingQueue) return;
        drainingQueue = true;
        try {
            while (displayQueue.length > 0) {
                var nextItem = displayQueue.shift();
                await playProcessedItemStages(nextItem, displayQueue.length);
            }

            if (latestBatchSnapshot) {
                renderBatchCountersAndState(latestBatchSnapshot, true);
                if (latestBatchSnapshot.is_active && latestBatchSnapshot.current_item) {
                    showWaitingForCurrentItem(latestBatchSnapshot.current_item);
                }
            }

            if (pendingFinishAlert) {
                var finishBatch = pendingFinishAlert;
                pendingFinishAlert = null;
                if (finishBatch.status === 'completed') {
                    showAlert('success', 'Pembersihan selesai: ' + fmt(finishBatch.succeeded_count) + ' berhasil, ' + fmt(finishBatch.skipped_count) + ' dilewati.');
                    window.setTimeout(function () { window.location.reload(); }, 1400);
                } else if (finishBatch.status === 'completed_with_errors') {
                    showAlert('danger', 'Sebagian akun gagal diproses (' + fmt(finishBatch.failed_count) + '). Gunakan tombol Lanjutkan yang Gagal untuk mengulang tanpa memproses ulang akun yang sudah berhasil.');
                }
            }
        } finally {
            drainingQueue = false;
            if (displayQueue.length > 0) {
                drainDisplayQueue();
            }
        }
    }

    function renderBatchCountersAndState(batch, forceFinalStage) {
        if (!batch || !progressPanel) return;

        activeBatchId = batch.id;
        latestBatchSnapshot = batch;
        progressPanel.classList.remove('d-none', 'is-completed', 'is-warning', 'is-failed');
        barFill.classList.remove('is-completed', 'is-warning', 'is-failed');

        // Jangan lompatkan angka progress saat antrean visual sedang memutar alumni satu per satu
        if (!drainingQueue && displayQueue.length === 0) {
            var pct = Math.max(0, Math.min(100, Number(batch.percent || 0)));
            barFill.style.width = pct + '%';
            barRole.setAttribute('aria-valuenow', String(pct));
            progressPercent.textContent = pct + '%';

            var remaining = typeof batch.remaining_count === 'number'
                ? batch.remaining_count
                : Number(batch.pending_count || 0);

            metaProcessed.textContent = fmt(batch.processed_count) + '/' + fmt(batch.total_target);
            metaRemaining.textContent = fmt(remaining);
        }

        metaSucceeded.textContent = fmt(batch.succeeded_count);
        metaFailed.textContent = fmt(batch.failed_count);

        if (batch.stats) {
            updateStats(batch.stats);
        }

        if (batch.is_active) {
            progressSpinner.classList.remove('d-none');
            progressHeading.textContent = batch.status === 'queued'
                ? 'Menyiapkan Penghapusan Data Pribadi Alumni'
                : 'Sedang memproses penghapusan data pribadi';
            progressFooter.textContent = 'Batch #' + batch.id + ' memproses 1 alumni secara berurutan. Progres tersimpan di server jika halaman dimuat ulang.';
            toggleActionButtons(true, batch.stats ? batch.stats.available : 0);
        } else {
            progressSpinner.classList.add('d-none');
            if (batch.status === 'completed') {
                progressPanel.classList.add('is-completed');
                barFill.classList.add('is-completed');
                progressHeading.textContent = 'Penghapusan Data Pribadi Alumni Selesai';
                if (forceFinalStage || (!drainingQueue && displayQueue.length === 0)) {
                    setStageInstant(
                        'Proses penghapusan selesai',
                        fmt(batch.succeeded_count) + ' dari ' + fmt(batch.total_target) + ' akun berhasil dibersihkan',
                        'Data pribadi berhasil dibersihkan',
                        'ok'
                    );
                }
            } else if (batch.status === 'completed_with_errors') {
                progressPanel.classList.add('is-warning');
                barFill.classList.add('is-warning');
                progressHeading.textContent = 'Selesai dengan Sebagian Kegagalan';
                if (forceFinalStage || (!drainingQueue && displayQueue.length === 0)) {
                    setStageInstant(
                        'Proses selesai dengan sebagian kegagalan',
                        fmt(batch.succeeded_count) + ' berhasil, ' + fmt(batch.failed_count) + ' gagal',
                        'Gunakan tombol Lanjutkan yang Gagal untuk memproses ulang akun yang gagal.',
                        'failed'
                    );
                }
            } else {
                progressPanel.classList.add('is-failed');
                barFill.classList.add('is-failed');
                progressHeading.textContent = 'Proses Penghapusan Gagal';
                if (forceFinalStage || (!drainingQueue && displayQueue.length === 0)) {
                    setStageInstant(
                        'Proses penghapusan gagal',
                        fmt(batch.failed_count) + ' akun gagal diproses',
                        batch.last_error_summary || 'Periksa daftar akun gagal di bawah ini.',
                        'failed'
                    );
                }
            }
            progressFooter.textContent = 'Batch #' + batch.id + ' selesai pada ' + (batch.finished_at || '-') + ' WIB.';
            toggleActionButtons(false, batch.stats ? batch.stats.available : 0);
        }

        var failedItems = Array.isArray(batch.failed_items) ? batch.failed_items : [];
        if (failedItems.length > 0) {
            failedBox.classList.remove('d-none');
            retryFailedBtn.disabled = Boolean(batch.is_active);
            while (failedList.firstChild) failedList.removeChild(failedList.firstChild);

            failedItems.forEach(function (item) {
                var li = document.createElement('li');
                li.className = 'ap-failed-item';
                var left = document.createElement('strong');
                left.className = 'ap-mono';
                left.textContent = 'NIS/NIP: ' + item.nip;
                var right = document.createElement('span');
                right.textContent = item.error + ' (percobaan ' + item.attempts + ')';
                li.appendChild(left);
                li.appendChild(right);
                failedList.appendChild(li);
            });
        } else {
            failedBox.classList.add('d-none');
        }
    }

    function handleBatchResponse(batch, isInitialLoad, justFinished) {
        if (!batch) return;

        if (isInitialLoad) {
            renderBatchCountersAndState(batch, true);
            if (batch.is_active && batch.current_item) {
                showWaitingForCurrentItem(batch.current_item);
            }
            if (batch.last_processed_item && batch.last_processed_item.item_id) {
                lastRenderedItemId = Number(batch.last_processed_item.item_id);
            }
            return;
        }

        latestBatchSnapshot = batch;
        var items = Array.isArray(batch.processed_items) && batch.processed_items.length > 0
            ? batch.processed_items
            : (batch.last_processed_item ? [batch.last_processed_item] : []);

        if (items.length > 0) {
            enqueueProcessedItems(items);
        }

        renderBatchCountersAndState(batch, false);

        if (batch.is_active && !drainingQueue && displayQueue.length === 0 && batch.current_item) {
            showWaitingForCurrentItem(batch.current_item);
        }

        if (!batch.is_active && justFinished) {
            if (drainingQueue || displayQueue.length > 0) {
                pendingFinishAlert = batch;
            } else if (batch.status === 'completed') {
                showAlert('success', 'Pembersihan selesai: ' + fmt(batch.succeeded_count) + ' berhasil, ' + fmt(batch.skipped_count) + ' dilewati.');
                window.setTimeout(function () { window.location.reload(); }, 1400);
            } else if (batch.status === 'completed_with_errors') {
                showAlert('danger', 'Sebagian akun gagal diproses (' + fmt(batch.failed_count) + '). Gunakan tombol Lanjutkan yang Gagal untuk mengulang tanpa memproses ulang akun yang sudah berhasil.');
            }
        }
    }

    function stopPolling() {
        if (pollTimer) {
            window.clearTimeout(pollTimer);
            pollTimer = null;
        }
    }

    function scheduleNext(batch, customDelayMs) {
        stopPolling();
        if (!batch || !batch.is_active) return;

        // Jangan menunggu animasi selesai untuk menjalankan proses database berikutnya
        var delay = typeof customDelayMs === 'number'
            ? customDelayMs
            : (batch.execution_mode === 'chunked_sync' ? 25 : 650);

        pollTimer = window.setTimeout(function () {
            if (batch.execution_mode === 'chunked_sync') {
                driveSyncChunk(batch.id);
            } else {
                pollBatchStatus(batch.id);
            }
        }, delay);
    }

    async function pollBatchStatus(batchId) {
        try {
            var res = await fetch(urls.batchStatus.replace('__BATCH_ID__', String(batchId)), {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store'
            });
            var json = await res.json();
            if (!res.ok || !json.batch) return;
            handleBatchResponse(json.batch, false, !json.batch.is_active);
            scheduleNext(json.batch);
        } catch (e) {
            transitionStageStatus('Koneksi terganggu, mencoba ulang...', 'failed');
            pollTimer = window.setTimeout(function () { pollBatchStatus(batchId); }, 2000);
        }
    }

    async function driveSyncChunk(batchId) {
        if (chunkInFlight) return;
        chunkInFlight = true;
        try {
            var res = await fetch(urls.processChunk.replace('__BATCH_ID__', String(batchId)), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                cache: 'no-store',
                body: JSON.stringify({ slice_seconds: 1.5 })
            });

            if (res.status === 429) {
                var retryAfterHeader = Number(res.headers.get('Retry-After') || 2);
                var waitMs = Math.max(1000, retryAfterHeader * 1000);
                transitionStageStatus('Menunggu jeda batas permintaan server...', 'skip');
                pollTimer = window.setTimeout(function () { driveSyncChunk(batchId); }, waitMs);
                return;
            }

            var json = await res.json();
            if (!res.ok || !json.batch) {
                throw new Error((json && json.message) || 'Gagal memproses akun alumni berikutnya.');
            }

            handleBatchResponse(json.batch, false, !json.batch.is_active);
            scheduleNext(json.batch);
        } catch (err) {
            transitionStageStatus('Koneksi terputus, memulihkan status server...', 'failed');
            showAlert('danger', (err && err.message) || 'Koneksi terputus saat memproses batch. Muat ulang halaman untuk melanjutkan.');
            pollTimer = window.setTimeout(function () { pollBatchStatus(batchId); }, 2500);
        } finally {
            chunkInFlight = false;
        }
    }

    function openModal(action) {
        pendingAction = action;
        modalCheck.checked = false;
        modalSubmit.disabled = true;
        if (action.type === 'bulk') {
            modalDesc.textContent = 'Anda akan memulai pembersihan data pribadi secara massal untuk ' + fmt(action.count) + ' akun siswa berstatus alumni yang belum dibersihkan.';
        } else {
            modalDesc.textContent = 'Anda akan membersihkan data pribadi untuk 1 akun siswa berstatus alumni (NIS/NIP: ' + action.nip + ').';
        }
        modal.classList.remove('d-none');
        modalCancel.focus();
    }

    function closeModal() {
        modal.classList.add('d-none');
        pendingAction = null;
    }

    modalCheck.addEventListener('change', function () {
        modalSubmit.disabled = !modalCheck.checked;
    });

    if (modalClose) {
        modalClose.addEventListener('click', closeModal);
    }
    modalCancel.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('d-none')) closeModal();
    });

    if (bulkBtn) {
        bulkBtn.addEventListener('click', function () {
            var count = Number(bulkTargetCountEl ? bulkTargetCountEl.textContent : 0);
            if (count <= 0) return;
            openModal({ type: 'bulk', count: count });
        });
    }

    document.querySelectorAll('.ap-btn-single').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal({
                type: 'single',
                userId: btn.getAttribute('data-user-id'),
                nip: btn.getAttribute('data-user-nip')
            });
        });
    });

    modalSubmit.addEventListener('click', async function () {
        if (!pendingAction || !modalCheck.checked) return;
        var action = pendingAction;
        closeModal();
        hideAlert();

        var endpoint = action.type === 'bulk'
            ? urls.startBulk
            : urls.startSingle.replace('__USER_ID__', String(action.userId));

        try {
            var res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                cache: 'no-store',
                body: JSON.stringify({ confirmed: true })
            });
            var json = await res.json();

            if (json && json.batch) {
                displayQueue = [];
                queuedItemIds.clear();
                pendingFinishAlert = null;
                lastRenderedItemId = null;
                renderBatchCountersAndState(json.batch, false);
                handleBatchResponse(json.batch, false, !json.batch.is_active);
                scheduleNext(json.batch, 0);
            }

            if (!res.ok) {
                showAlert('danger', (json && json.message) || 'Permintaan penghapusan ditolak.');
                return;
            }
        } catch (err) {
            showAlert('danger', 'Tidak dapat terhubung ke server untuk memulai penghapusan.');
        }
    });

    if (retryFailedBtn) {
        retryFailedBtn.addEventListener('click', async function () {
            if (!activeBatchId) return;
            hideAlert();
            retryFailedBtn.disabled = true;
            try {
                var res = await fetch(urls.retryFailed.replace('__BATCH_ID__', String(activeBatchId)), {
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
                var json = await res.json();
                if (!res.ok || !json.batch) {
                    throw new Error((json && json.message) || 'Gagal melanjutkan item yang gagal.');
                }
                displayQueue = [];
                queuedItemIds.clear();
                pendingFinishAlert = null;
                lastRenderedItemId = null;
                renderBatchCountersAndState(json.batch, true);
                if (json.batch.is_active && json.batch.current_item) {
                    showWaitingForCurrentItem(json.batch.current_item);
                }
                scheduleNext(json.batch, 0);
            } catch (err) {
                showAlert('danger', (err && err.message) || 'Gagal melanjutkan proses.');
                retryFailedBtn.disabled = false;
            }
        });
    }

    if (initialBatch) {
        handleBatchResponse(initialBatch, true, false);
        if (initialBatch.is_active) {
            scheduleNext(initialBatch);
        }
    }
})();
</script>
@endpush
