@extends('layouts.app')
@section('title', $announcement->exists ? 'Ubah Pengumuman' : 'Pengumuman Baru')
@section('page', 'admin-announcement-form')
@section('breadcrumb')<x-breadcrumb :items="['Pengumuman' => route('admin.announcements.index'), ($announcement->exists ? 'Ubah' : 'Baru') => null]" />@endsection
@section('content')
<x-page-header :title="$announcement->exists ? 'Ubah Pengumuman' : 'Pengumuman Baru'" />
<form method="POST" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="card card-pad" style="max-width:44rem">
    @csrf @if ($announcement->exists) @method('PUT') @endif
    <x-field label="Judul" name="title" :value="$announcement->title" required />
    <x-field label="Isi pengumuman" name="body" type="textarea" :value="$announcement->body" required />
    <div class="grid-2"><x-select label="Kategori" name="category" :options="$categories" :selected="$announcement->category" required /><x-field label="Berakhir pada (opsional)" name="expires_at" type="date" :value="$announcement->expires_at?->toDateString()" /></div>
    <label class="check" style="margin-bottom:1rem"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published))> Tayangkan sekarang</label>
    <div class="row" style="justify-content:flex-end"><a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary">Simpan</button></div>
</form>
@endsection
