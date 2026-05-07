<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $categories_list = ["Novel", "Technology", "Self Help", "Computer Science"];

        $filter = $request->get('filter', 'All');

        $query = Book::query();

        if ($filter != 'All') {
            $query->where('category', $filter);
        }

        $books = $query->latest()->get();

        return view('admin.books.index', compact('books', 'categories_list', 'filter'));
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'isbn' => 'required|string|unique:books,isbn',
        'quantity' => 'required|integer|min:1',
    ]);

    DB::table('books')->insert([
        'title' => $request->title,
        'author' => $request->author,
        'category' => $request->category,
        'isbn' => $request->isbn,
        'quantity' => $request->quantity,
    ]);

    return redirect()->route('admin.dashboard'); 
}

public function edit($id)
{
    $book = Book::find($id);
    $categories_list = ["Novel", "Technology", "Self Help", "Computer Science"];

    return view('admin.books.edit', compact('book', 'categories_list'));
}

public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'isbn' => 'required|string|unique:books,isbn,' . $id,
        'quantity' => 'required|integer|min:1',
    ]);

    DB::table('books')->where('id', $id)->update([
        'title' => $request->title,
        'author' => $request->author,
        'category' => $request->category,
        'isbn' => $request->isbn,
        'quantity' => $request->quantity,
    ]);

    return redirect()->route('books.index');
}

public function destroy($id)
{
    DB::table('books')->where('id', $id)->delete();

    return redirect()->route('admin.dashboard'); 
}

public function search(Request $request)
{
    $search_term = $request->query('search');

    $books = collect();

    if ($search_term) {
        $books = Book::where('title', 'like', "%{$search_term}%")
            ->orWhere('author', 'like', "%{$search_term}%")
            ->orderBy('title', 'asc')
            ->get();
    }

    return view('member.search_books.index', [
        'books' => $books,
        'search_term' => $search_term
    ]);
}

public function searchBooks(Request $request)
{
    $search = $request->search;

    $books = DB::table('books')
        ->when($search, function ($query) use ($search) {
            return $query->where('title', 'like', "%{$search}%")
                         ->orWhere('author', 'like', "%{$search}%");
        })
        ->get();

    return view('member.search_books.index', compact('books'));
}
}