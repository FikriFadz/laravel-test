<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController
{
    // Show all books
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    // Show form to create new book
    public function create()
    {
        return view('books.create');
    }

    // Store book
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required'
        ]);

        Book::create($request->all());
        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    // Show single book
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // Edit form
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required'
        ]);

        $book->update($request->all());
        return redirect()->route('books.index')->with('success', 'Book updated!');
    }

    // Delete
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted!');
    }
}
