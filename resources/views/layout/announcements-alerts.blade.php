@if (!empty($visibleAnnouncements['alerts']) && $visibleAnnouncements['alerts']->isNotEmpty())
    <div id="ann-alert-stack" class="container-xxl ann-alert-stack" role="region" aria-label="Pengumuman penting">
        @foreach ($visibleAnnouncements['alerts'] as $alertItem)
            <div class="ann-alert-banner" data-ann-alert-item="{{ $alertItem->id }}" role="status">
                @if ($alertItem->image_path)
                    <img src="{{ $alertItem->imageUrl() }}"
                         alt="{{ $alertItem->title }}"
                         class="ann-alert-thumb">
                @else
                    <span class="ann-alert-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </span>
                @endif

                <div class="ann-alert-body">
                    <p class="ann-alert-title">{{ $alertItem->title }}</p>
                    <p class="ann-alert-desc">{{ $alertItem->description }}</p>
                </div>

                <button type="button"
                        class="ann-alert-close"
                        data-ann-alert-dismiss
                        data-dismiss-url="{{ route('announcements.dismiss', ['announcement' => $alertItem->id], false) }}"
                        aria-label="Tutup pengumuman {{ $alertItem->title }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        @endforeach
    </div>
@endif
