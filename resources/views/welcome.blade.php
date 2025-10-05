@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1>📖 Selamat Datang di Perpustakaan Digital</h1>
    <p class="lead">Silakan login untuk mengelola data buku.</p>
    @guest
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-success">Register</a>
    @endguest
    @auth
        <a href="{{ route('books.index') }}" class="btn btn-primary">Kelola Buku</a>
    @endauth
</div>
@endsection