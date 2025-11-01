@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <h1>Selamat Datang di Portofolio Saya</h1>
        <p>Saya adalah seorang programmer backend dan full-stack developer yang mahir dalam JavaScript, PHP, dan Laravel.</p>
        <a href="{{ route('portfolio') }}" class="button">Lihat Portofolio</a>
    </section>
@endsection