@extends('layout.main')

@section('content')
<link rel="stylesheet" href="{{ asset('css/help-center-student.css') }}?v={{ filemtime(public_path('css/help-center-student.css')) }}">

@include('siswa.help_center._shell')
@endsection

@push('scripts')
<script src="{{ asset('js/help-center-student.js') }}?v={{ filemtime(public_path('js/help-center-student.js')) }}"></script>
@endpush
