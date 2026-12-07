@php
    $photoUrl = $journal->foto ? asset('storage/' . $journal->foto) : null;
@endphp

<x-journal-detail-content :journal="$journal" :photo-url="$photoUrl" />
