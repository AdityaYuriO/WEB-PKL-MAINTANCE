@extends('layout.main')

@section('content')
@php
    $passkeyCollection = $passkeys ?? collect();
    $passkeyCount = $passkeyCollection->count();
    $trustedCount = $trustedDevices->count();
@endphp

<div id="sec-page" class="container-xxl flex-grow-1 container-p-y">
    <style>
        #sec-page {
            --sc-bg: #ffffff;
            --sc-surface: #f8fafc;
            --sc-surface-muted: #f4f4f5;
            --sc-border: #e4e4e7;
            --sc-border-strong: #d4d4d8;
            --sc-text: #09090b;
            --sc-text-secondary: #3f3f46;
            --sc-muted: #71717a;
            --sc-accent: #2563eb;
            --sc-accent-hover: #1d4ed8;
            --sc-accent-soft: #eff6ff;
            --sc-accent-border: #bfdbfe;
            --sc-success-bg: #f0fdf4;
            --sc-success-border: #bbf7d0;
            --sc-success-text: #166534;
            --sc-success-dot: #16a34a;
            --sc-warn-bg: #fffbeb;
            --sc-warn-border: #fde68a;
            --sc-warn-text: #92400e;
            --sc-info-bg: #f0f9ff;
            --sc-info-border: #bae6fd;
            --sc-info-text: #075985;
            --sc-danger-bg: #fef2f2;
            --sc-danger-border: #fecaca;
            --sc-danger-text: #b91c1c;
            --sc-danger-solid: #dc2626;
            --sc-danger-solid-hover: #b91c1c;
            --sc-ring: rgba(37, 99, 235, 0.16);
            --sc-shadow: 0 1px 2px rgba(9, 9, 11, 0.04);
            --sc-radius: 10px;
            --sc-radius-sm: 8px;
            max-width: 1080px;
            margin-inline: auto;
        }

        html.dark-style #sec-page,
        [data-bs-theme="dark"] #sec-page {
            --sc-bg: #1e293b;
            --sc-surface: #0f172a;
            --sc-surface-muted: #273449;
            --sc-border: #334155;
            --sc-border-strong: #475569;
            --sc-text: #f8fafc;
            --sc-text-secondary: #cbd5e1;
            --sc-muted: #94a3b8;
            --sc-accent: #3b82f6;
            --sc-accent-hover: #2563eb;
            --sc-accent-soft: rgba(59, 130, 246, 0.14);
            --sc-accent-border: rgba(96, 165, 250, 0.35);
            --sc-success-bg: rgba(22, 163, 74, 0.14);
            --sc-success-border: rgba(74, 222, 128, 0.32);
            --sc-success-text: #86efac;
            --sc-success-dot: #4ade80;
            --sc-warn-bg: rgba(217, 119, 6, 0.14);
            --sc-warn-border: rgba(251, 191, 36, 0.32);
            --sc-warn-text: #fde68a;
            --sc-info-bg: rgba(14, 165, 233, 0.14);
            --sc-info-border: rgba(56, 189, 248, 0.32);
            --sc-info-text: #7dd3fc;
            --sc-danger-bg: rgba(239, 68, 68, 0.14);
            --sc-danger-border: rgba(248, 113, 113, 0.32);
            --sc-danger-text: #fca5a5;
            --sc-danger-solid: #dc2626;
            --sc-danger-solid-hover: #ef4444;
            --sc-ring: rgba(59, 130, 246, 0.28);
            --sc-shadow: 0 1px 2px rgba(2, 6, 23, 0.3);
        }

        #sec-page *,
        #sec-page *::before,
        #sec-page *::after {
            box-sizing: border-box;
        }

        /* Header */
        #sec-page .sc-page-header {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--sc-border);
        }

        #sec-page .sc-header-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-bg);
            color: var(--sc-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--sc-shadow);
        }

        #sec-page .sc-title {
            margin: 0;
            font-size: 1.375rem;
            line-height: 1.3;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--sc-text);
        }

        #sec-page .sc-subtitle {
            margin: 0.25rem 0 0;
            font-size: 0.875rem;
            line-height: 1.55;
            color: var(--sc-muted);
        }

        /* Status overview strip */
        #sec-page .sc-overview {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            background-color: var(--sc-bg);
            border: 1px solid var(--sc-border);
            border-radius: var(--sc-radius);
            box-shadow: var(--sc-shadow);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        #sec-page .sc-overview-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 1rem 1.2rem;
            text-decoration: none;
            color: inherit;
            border-right: 1px solid var(--sc-border);
            transition: background-color 0.15s ease;
            min-width: 0;
        }

        #sec-page .sc-overview-item:last-child {
            border-right: none;
        }

        #sec-page .sc-overview-item:hover {
            background-color: var(--sc-surface);
        }

        #sec-page .sc-overview-item:focus-visible {
            outline: 2px solid var(--sc-accent);
            outline-offset: -2px;
        }

        #sec-page .sc-overview-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
            color: var(--sc-text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #sec-page .sc-overview-icon.is-active {
            border-color: var(--sc-success-border);
            background-color: var(--sc-success-bg);
            color: var(--sc-success-text);
        }

        #sec-page .sc-overview-body {
            min-width: 0;
            flex: 1;
        }

        #sec-page .sc-overview-label {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--sc-muted);
            line-height: 1.3;
        }

        #sec-page .sc-overview-value {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.2rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--sc-text);
            line-height: 1.3;
        }

        #sec-page .sc-overview-meta {
            margin-top: 0.2rem;
            font-size: 0.75rem;
            color: var(--sc-muted);
            line-height: 1.35;
        }

        #sec-page .sc-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            flex-shrink: 0;
            background-color: var(--sc-border-strong);
        }

        #sec-page .sc-dot-active {
            background-color: var(--sc-success-dot);
        }

        /* Alerts */
        #sec-page .sc-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.85rem 1rem;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-bg);
            color: var(--sc-text);
            font-size: 0.84rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        #sec-page .sc-alert-icon {
            flex-shrink: 0;
            margin-top: 1px;
        }

        #sec-page .sc-alert-content {
            flex: 1;
            min-width: 0;
        }

        #sec-page .sc-alert-close {
            flex-shrink: 0;
            border: none;
            background: transparent;
            color: currentColor;
            opacity: 0.65;
            padding: 2px;
            margin: -2px -2px -2px 0;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.15s ease;
        }

        #sec-page .sc-alert-close:hover {
            opacity: 1;
        }

        #sec-page .sc-alert-success {
            background-color: var(--sc-success-bg);
            border-color: var(--sc-success-border);
            color: var(--sc-success-text);
        }

        #sec-page .sc-alert-info {
            background-color: var(--sc-info-bg);
            border-color: var(--sc-info-border);
            color: var(--sc-info-text);
        }

        #sec-page .sc-alert-warning {
            background-color: var(--sc-warn-bg);
            border-color: var(--sc-warn-border);
            color: var(--sc-warn-text);
        }

        #sec-page .sc-alert-danger {
            background-color: var(--sc-danger-bg);
            border-color: var(--sc-danger-border);
            color: var(--sc-danger-text);
        }

        #sec-page .sc-alert ul {
            margin: 0;
            padding-left: 1.1rem;
        }

        /* Recovery codes callout */
        #sec-page .sc-recovery-card {
            background-color: var(--sc-bg);
            border: 1px solid var(--sc-success-border);
            border-left: 3px solid var(--sc-success-dot);
            border-radius: var(--sc-radius);
            box-shadow: var(--sc-shadow);
            padding: 1.25rem 1.35rem;
            margin-bottom: 1.5rem;
        }

        #sec-page .sc-recovery-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
        }

        #sec-page .sc-recovery-title-wrap {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            min-width: 0;
            flex: 1;
        }

        #sec-page .sc-recovery-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--sc-success-text);
        }

        #sec-page .sc-recovery-desc {
            margin: 0.25rem 0 0;
            font-size: 0.825rem;
            line-height: 1.5;
            color: var(--sc-muted);
        }

        #sec-page .sc-recovery-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.5rem;
            margin-top: 1rem;
        }

        #sec-page .sc-recovery-item {
            padding: 0.55rem 0.65rem;
            text-align: center;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--sc-text);
            letter-spacing: 0.05em;
            user-select: all;
        }

        /* Two-column settings sections */
        #sec-page .sc-section {
            display: grid;
            grid-template-columns: minmax(220px, 300px) minmax(0, 1fr);
            gap: 1.75rem;
            padding: 1.5rem 0;
            border-top: 1px solid var(--sc-border);
            align-items: start;
            scroll-margin-top: 84px;
        }

        #sec-page .sc-section:first-of-type {
            border-top: none;
            padding-top: 0.25rem;
        }

        #sec-page .sc-section-aside {
            min-width: 0;
        }

        #sec-page .sc-section-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--sc-text);
            letter-spacing: -0.01em;
            line-height: 1.4;
        }

        #sec-page .sc-section-desc {
            margin: 0.35rem 0 0;
            font-size: 0.83rem;
            line-height: 1.55;
            color: var(--sc-muted);
        }

        #sec-page .sc-status-inline {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.75rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--sc-muted);
        }

        #sec-page .sc-status-inline.is-active {
            color: var(--sc-success-text);
        }

        #sec-page .sc-status-detail {
            margin-top: 0.35rem;
            font-size: 0.78rem;
            color: var(--sc-muted);
            line-height: 1.45;
        }

        /* Panels / cards */
        #sec-page .sc-panel {
            background-color: var(--sc-bg);
            border: 1px solid var(--sc-border);
            border-radius: var(--sc-radius);
            box-shadow: var(--sc-shadow);
            overflow: hidden;
            min-width: 0;
        }

        #sec-page .sc-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.95rem 1.25rem;
            border-bottom: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
        }

        #sec-page .sc-panel-head-title {
            margin: 0;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--sc-text);
        }

        #sec-page .sc-panel-body {
            padding: 1.25rem;
        }

        #sec-page .sc-panel-divider {
            border-top: 1px solid var(--sc-border);
        }

        /* Forms & Inputs */
        #sec-page .sc-form-stack {
            max-width: 440px;
        }

        #sec-page .sc-field {
            margin-bottom: 1rem;
        }

        #sec-page .sc-label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.83rem;
            font-weight: 500;
            color: var(--sc-text);
        }

        #sec-page .sc-input-wrap {
            position: relative;
        }

        #sec-page .sc-input {
            width: 100%;
            height: 40px;
            padding: 0 0.8rem;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border-strong);
            background-color: var(--sc-bg);
            color: var(--sc-text);
            font-size: 0.875rem;
            line-height: 1.4;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        #sec-page .sc-input::placeholder {
            color: var(--sc-muted);
        }

        #sec-page .sc-input:focus {
            outline: none;
            border-color: var(--sc-accent);
            box-shadow: 0 0 0 3px var(--sc-ring);
        }

        #sec-page .sc-input.is-invalid {
            border-color: var(--sc-danger-solid);
        }

        #sec-page .sc-input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.16);
        }

        #sec-page .sc-input-wrap .sc-input {
            padding-right: 2.6rem;
        }

        #sec-page .sc-pw-toggle {
            position: absolute;
            top: 50%;
            right: 4px;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: var(--sc-muted);
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        #sec-page .sc-pw-toggle:hover {
            color: var(--sc-text);
            background-color: var(--sc-surface-muted);
        }

        #sec-page .sc-pw-toggle:focus-visible {
            outline: 2px solid var(--sc-accent);
            outline-offset: -1px;
        }

        #sec-page .sc-help {
            margin-top: 0.35rem;
            font-size: 0.78rem;
            line-height: 1.5;
            color: var(--sc-muted);
        }

        #sec-page .sc-field-error {
            margin-top: 0.35rem;
            font-size: 0.78rem;
            color: var(--sc-danger-text);
            font-weight: 500;
        }

        #sec-page .sc-otp-input {
            width: 190px;
            max-width: 100%;
            text-align: center;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 1.08rem;
            font-weight: 600;
            letter-spacing: 0.32em;
        }

        /* Buttons */
        #sec-page .sc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            height: 38px;
            padding: 0 1rem;
            border-radius: var(--sc-radius-sm);
            font-size: 0.84rem;
            font-weight: 500;
            line-height: 1;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, opacity 0.15s ease;
        }

        #sec-page .sc-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        #sec-page .sc-btn:focus-visible {
            outline: 2px solid var(--sc-accent);
            outline-offset: 2px;
        }

        #sec-page .sc-btn-sm {
            height: 34px;
            padding: 0 0.8rem;
            font-size: 0.8rem;
        }

        #sec-page .sc-btn-primary {
            border: 1px solid var(--sc-accent);
            background-color: var(--sc-accent);
            color: #ffffff;
        }

        #sec-page .sc-btn-primary:hover:not(:disabled) {
            background-color: var(--sc-accent-hover);
            border-color: var(--sc-accent-hover);
            color: #ffffff;
        }

        #sec-page .sc-btn-outline {
            border: 1px solid var(--sc-border-strong);
            background-color: var(--sc-bg);
            color: var(--sc-text);
        }

        #sec-page .sc-btn-outline:hover:not(:disabled) {
            background-color: var(--sc-surface);
            color: var(--sc-text);
        }

        #sec-page .sc-btn-danger-outline {
            border: 1px solid var(--sc-danger-border);
            background-color: var(--sc-bg);
            color: var(--sc-danger-text);
        }

        #sec-page .sc-btn-danger-outline:hover:not(:disabled) {
            background-color: var(--sc-danger-bg);
            border-color: var(--sc-danger-border);
            color: var(--sc-danger-text);
        }

        #sec-page .sc-btn-danger-solid {
            border: 1px solid var(--sc-danger-solid);
            background-color: var(--sc-danger-solid);
            color: #ffffff;
        }

        #sec-page .sc-btn-danger-solid:hover:not(:disabled) {
            background-color: var(--sc-danger-solid-hover);
            border-color: var(--sc-danger-solid-hover);
            color: #ffffff;
        }

        /* 2FA pending setup */
        #sec-page .sc-setup-grid {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            gap: 1.5rem;
            align-items: start;
        }

        #sec-page .sc-qr-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        #sec-page .sc-qr-box {
            padding: 12px;
            background-color: #ffffff;
            border: 1px solid var(--sc-border);
            border-radius: var(--sc-radius);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            max-width: 100%;
        }

        #sec-page .sc-qr-box svg {
            display: block;
            width: 184px;
            max-width: 100%;
            height: auto;
            aspect-ratio: 1 / 1;
        }

        #sec-page .sc-qr-caption {
            font-size: 0.75rem;
            color: var(--sc-muted);
            text-align: center;
        }

        #sec-page .sc-steps-title {
            margin: 0 0 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--sc-text);
        }

        #sec-page .sc-steps {
            margin: 0 0 1rem;
            padding-left: 1.15rem;
            font-size: 0.83rem;
            line-height: 1.65;
            color: var(--sc-muted);
        }

        #sec-page .sc-manual-row {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 0.5rem;
        }

        #sec-page .sc-mono-box {
            display: inline-flex;
            align-items: center;
            padding: 0.45rem 0.75rem;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
            color: var(--sc-text);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.83rem;
            font-weight: 500;
            letter-spacing: 0.06em;
            word-break: break-all;
            user-select: all;
        }

        #sec-page .sc-otp-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 0.6rem;
        }

        #sec-page .sc-cancel-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1.25rem;
            border-top: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
        }

        #sec-page .sc-cancel-note {
            margin: 0;
            font-size: 0.78rem;
            color: var(--sc-muted);
        }

        /* Active 2FA summary & disable area */
        #sec-page .sc-active-banner {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            background-color: var(--sc-surface);
            border-bottom: 1px solid var(--sc-border);
        }

        #sec-page .sc-active-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-success-border);
            background-color: var(--sc-success-bg);
            color: var(--sc-success-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #sec-page .sc-active-title {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--sc-text);
        }

        #sec-page .sc-active-meta {
            margin: 0.2rem 0 0;
            font-size: 0.8rem;
            color: var(--sc-muted);
            line-height: 1.5;
        }

        #sec-page .sc-danger-label {
            margin: 0 0 0.25rem;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--sc-danger-text);
        }

        /* Lists (passkeys & trusted devices) */
        #sec-page .sc-list-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.875rem;
            padding: 0.95rem 1.25rem;
            border-top: 1px solid var(--sc-border);
            min-width: 0;
        }

        #sec-page .sc-list-row:first-child {
            border-top: none;
        }

        #sec-page .sc-list-lead {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            min-width: 0;
            flex: 1;
        }

        #sec-page .sc-item-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
            color: var(--sc-text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }

        #sec-page .sc-item-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem;
        }

        #sec-page .sc-item-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--sc-text);
            overflow-wrap: anywhere;
        }

        #sec-page .sc-pill-current {
            display: inline-flex;
            align-items: center;
            padding: 0.14rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 500;
            border: 1px solid var(--sc-accent-border);
            background-color: var(--sc-accent-soft);
            color: var(--sc-accent);
        }

        #sec-page .sc-item-meta {
            margin-top: 0.2rem;
            font-size: 0.78rem;
            color: var(--sc-muted);
            line-height: 1.5;
        }

        #sec-page .sc-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem 1.25rem;
            color: var(--sc-muted);
        }

        #sec-page .sc-empty-icon {
            width: 40px;
            height: 40px;
            border-radius: 9999px;
            border: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
            color: var(--sc-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.7rem;
        }

        #sec-page .sc-empty-title {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--sc-text);
        }

        #sec-page .sc-empty-desc {
            margin: 0.2rem 0 0;
            font-size: 0.8rem;
            color: var(--sc-muted);
            max-width: 340px;
        }

        #sec-page .sc-unsupported-box {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.85rem 1rem;
            border-radius: var(--sc-radius-sm);
            border: 1px solid var(--sc-border);
            background-color: var(--sc-surface);
            color: var(--sc-muted);
            font-size: 0.83rem;
            line-height: 1.55;
        }

        #sec-page .sc-unsupported-box svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Confirmation modal */
        #sec-page .sc-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1090;
            background-color: rgba(9, 9, 11, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        #sec-page .sc-modal-backdrop.d-none {
            display: none;
        }

        #sec-page .sc-modal {
            width: 100%;
            max-width: 420px;
            background-color: var(--sc-bg);
            border: 1px solid var(--sc-border);
            border-radius: var(--sc-radius);
            box-shadow: 0 20px 25px -5px rgba(9, 9, 11, 0.18), 0 8px 10px -6px rgba(9, 9, 11, 0.12);
            padding: 1.35rem;
        }

        #sec-page .sc-modal-head {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        #sec-page .sc-modal-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 9999px;
            border: 1px solid var(--sc-danger-border);
            background-color: var(--sc-danger-bg);
            color: var(--sc-danger-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #sec-page .sc-modal-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: var(--sc-text);
            line-height: 1.35;
        }

        #sec-page .sc-modal-desc {
            margin: 0.35rem 0 0;
            font-size: 0.84rem;
            line-height: 1.55;
            color: var(--sc-muted);
        }

        #sec-page .sc-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.55rem;
            margin-top: 1.35rem;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            #sec-page .sc-section {
                grid-template-columns: 1fr;
                gap: 0.9rem;
                padding: 1.25rem 0;
            }
        }

        @media (max-width: 767.98px) {
            #sec-page .sc-overview {
                grid-template-columns: 1fr;
            }

            #sec-page .sc-overview-item {
                border-right: none;
                border-bottom: 1px solid var(--sc-border);
                padding: 0.875rem 1rem;
            }

            #sec-page .sc-overview-item:last-child {
                border-bottom: none;
            }

            #sec-page .sc-setup-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }

            #sec-page .sc-recovery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            #sec-page .sc-title {
                font-size: 1.2rem;
            }

            #sec-page .sc-panel-body,
            #sec-page .sc-panel-head,
            #sec-page .sc-active-banner,
            #sec-page .sc-cancel-bar,
            #sec-page .sc-list-row {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            #sec-page .sc-list-row {
                flex-direction: column;
                align-items: stretch;
            }

            #sec-page .sc-list-row form,
            #sec-page .sc-list-row .sc-btn,
            #sec-page .sc-otp-row,
            #sec-page .sc-otp-row > div,
            #sec-page .sc-otp-input,
            #sec-page .sc-otp-row .sc-btn,
            #sec-page .sc-cancel-bar form,
            #sec-page .sc-cancel-bar .sc-btn,
            #sec-page .sc-panel-head form,
            #sec-page .sc-panel-head .sc-btn {
                width: 100%;
            }

            #sec-page .sc-btn {
                min-height: 40px;
            }

            #sec-page .sc-modal-actions {
                flex-direction: column-reverse;
            }

            #sec-page .sc-modal-actions .sc-btn {
                width: 100%;
            }
        }
    </style>

    {{-- Header --}}
    <header class="sc-page-header">
        <span class="sc-header-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </span>
        <div>
            <h1 class="sc-title">Keamanan Akun</h1>
            <p class="sc-subtitle">Kelola verifikasi dua faktor (Google Authenticator), login biometrik, dan perangkat terpercaya pada akun Anda.</p>
        </div>
    </header>

    {{-- Ringkasan Status Keamanan --}}
    <nav class="sc-overview" aria-label="Ringkasan status keamanan">
        <a href="#two-factor" class="sc-overview-item">
            <span class="sc-overview-icon {{ $isEnabled ? 'is-active' : '' }}" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/>
                    <path d="M12 18h.01"/>
                </svg>
            </span>
            <span class="sc-overview-body">
                <span class="sc-overview-label d-block">Autentikasi 2FA</span>
                <span class="sc-overview-value">
                    <span class="sc-dot {{ $isEnabled ? 'sc-dot-active' : '' }}"></span>
                    {{ $isEnabled ? 'Aktif' : 'Nonaktif' }}
                </span>
                <span class="sc-overview-meta d-block">
                    @if ($isEnabled)
                        Sisa {{ $remainingRecoveryCodes }} recovery code
                    @else
                        Google Authenticator
                    @endif
                </span>
            </span>
        </a>

        <a href="#biometrik" class="sc-overview-item">
            <span class="sc-overview-icon {{ $passkeyCount > 0 ? 'is-active' : '' }}" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/>
                    <path d="M14 13.12c0 2.38 0 6.38-1 8.88"/>
                    <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/>
                    <path d="M2 12a10 10 0 0 1 18-6"/>
                    <path d="M2 16h.01"/>
                    <path d="M21.8 16c.2-2 .131-5.354 0-6"/>
                    <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/>
                    <path d="M8.65 22c.21-.66.45-1.32.57-2"/>
                    <path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>
                </svg>
            </span>
            <span class="sc-overview-body">
                <span class="sc-overview-label d-block">Login Biometrik</span>
                <span class="sc-overview-value">
                    <span class="sc-dot {{ $passkeyCount > 0 ? 'sc-dot-active' : '' }}"></span>
                    {{ $passkeyCount > 0 ? $passkeyCount.' Passkey' : 'Belum Aktif' }}
                </span>
                <span class="sc-overview-meta d-block">WebAuthn / Passkey</span>
            </span>
        </a>

        <a href="#perangkat-terpercaya" class="sc-overview-item">
            <span class="sc-overview-icon {{ $trustedCount > 0 ? 'is-active' : '' }}" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="3" rx="2"/>
                    <path d="M8 21h8"/>
                    <path d="M12 17v4"/>
                </svg>
            </span>
            <span class="sc-overview-body">
                <span class="sc-overview-label d-block">Perangkat Terpercaya</span>
                <span class="sc-overview-value">
                    <span class="sc-dot {{ $trustedCount > 0 ? 'sc-dot-active' : '' }}"></span>
                    {{ $trustedCount }} Perangkat
                </span>
                <span class="sc-overview-meta d-block">Maks. 30 hari per sesi</span>
            </span>
        </a>
    </nav>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="sc-alert sc-alert-success" role="alert">
            <svg class="sc-alert-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
            <div class="sc-alert-content">{{ session('success') }}</div>
            <button type="button" class="sc-alert-close" data-sc-dismiss-alert aria-label="Tutup">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if (session('status'))
        <div class="sc-alert sc-alert-info" role="alert">
            <svg class="sc-alert-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4"/>
                <path d="M12 8h.01"/>
            </svg>
            <div class="sc-alert-content">{{ session('status') }}</div>
            <button type="button" class="sc-alert-close" data-sc-dismiss-alert aria-label="Tutup">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="sc-alert sc-alert-danger" role="alert">
            <svg class="sc-alert-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="m15 9-6 6"/><path d="m9 9 6 6"/>
            </svg>
            <div class="sc-alert-content">{{ session('error') }}</div>
            <button type="button" class="sc-alert-close" data-sc-dismiss-alert aria-label="Tutup">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="sc-alert sc-alert-danger" role="alert">
            <svg class="sc-alert-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>
            </svg>
            <div class="sc-alert-content">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Recovery codes ditampilkan HANYA SEKALI setelah aktivasi berhasil --}}
    @if (!empty($recoveryCodesOnce))
        <div class="sc-recovery-card" role="region" aria-label="Recovery codes">
            <div class="sc-recovery-head">
                <div class="sc-recovery-title-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--sc-success-text); flex-shrink: 0; margin-top: 1px;" aria-hidden="true">
                        <path d="M15.5 7.5 19 4"/>
                        <path d="m21 2-9.6 9.6"/>
                        <circle cx="7.5" cy="15.5" r="5.5"/>
                    </svg>
                    <div>
                        <h2 class="sc-recovery-title">Simpan Recovery Codes Anda</h2>
                        <p class="sc-recovery-desc">
                            Kode pemulihan ini hanya ditampilkan satu kali. Setiap kode hanya dapat dipakai sekali jika Anda kehilangan akses ke Google Authenticator.
                        </p>
                    </div>
                </div>
                <button type="button" class="sc-btn sc-btn-outline sc-btn-sm" id="sc-copy-recovery" data-codes="{{ implode("\n", $recoveryCodesOnce) }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                    </svg>
                    <span class="sc-copy-label">Salin Semua Kode</span>
                </button>
            </div>

            <div class="sc-recovery-grid">
                @foreach ($recoveryCodesOnce as $code)
                    <div class="sc-recovery-item">{{ $code }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Section 1: Two-Factor Authentication --}}
    <section id="two-factor" class="sc-section">
        <div class="sc-section-aside">
            <h2 class="sc-section-title">Two-Factor Authentication</h2>
            <p class="sc-section-desc">
                Lindungi akun Anda dengan kode verifikasi 6 digit dari Google Authenticator setiap kali login dari perangkat baru.
            </p>
            <div class="sc-status-inline {{ $isEnabled ? 'is-active' : '' }}">
                <span class="sc-dot {{ $isEnabled ? 'sc-dot-active' : '' }}"></span>
                {{ $isEnabled ? '2FA Aktif' : '2FA Nonaktif' }}
            </div>
            @if ($isEnabled)
                <div class="sc-status-detail">
                    Aktif sejak {{ $enabledAt?->format('d M Y H:i') }} WIB<br>
                    Sisa recovery code: <strong style="color: var(--sc-text);">{{ $remainingRecoveryCodes }}</strong>
                </div>
            @endif
        </div>

        <div class="sc-panel">
            @if (! $isEnabled && $pendingSetup === null)
                <div class="sc-panel-body">
                    <form action="{{ route('security.two-factor.begin') }}" method="POST" class="sc-form-stack">
                        @csrf
                        <div class="sc-field">
                            <label for="current_password" class="sc-label">Konfirmasi Password Saat Ini</label>
                            <div class="sc-input-wrap">
                                <input
                                    id="current_password"
                                    type="password"
                                    name="current_password"
                                    class="sc-input @error('current_password') is-invalid @enderror"
                                    placeholder="Masukkan password akun Anda"
                                    autocomplete="current-password"
                                    required
                                >
                                <button type="button" class="sc-pw-toggle" data-sc-toggle-pw="current_password" aria-label="Tampilkan password" aria-pressed="false">
                                    <svg class="sc-eye-show" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="sc-eye-hide d-none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                        <line x1="2" x2="22" y1="2" y2="22"/>
                                    </svg>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="sc-field-error">{{ $message }}</div>
                            @enderror
                            <div class="sc-help">Untuk keamanan, masukkan ulang password Anda sebelum membuat QR Code Google Authenticator.</div>
                        </div>
                        <button type="submit" class="sc-btn sc-btn-primary">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            Aktifkan 2FA
                        </button>
                    </form>
                </div>
            @elseif (! $isEnabled && $pendingSetup !== null)
                <div class="sc-panel-body">
                    <div class="sc-setup-grid">
                        <div class="sc-qr-wrap">
                            <div class="sc-qr-box" aria-label="QR Code Google Authenticator">
                                {!! $pendingSetup['qr_svg'] !!}
                            </div>
                            <span class="sc-qr-caption">Pindai dengan aplikasi</span>
                        </div>

                        <div style="min-width: 0;">
                            <p class="sc-steps-title">Langkah Aktivasi</p>
                            <ol class="sc-steps">
                                <li>Install atau Buka aplikasi Google Authenticator di ponsel Anda.</li>
                                <li>Pilih tambah akun lalu pindai QR Code di samping, atau masukkan kunci manual berikut.</li>
                                <li>Masukkan kode 6 digit yang muncul di aplikasi untuk mengaktifkan 2FA.</li>
                            </ol>

                            <div class="sc-field">
                                <div class="sc-label">Kunci Manual (hanya tampil selama aktivasi)</div>
                                <div class="sc-manual-row">
                                    <code class="sc-mono-box">{{ $pendingSetup['manual_key'] }}</code>
                                    <button type="button" class="sc-btn sc-btn-outline" id="sc-copy-manual" data-key="{{ str_replace(' ', '', $pendingSetup['manual_key']) }}">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                                            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                                        </svg>
                                        <span class="sc-copy-label">Salin Kunci</span>
                                    </button>
                                </div>
                            </div>

                            <form action="{{ route('security.two-factor.confirm') }}" method="POST">
                                @csrf
                                <label for="otp_code" class="sc-label">Kode 6 Digit Authenticator</label>
                                <div class="sc-otp-row">
                                    <div>
                                        <input
                                            id="otp_code"
                                            type="text"
                                            name="otp_code"
                                            class="sc-input sc-otp-input @error('otp_code') is-invalid @enderror"
                                            inputmode="numeric"
                                            autocomplete="one-time-code"
                                            maxlength="6"
                                            placeholder="000000"
                                            required
                                        >
                                    </div>
                                    <button type="submit" class="sc-btn sc-btn-primary">Verifikasi &amp; Aktifkan</button>
                                </div>
                                @error('otp_code')
                                    <div class="sc-field-error">{{ $message }}</div>
                                @enderror
                            </form>
                        </div>
                    </div>
                </div>

                <div class="sc-cancel-bar">
                    <p class="sc-cancel-note">Ingin menunda aktivasi? Anda dapat membatalkan sesi penyiapan ini kapan saja.</p>
                    <form action="{{ route('security.two-factor.cancel') }}" method="POST">
                        @csrf
                        <button type="submit" class="sc-btn sc-btn-outline sc-btn-sm">Batalkan Aktivasi</button>
                    </form>
                </div>
            @else
                <div class="sc-active-banner">
                    <span class="sc-active-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <div>
                        <p class="sc-active-title">Verifikasi dua langkah sedang aktif</p>
                        <p class="sc-active-meta">
                            Secret authenticator disimpan terenkripsi dan tidak ditampilkan kembali setelah aktivasi selesai. Sisa recovery code: <strong style="color: var(--sc-text);">{{ $remainingRecoveryCodes }}</strong>.
                        </p>
                    </div>
                </div>

                <div class="sc-panel-body">
                    <div class="sc-form-stack">
                        <p class="sc-danger-label">Nonaktifkan Two-Factor Authentication</p>
                        <p class="sc-help" style="margin-top: 0; margin-bottom: 1rem;">
                            Untuk menonaktifkan 2FA, masukkan password saat ini beserta kode 6 digit Google Authenticator atau salah satu recovery code.
                        </p>

                        <form
                            action="{{ route('security.two-factor.disable') }}"
                            method="POST"
                            data-sc-confirm-title="Nonaktifkan 2FA?"
                            data-sc-confirm-desc="Setelah dinonaktifkan, akun Anda hanya dilindungi oleh password (dan passkey jika terdaftar). Pastikan Anda memang ingin mematikan verifikasi dua langkah."
                            data-sc-confirm-btn="Ya, Nonaktifkan 2FA"
                        >
                            @csrf
                            <div class="sc-field">
                                <label for="disable_password" class="sc-label">Password Saat Ini</label>
                                <div class="sc-input-wrap">
                                    <input
                                        id="disable_password"
                                        type="password"
                                        name="disable_password"
                                        class="sc-input @error('disable_password') is-invalid @enderror"
                                        placeholder="Masukkan password akun Anda"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button type="button" class="sc-pw-toggle" data-sc-toggle-pw="disable_password" aria-label="Tampilkan password" aria-pressed="false">
                                        <svg class="sc-eye-show" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="sc-eye-hide d-none" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                            <line x1="2" x2="22" y1="2" y2="22"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('disable_password')
                                    <div class="sc-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="sc-field">
                                <label for="disable_code" class="sc-label">Kode Authenticator atau Recovery Code</label>
                                <input
                                    id="disable_code"
                                    type="text"
                                    name="disable_code"
                                    class="sc-input @error('disable_code') is-invalid @enderror"
                                    placeholder="Contoh: 123456 atau ABCD-EFGH"
                                    autocomplete="one-time-code"
                                    maxlength="32"
                                    required
                                >
                                @error('disable_code')
                                    <div class="sc-field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="sc-btn sc-btn-danger-outline">Nonaktifkan 2FA</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 2: Login Biometrik (WebAuthn / Passkeys) --}}
    <section id="biometrik" class="sc-section">
        <div class="sc-section-aside">
            <h2 class="sc-section-title">Login Biometrik</h2>
            <p class="sc-section-desc">
                Masuk lebih cepat menggunakan sensor sidik jari, pengenalan wajah, atau PIN/kunci layar perangkat melalui standar WebAuthn. Data biometrik mentah tidak pernah dikirim atau disimpan di server.
            </p>
            <div class="sc-status-inline {{ $passkeyCount > 0 ? 'is-active' : '' }}">
                <span class="sc-dot {{ $passkeyCount > 0 ? 'sc-dot-active' : '' }}"></span>
                {{ $passkeyCount > 0 ? $passkeyCount.' Passkey Aktif' : 'Belum Aktif' }}
            </div>
        </div>

        <div class="sc-panel">
            <div class="sc-panel-body">
                <div id="bio-feedback" class="sc-alert d-none" role="alert"></div>

                <div id="bio-register-wrap" class="d-none sc-form-stack">
                    <div class="sc-field">
                        <label for="bio-device-label" class="sc-label">Nama Perangkat (Opsional)</label>
                        <input
                            id="bio-device-label"
                            type="text"
                            class="sc-input"
                            maxlength="120"
                            placeholder="Contoh: HP Pribadi / Laptop Sekolah"
                        >
                        <div class="sc-help">
                            Perangkat ini mendukung autentikator lokal. Sistem mungkin meminta sidik jari, wajah, atau PIN/kunci layar perangkat Anda.
                        </div>
                    </div>
                    <button type="button" id="bio-register-btn" class="sc-btn sc-btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/>
                            <path d="M14 13.12c0 2.38 0 6.38-1 8.88"/>
                            <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/>
                            <path d="M2 12a10 10 0 0 1 18-6"/>
                            <path d="M2 16h.01"/>
                            <path d="M21.8 16c.2-2 .131-5.354 0-6"/>
                            <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/>
                            <path d="M8.65 22c.21-.66.45-1.32.57-2"/>
                            <path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>
                        </svg>
                        <span>Aktifkan Login Biometrik</span>
                    </button>
                </div>

                <div id="bio-unsupported" class="d-none">
                    <div class="sc-unsupported-box">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4"/>
                            <path d="M12 8h.01"/>
                        </svg>
                        <span>
                            Perangkat atau browser ini belum mendukung autentikator platform WebAuthn (atau koneksi bukan HTTPS/localhost). Anda tetap dapat masuk menggunakan password dan 2FA.
                        </span>
                    </div>
                </div>
            </div>

            @if ($passkeyCollection->isNotEmpty())
                <div class="sc-panel-divider">
                    <div class="sc-panel-head">
                        <h3 class="sc-panel-head-title">Passkey Terdaftar ({{ $passkeyCount }})</h3>
                    </div>
                    @foreach ($passkeyCollection as $pk)
                        <div class="sc-list-row">
                            <div class="sc-list-lead">
                                <span class="sc-item-icon" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M15.5 7.5 19 4"/>
                                        <path d="m21 2-9.6 9.6"/>
                                        <circle cx="7.5" cy="15.5" r="5.5"/>
                                    </svg>
                                </span>
                                <div style="min-width: 0;">
                                    <div class="sc-item-title">{{ $pk->device_label }}</div>
                                    <div class="sc-item-meta">
                                        Didaftarkan: {{ $pk->created_at?->format('d M Y H:i') ?? '-' }} WIB
                                        &middot;
                                        Terakhir dipakai: {{ $pk->last_used_at?->format('d M Y H:i') ?? 'Belum pernah' }}
                                    </div>
                                </div>
                            </div>
                            <form
                                action="{{ route('security.biometric.revoke', ['id' => $pk->id]) }}"
                                method="POST"
                                data-sc-confirm-title="Cabut Passkey?"
                                data-sc-confirm-desc="Passkey '{{ $pk->device_label }}' tidak akan bisa lagi digunakan untuk login biometrik ke akun Anda."
                                data-sc-confirm-btn="Ya, Cabut Passkey"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sc-btn sc-btn-danger-outline sc-btn-sm">Cabut Passkey</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Section 3: Perangkat Terpercaya --}}
    <section id="perangkat-terpercaya" class="sc-section">
        <div class="sc-section-aside">
            <h2 class="sc-section-title">Perangkat Terpercaya</h2>
            <p class="sc-section-desc">
                Perangkat yang Anda pilih untuk dipercaya dapat login tanpa memasukkan kode 2FA selama maksimal 30 hari.
            </p>
            <div class="sc-status-inline {{ $trustedCount > 0 ? 'is-active' : '' }}">
                <span class="sc-dot {{ $trustedCount > 0 ? 'sc-dot-active' : '' }}"></span>
                {{ $trustedCount }} perangkat aktif
            </div>
        </div>

        <div class="sc-panel">
            @if ($trustedDevices->isEmpty())
                <div class="sc-empty">
                    <span class="sc-empty-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="14" x="2" y="3" rx="2"/>
                            <path d="M8 21h8"/>
                            <path d="M12 17v4"/>
                        </svg>
                    </span>
                    <p class="sc-empty-title">Belum ada perangkat terpercaya</p>
                    <p class="sc-empty-desc">Saat Anda memilih "Percayai perangkat ini" ketika verifikasi 2FA, perangkat tersebut akan muncul di sini.</p>
                </div>
            @else
                <div class="sc-panel-head">
                    <h3 class="sc-panel-head-title">Daftar Perangkat Aktif ({{ $trustedCount }})</h3>
                    <form
                        action="{{ route('security.devices.revoke-all') }}"
                        method="POST"
                        data-sc-confirm-title="Cabut Semua Perangkat?"
                        data-sc-confirm-desc="Semua perangkat terpercaya akan dihapus. Anda perlu memasukkan kode 2FA kembali pada login berikutnya di seluruh perangkat."
                        data-sc-confirm-btn="Ya, Cabut Semua"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="sc-btn sc-btn-outline sc-btn-sm">Cabut Semua Perangkat</button>
                    </form>
                </div>

                @foreach ($trustedDevices as $device)
                    <div class="sc-list-row">
                        <div class="sc-list-lead">
                            <span class="sc-item-icon" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="14" x="2" y="3" rx="2"/>
                                    <path d="M8 21h8"/>
                                    <path d="M12 17v4"/>
                                </svg>
                            </span>
                            <div style="min-width: 0;">
                                <div class="sc-item-title-row">
                                    <span class="sc-item-title">{{ $device->device_label }}</span>
                                    @if ($currentDeviceId === (int) $device->id)
                                        <span class="sc-pill-current">Perangkat Ini</span>
                                    @endif
                                </div>
                                <div class="sc-item-meta">
                                    Terakhir dipakai: {{ $device->last_used_at?->format('d M Y H:i') ?? '-' }} WIB
                                    &middot;
                                    Berlaku hingga: {{ $device->expires_at?->format('d M Y H:i') ?? '-' }} WIB
                                </div>
                            </div>
                        </div>

                        <form
                            action="{{ route('security.devices.revoke', ['deviceId' => $device->id]) }}"
                            method="POST"
                            data-sc-confirm-title="Cabut Akses Perangkat?"
                            data-sc-confirm-desc="Perangkat '{{ $device->device_label }}' harus melakukan verifikasi 2FA kembali saat login berikutnya."
                            data-sc-confirm-btn="Ya, Cabut Akses"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sc-btn sc-btn-danger-outline sc-btn-sm">Cabut Akses</button>
                        </form>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    {{-- Modal Konfirmasi Aksi Destruktif --}}
    <div id="sc-confirm-modal" class="sc-modal-backdrop d-none" role="dialog" aria-modal="true" aria-labelledby="sc-confirm-title" aria-describedby="sc-confirm-desc">
        <div class="sc-modal">
            <div class="sc-modal-head">
                <span class="sc-modal-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                        <path d="M12 9v4"/>
                        <path d="M12 17h.01"/>
                    </svg>
                </span>
                <div>
                    <h3 id="sc-confirm-title" class="sc-modal-title">Konfirmasi Tindakan</h3>
                    <p id="sc-confirm-desc" class="sc-modal-desc">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                </div>
            </div>
            <div class="sc-modal-actions">
                <button type="button" id="sc-confirm-cancel" class="sc-btn sc-btn-outline">Batal</button>
                <button type="button" id="sc-confirm-ok" class="sc-btn sc-btn-danger-solid">Lanjutkan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/webauthn-auto-enroll.js') }}?v={{ filemtime(public_path('js/webauthn-auto-enroll.js')) }}"></script>
