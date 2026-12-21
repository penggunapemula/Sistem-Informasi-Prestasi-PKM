@extends('layouts.app')
@section('title', 'Surat Masuk')
@section('page', 'surat-prodi')
@push('head') @vite(['resources/css/pages/dashboard.css', 'resources/css/pages/surat-index.css', 'resources/css/pages/prodi.css']) @endpush
@section('content')
@include('modules.surat.staff._index')
@endsection
