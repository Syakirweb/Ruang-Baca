<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;



class BookController extends Controller
{
    public function userIndex()
    {
        $books = Book::all(); // ambil semua buku
        return view('books.user', compact('books'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'year' => 'required|digits:4',
        'cover' => 'required|file|max:2048'
    ]);

    $coverPath = null;
    if ($request->hasFile('cover')) {
        $coverPath = $request->file('cover')->store('covers', 'public');
    }

    Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'year' => $request->year,
        'cover' => $coverPath
    ]);

    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
}


    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        //
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
             $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|digits:4',
            'cover' => 'nullable|file|mimes:jpg,png,pdf|max:2048'
        ]);
        $coverPath = $book->cover;
        if($request->hasFile('cover')){
            if($coverPath){
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
        }
        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'cover' => $coverPath
        ]);
        
         return redirect()->route('books.index')->with("success", "buku berhasil diperbarui");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Produk berhasil dihapus');
    }
}
