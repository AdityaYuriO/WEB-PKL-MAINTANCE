@php
    $annPopupPayload = !empty($visibleAnnouncements['popups'])
        ? $visibleAnnouncements['popups']
            ->filter(static fn ($item): bool => !empty($item->image_path))
            ->map(static function ($item): array {
                return [
                    'id' => (int) $item->id,
                    'image_url' => route('announcements.media', ['announcement' => $item->id], false),
                    'dismiss_url' => route('announcements.dismiss', ['announcement' => $item->id], false),
                ];
            })
            ->values()
            ->all()
        : [];
@endphp

@if ($annPopupPayload !== [])
    <div id="ann-popup-backdrop"
         class="ann-popup-backdrop"
         role="dialog"
         aria-modal="true"
         aria-hidden="true">
        <div id="ann-popup-poster-wrap" class="ann-popup-poster-wrap">
            <button type="button"
                    class="ann-popup-close-x"
                    data-ann-popup-close
                    aria-label="Tutup">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <img id="ann-popup-img" class="ann-popup-poster-img" src="" alt="">
        </div>
    </div>

    <script type="application/json" id="ann-popups-bootstrap">@json($annPopupPayload)</script>
@endif
