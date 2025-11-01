@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="contact">
        <h2>Kontak Saya</h2>
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <label for="name">Nama:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Pesan:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>
    </section>
@endsection