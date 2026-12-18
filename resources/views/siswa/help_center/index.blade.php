@extends('layout.main')

@section('content')
<link rel="stylesheet" href="{{ asset('css/help-center-student.css') }}?v={{ filemtime(public_path('css/help-center-student.css')) }}">

@include('siswa.help_center._shell')
@endsection

@push('scripts')
<script src="{{ asset('js/help-center-link-renderer.js') }}?v={{ filemtime(public_path('js/help-center-link-renderer.js')) }}"></script>
<script src="{{ asset('js/help-center-media.js') }}?v={{ filemtime(public_path('js/help-center-media.js')) }}"></script>
<script src="{{ asset('js/help-center-student.js') }}?v={{ filemtime(public_path('js/help-center-student.js')) }}"></script>
@endpush
