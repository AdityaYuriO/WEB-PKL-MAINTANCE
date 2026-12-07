@if ($paginator->hasPages())
    <style>
        .ui-pg-nav {
            display: inline-flex;
            align-items: center;
        }
        .ui-pg-list {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .ui-pg-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            font-variant-numeric: tabular-nums;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .ui-pg-btn-icon {
            width: 32px;
            padding: 0;
        }
        .ui-pg-btn svg {
            width: 14px;
            height: 14px;
            display: block;
            flex-shrink: 0;
        }
        a.ui-pg-btn:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            text-decoration: none;
        }
        a.ui-pg-btn:focus-visible {
            outline: 2px solid #93c5fd;
            outline-offset: 1px;
        }
        .ui-pg-btn.is-active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            cursor: default;
        }
        .ui-pg-btn.is-disabled {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #cbd5e1;
            cursor: not-allowed;
            pointer-events: none;
        }
        .ui-pg-dots {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 32px;
            color: #94a3b8;
            font-size: 12.5px;
            font-weight: 600;
            user-select: none;
        }
        @media (max-width: 575.98px) {
            .ui-pg-btn {
                min-width: 34px;
                height: 34px;
                font-size: 12.5px;
            }
            .ui-pg-btn-icon {
                width: 34px;
            }
            .ui-pg-dots {
                height: 34px;
            }
        }
    </style>

    <nav class="ui-pg-nav" aria-label="Navigasi halaman">
        <ul class="ui-pg-list">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="ui-pg-btn ui-pg-btn-icon is-disabled" aria-disabled="true" aria-label="Sebelumnya">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </span>
                </li>
            @else
                <li>
                    <a class="ui-pg-btn ui-pg-btn-icon"
                       href="{{ $paginator->previousPageUrl() }}"
                       rel="prev"
                       aria-label="Sebelumnya"
                       title="Halaman Sebelumnya">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li><span class="ui-pg-dots" aria-hidden="true">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="ui-pg-btn is-active" aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a class="ui-pg-btn" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a class="ui-pg-btn ui-pg-btn-icon"
                       href="{{ $paginator->nextPageUrl() }}"
                       rel="next"
                       aria-label="Berikutnya"
                       title="Halaman Berikutnya">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                </li>
            @else
                <li>
                    <span class="ui-pg-btn ui-pg-btn-icon is-disabled" aria-disabled="true" aria-label="Berikutnya">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
