<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{

    public function index(Request $request)
    {
        $query = Author::withCount('books');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $searchType = $request->get('search_type', 'name');
            
            switch ($searchType) {
                case 'name':
                    $query->where('name', 'like', "%{$search}%");
                    break;
                case 'nationality':
                    $query->where('nationality', 'like', "%{$search}%");
                    break;

            }
        }
        
        $authors = $query->get();

        
        return view('authors.list', ['authors' => $authors]);
    }

    public function create()
    {
        return view('authors.form');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'biography' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        Author::create($data);

        return redirect()->route('authors.index')
            ->with('success', 'Autor criado com sucesso!');
    }


    public function show(Author $author)
    {

    }

 
    public function edit(Author $author)
    {
        return view('authors.form', ['author' => $author]);
    }

   
    public function update(Request $request, Author $author)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'biography' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Remove foto antiga se existir
            if ($author->photo) {
                Storage::disk('public')->delete($author->photo);
            }
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        $author->update($data);

        return redirect()->route('authors.index')
            ->with('success', 'Autor atualizado com sucesso!');
    }

   
    public function destroy(Author $author)
    {
        // Remove foto se existir
        if ($author->photo) {
            Storage::disk('public')->delete($author->photo);
        }

        $author->delete();

        return redirect()->route('authors.index')
            ->with('success', 'Autor excluído com sucesso!');
    }
}