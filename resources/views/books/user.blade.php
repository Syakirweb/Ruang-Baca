@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center fw-bold">📚 Daftar Buku Ruang Baca</h1>

    @if($books->isEmpty())
        <div class="alert alert-info text-center shadow-sm">
            Belum ada buku yang tersedia. ✨
        </div>
    @else
        <div class="row">
            @foreach($books as $book)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm book-card">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" 
                                 class="card-img-top" 
                                 alt="{{ $book->title }}">
                        @else
                            <img src="https://via.placeholder.com/300x400?text=No+Cover" 
                                 class="card-img-top" 
                                 alt="default cover">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-semibold">{{ $book->title }}</h5>
                            <p class="card-text mb-1"><i class="bi bi-person-fill"></i> {{ $book->author }}</p>
                            <p class="card-text text-muted"><i class="bi bi-calendar3"></i> {{ $book->year }}</p>
                            <div class="mt-auto">
                                <button class="btn btn-outline-primary w-100 btn-sm">
                                    <i class="bi bi-book"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .book-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
        animation: fadeInUp 0.6s ease;
    }
    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .book-card img {
        height: 250px;
        object-fit: cover;
    }

    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
@endsection
