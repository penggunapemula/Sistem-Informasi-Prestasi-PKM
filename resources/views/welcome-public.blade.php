@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="pub-hero">
    <h1>Satu pintu layanan kemahasiswaan.</h1>
    <p>Kelola prestasi dan PKM, jadwalkan bimbingan, serta berkonsultasi dengan dosen pembimbing — dalam satu aplikasi Universitas Udayana.</p>
    <div class="row"><a class="btn btn-light" href="{{ config('simak.mode') === 'simak' ? config('simak.portal_url') : route('login') }}">{{ config('simak.mode') === 'simak' ? 'Buka lewat SIMAK-NG' : 'Masuk ke aplikasi' }}</a><a class="btn btn-glass" href="{{ route('prestasi.public.index') }}">Lihat galeri prestasi</a></div>
</section>
<div class="pub-features">
    <div class="pub-feature"><x-icon name="trophy" /><h3>Pengajuan Prestasi</h3><p>Unggah bukti prestasi, lalu pantau verifikasi dosen pembimbing dan admin.</p></div>
    <div class="pub-feature"><x-icon name="flask" /><h3>Program PKM</h3><p>Bentuk tim, pilih dosen sesuai skema dan fakultas, lalu ajukan proposal.</p></div>
    <div class="pub-feature"><x-icon name="calendar" /><h3>Jadwal Bimbingan</h3><p>Ajukan jadwal bimbingan dan simpan catatan hasilnya dalam logbook.</p></div>
    <a class="pub-feature" href="{{ route('prestasi.public.index') }}"><x-icon name="image" /><h3>Galeri Prestasi</h3><p>Prestasi mahasiswa yang telah diverifikasi dan dipublikasikan.</p></a>
</div>
@endsection
