<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    
   
    public function index(Request $request)
    {
        $query = Book::with(['author', 'category']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $searchType = $request->get('search_type', 'title');
            
            switch ($searchType) {
                case 'title':
                    $query->where('title', 'like', "%{$search}%");
                    break;
                case 'isbn':
                    $query->where('isbn', 'like', "%{$search}%");
                    break;
                case 'author':
                    $query->whereHas('author', function($authorQuery) use ($search) {
                        $authorQuery->where('name', 'like', "%{$search}%");
                    });
                    break;
                case 'category':
                    $query->whereHas('category', function($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
                    break;
                case 'publication_year':
                    $query->where('publication_year', 'like', "%{$search}%");
                    break;
                case 'description':
                    $query->where('description', 'like', "%{$search}%");
                    break;
            }
        }
        
        $books = $query->get();
        
        return view('books.list', ['books' => $books]);
    }



    public function create()
    {
        $authors = Author::all();
        $categories = Category::all();
        
        return view('books.form', ['authors' => $authors, 'categories' => $categories]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'pages' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')
            ->with('success', 'Livro criado com sucesso!');
    }

   
    public function show(Book $book)
    {
        $book->load(['author', 'category']);
        
        return view('books.show', ['book' => $book]);
    }

 
    public function edit(Book $book)
    {
        $authors = Author::all();
        $categories = Category::all();
        
        return view('books.form', ['book' => $book, 'authors' => $authors, 'categories' => $categories]);
    }

    
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'pages' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Remove imagem antiga se existir
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Livro atualizado com sucesso!');
    }

   
    public function destroy(Book $book)
    {
        // Remove imagem se existir
        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Livro excluído com sucesso!');
    }
}