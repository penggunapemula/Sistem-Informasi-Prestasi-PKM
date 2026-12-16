@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="pub-hero">
    <span class="badge badge-gold">UNIVERSITAS UDAYANA</span>
    <h1>Satu pintu layanan kemahasiswaan.</h1>
    <p>Ajukan layanan administrasi, pantau informasi kemahasiswaan, serta akses layanan akademik dalam satu platform yang praktis dan terintegrasi.</p>
    <div class="row">
        <a class="btn btn-gold" href="{{ route('login') }}">Masuk ke aplikasi</a>
    </div>
</section>
<div class="pub-features">
    <div class="pub-feature"><x-icon name="mail" /><h3>Layanan Administrasi</h3><p>Akses informasi dan layanan administrasi kemahasiswaan melalui satu pintu.</p></div>
    <div class="pub-feature"><x-icon name="shield" /><h3>Layanan Terintegrasi</h3><p>Informasi layanan disusun agar lebih mudah diakses oleh civitas akademika.</p></div>
    <div class="pub-feature"><x-icon name="trophy" /><h3>Informasi Prestasi</h3><p>Temukan informasi terkait pencapaian dan kegiatan prestasi mahasiswa.</p></div>
    <div class="pub-feature"><x-icon name="graduation" /><h3>Program Kemahasiswaan</h3><p>Dapatkan informasi program dan aktivitas kemahasiswaan Universitas Udayana.</p></div>
</div>
@endsection