<script>
(function () {
    'use strict';

    // Dismiss custom alerts cleanly
    document.querySelectorAll('#sec-page [data-sc-dismiss-alert]').forEach(function (closeBtn) {
        closeBtn.addEventListener('click', function () {
            var alertEl = closeBtn.closest('.sc-alert');
            if (alertEl) alertEl.remove();
        });
    });

    // Numeric-only mask for 6-digit OTP input
    var otpInput = document.getElementById('otp_code');
    if (otpInput) {
        otpInput.addEventListener('input', function () {
            otpInput.value = otpInput.value.replace(/\D+/g, '').slice(0, 6);
        });
    }

    // Show/hide password toggle
    document.querySelectorAll('[data-sc-toggle-pw]').forEach(function (toggleBtn) {
        var targetId = toggleBtn.getAttribute('data-sc-toggle-pw');
        var input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        var eyeShow = toggleBtn.querySelector('.sc-eye-show');
        var eyeHide = toggleBtn.querySelector('.sc-eye-hide');

        toggleBtn.addEventListener('click', function () {
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            if (eyeShow) eyeShow.classList.toggle('d-none', isHidden);
            if (eyeHide) eyeHide.classList.toggle('d-none', !isHidden);
        });
    });

    // Copy helper with textarea fallback for non-clipboard contexts
    function copyTextFallback(text) {
        var temp = document.createElement('textarea');
        temp.value = text;
        temp.setAttribute('readonly', '');
        temp.style.position = 'fixed';
        temp.style.top = '-9999px';
        document.body.appendChild(temp);
        temp.select();
        var copied = false;
        try {
            copied = document.execCommand('copy');
        } catch (e) {
            copied = false;
        }
        document.body.removeChild(temp);
        return copied;
    }

    function bindCopy(btnId, attrName, doneLabel) {
        var btn = document.getElementById(btnId);
        if (!btn) return;
        var labelEl = btn.querySelector('.sc-copy-label') || btn;
        var original = labelEl.textContent;
        var timer = null;

        btn.addEventListener('click', function () {
            var value = btn.getAttribute(attrName) || '';
            if (!value) return;

            var onCopied = function () {
                labelEl.textContent = doneLabel;
                if (timer) clearTimeout(timer);
                timer = setTimeout(function () {
                    labelEl.textContent = original;
                }, 1600);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(value).then(onCopied).catch(function () {
                    if (copyTextFallback(value)) onCopied();
                });
            } else if (copyTextFallback(value)) {
                onCopied();
            }
        });
    }

    bindCopy('sc-copy-manual', 'data-key', 'Tersalin');
    bindCopy('sc-copy-recovery', 'data-codes', 'Kode Tersalin');

    // Accessible confirmation modal for destructive forms
    var confirmModal = document.getElementById('sc-confirm-modal');
    var confirmTitle = document.getElementById('sc-confirm-title');
    var confirmDesc = document.getElementById('sc-confirm-desc');
    var confirmOk = document.getElementById('sc-confirm-ok');
    var confirmCancel = document.getElementById('sc-confirm-cancel');
    var pendingForm = null;
    var lastFocused = null;

    function closeConfirmModal() {
        if (!confirmModal) return;
        confirmModal.classList.add('d-none');
        if (confirmOk) confirmOk.disabled = false;
        pendingForm = null;
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
        lastFocused = null;
    }

    if (confirmModal && confirmOk && confirmCancel) {
        document.querySelectorAll('form[data-sc-confirm-title]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return;
                }
                e.preventDefault();
                pendingForm = form;
                lastFocused = document.activeElement;
                if (confirmTitle) confirmTitle.textContent = form.getAttribute('data-sc-confirm-title') || 'Konfirmasi Tindakan';
                if (confirmDesc) confirmDesc.textContent = form.getAttribute('data-sc-confirm-desc') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                confirmOk.textContent = form.getAttribute('data-sc-confirm-btn') || 'Lanjutkan';
                confirmModal.classList.remove('d-none');
                confirmCancel.focus();
            });
        });

        confirmCancel.addEventListener('click', closeConfirmModal);

        confirmModal.addEventListener('click', function (e) {
            if (e.target === confirmModal) closeConfirmModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !confirmModal.classList.contains('d-none')) {
                closeConfirmModal();
            }
        });

        confirmOk.addEventListener('click', function () {
            if (!pendingForm) {
                closeConfirmModal();
                return;
            }
            var targetForm = pendingForm;
            confirmOk.disabled = true;
            confirmModal.classList.add('d-none');
            pendingForm = null;
            HTMLFormElement.prototype.submit.call(targetForm);
        });
    }

    // WebAuthn / Passkeys registration & localStorage sync
    var storageKey = 'webpkl_passkey_ids';
    var removedCredId = @json(session('removed_credential_id'));
    var registerWrap = document.getElementById('bio-register-wrap');
    var unsupportedWrap = document.getElementById('bio-unsupported');
    var registerBtn = document.getElementById('bio-register-btn');
    var labelInput = document.getElementById('bio-device-label');
    var feedbackEl = document.getElementById('bio-feedback');
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    function readPasskeyIds() {
        try {
            var parsed = JSON.parse(window.localStorage.getItem(storageKey) || '[]');
            return Array.isArray(parsed) ? parsed.filter(function (v) { return typeof v === 'string' && v.length > 0; }) : [];
        } catch (e) {
            return [];
        }
    }

    function writePasskeyIds(ids) {
        try {
            var unique = [];
            ids.forEach(function (v) {
                if (unique.indexOf(v) === -1) unique.push(v);
            });
            window.localStorage.setItem(storageKey, JSON.stringify(unique));
        } catch (e) {}
    }

    if (removedCredId) {
        writePasskeyIds(readPasskeyIds().filter(function (id) { return id !== removedCredId; }));
    }

    function showFeedback(type, msg) {
        if (!feedbackEl) return;
        feedbackEl.className = 'sc-alert sc-alert-' + type + ' mb-3';
        feedbackEl.textContent = msg;
    }

    function setRegisterBusy(isBusy, labelText) {
        if (!registerBtn) return;
        var btnLabel = registerBtn.querySelector('span');
        registerBtn.disabled = isBusy;
        if (btnLabel) {
            btnLabel.textContent = labelText;
        } else {
            registerBtn.textContent = labelText;
        }
    }

    var checkSupport = (window.WebAuthnAutoEnroll && typeof window.WebAuthnAutoEnroll.checkPlatformSupport === 'function')
        ? window.WebAuthnAutoEnroll.checkPlatformSupport
        : function () { return Promise.resolve(false); };

    checkSupport().then(function (supported) {
        if (supported) {
            if (registerWrap) registerWrap.classList.remove('d-none');
            if (unsupportedWrap) unsupportedWrap.classList.add('d-none');
        } else {
            if (registerWrap) registerWrap.classList.add('d-none');
            if (unsupportedWrap) unsupportedWrap.classList.remove('d-none');
        }
    });

    if (registerBtn) {
        var origBtnLabel = (function () {
            var span = registerBtn.querySelector('span');
            return span ? span.textContent : registerBtn.textContent;
        })();

        registerBtn.addEventListener('click', function () {
            if (!window.WebAuthnAutoEnroll) {
                showFeedback('danger', 'Modul aktivasi biometrik belum termuat. Silakan muat ulang halaman.');
                return;
            }

            if (feedbackEl) {
                feedbackEl.classList.add('d-none');
            }

            var didSucceed = false;
            setRegisterBusy(true, 'Menunggu autentikasi perangkat...');

            window.WebAuthnAutoEnroll.run({
                csrfToken: csrfToken,
                optionsUrl: '{{ route('security.biometric.options', [], false) }}',
                registerUrl: '{{ route('security.biometric.register', [], false) }}',
                diagnosticUrl: '{{ route('security.biometric.diagnostic', [], false) }}',
                flow: 'manual',
                showHelpDialog: true,
                getDeviceLabel: function () {
                    return labelInput ? labelInput.value : '';
                },
                onStatus: function (msg) {
                    setRegisterBusy(true, msg || 'Menunggu autentikasi perangkat...');
                },
                onSuccess: function (msg) {
                    didSucceed = true;
                    setRegisterBusy(true, 'Berhasil diaktifkan...');
                    showFeedback('success', msg || 'Login biometrik berhasil diaktifkan.');
                    window.setTimeout(function () { window.location.reload(); }, 900);
                },
                onError: function (msg, level) {
                    var alertType = level === 'warning' ? 'warning' : (level === 'info' ? 'info' : 'danger');
                    showFeedback(alertType, msg || 'Gagal mengaktifkan Login Biometrik.');
                },
                onFinally: function () {
                    if (!didSucceed) {
                        setRegisterBusy(false, origBtnLabel);
                    }
                }
            });
        });
    }
})();
</script>
@endpush
