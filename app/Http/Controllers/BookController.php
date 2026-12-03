<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    private function rules(?Book $book = null): array
    {
        return [
            'isbn' => ['required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category' => ['required', Rule::in(Book::CATEGORIES)],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'between:1900,2026'],
            'copies' => ['required', 'integer', 'min:0'],
            'shelf' => ['nullable', 'string', 'max:20'],
        ];
    }

        private array $messages = [
        'year.between' => 'Must be 1900 to 2026.',
        'year.between.numeric' => 'Must be 1900 to 2026.',
        'year.integer' => 'Must be 1900 to 2026.',
    ];

    public function index(Request $r)
    {
        $books = Book::query()
            ->when($r->q, fn ($q) => $q->where(fn ($w) =>
                $w->where('title', 'like', "%{$r->q}%")
                  ->orWhere('author', 'like', "%{$r->q}%")))
            ->when($r->category, fn ($q) => $q->where('category', $r->category))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $total = Book::count();

        return view('books.index', compact('books', 'total'));
    }

    public function create()
    {
        return view('books.form', ['book' => new Book(['copies' => 1])]);
    }

    public function store(Request $r)
    {
        $book = Book::create($r->validate($this->rules(), $this->messages));

        return redirect()->route('books.index')->with('success', "Book \"{$book->title}\" created");
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.form', compact('book'));
    }

    public function update(Request $r, Book $book)
    {
        $book->update($r->validate($this->rules($book), $this->messages));

        return redirect()->route('books.index')->with('success', "Book \"{$book->title}\" updated");
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', "Book \"{$book->title}\" deleted");
    }
}