@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Buku</h1>
    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label>Penulis Buku</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="year" class="form-control" value="{{ $book->year }}" required>
        </div>

        <div class="mb-3">
            <label>Cover Buku</label>
            <input type="file" name="cover" class="form-control" value="{{ $book->cover }}">
            @if($book->cover)
                <p>File lama: 
                    <a href="{{ asset('storage/' . $book->cover) }}" target="_blank">{{ $book->cover }}</a>
                </p>
            @endif
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
