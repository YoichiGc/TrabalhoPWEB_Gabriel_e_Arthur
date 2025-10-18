<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Category::withCount('books');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $searchType = $request->get('search_type', 'name');
            
            switch ($searchType) {
                case 'name':
                    $query->where('name', 'like', "%{$search}%");
                    break;
                case 'description':
                    $query->where('description', 'like', "%{$search}%");
                    break;
            }
        }
        
        $categories = $query->get();
        
        return view('categories.list', ['categories' => $categories]);
    }

   
    public function create()
    {
        return view('categories.form');
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    
    public function show(Category $category)
    {
        $category->load('books.author');
        
        return view('categories.show', ['category' => $category]);
    }

  
    public function edit(Category $category)
    {
        return view('categories.form', ['category' => $category]);
    }

 
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }


    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Categoria excluída com sucesso!');
    }
}