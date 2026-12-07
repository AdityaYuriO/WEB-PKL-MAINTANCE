@php
    $photoUrl = $journal->foto ? asset($journal->foto) : null;
@endphp

<x-journal-detail-content :journal="$journal" :photo-url="$photoUrl" />
