<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Client;
use App\Models\Book;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Emprestimo::with(['client', 'books']);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $searchType = $request->get('search_type', 'client');
            
            switch ($searchType) {
                case 'client':
                    $query->whereHas('client', function($clientQuery) use ($search) {
                        $clientQuery->where('name', 'like', "%{$search}%");
                    });
                    break;
                case 'status':
                    $query->where('status', 'like', "%{$search}%");
                    break;
                case 'data_emprestimo':
                    $query->where('data_emprestimo', 'like', "%{$search}%");
                    break;
            }
        }
        
        $emprestimos = $query->get();
        
        return view('emprestimos.list', ['emprestimos' => $emprestimos]);
    }

    public function create()
    {
        $clients = Client::all();
        $books = Book::all();
        
        return view('emprestimos.form', ['clients' => $clients, 'books' => $books]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'data_emprestimo' => 'required|date',
            'data_prevista_devolucao' => 'required|date|after:data_emprestimo',
            'data_devolucao' => 'nullable|date',
            'status' => 'required|in:ativo,devolvido,atrasado',
            'observacoes' => 'nullable|string',
            'books' => 'required|array|min:1',
            'books.*' => 'exists:books,id'
        ]);

        $emprestimo = Emprestimo::create($request->only([
            'client_id',
            'data_emprestimo',
            'data_devolucao',
            'data_prevista_devolucao',
            'status',
            'observacoes'
        ]));

        $emprestimo->books()->attach($request->books);

        return redirect()->route('emprestimos.index')
            ->with('success', 'Empréstimo criado com sucesso!');
    }

    public function show(Emprestimo $emprestimo)
    {
        $emprestimo->load(['client', 'books.author', 'books.category']);
        
        return view('emprestimos.show', ['emprestimo' => $emprestimo]);
    }

    public function edit(Emprestimo $emprestimo)
    {
        $clients = Client::all();
        $books = Book::all();
        $emprestimo->load('books');
        
        return view('emprestimos.form', [
            'emprestimo' => $emprestimo, 
            'clients' => $clients, 
            'books' => $books
        ]);
    }

    public function update(Request $request, Emprestimo $emprestimo)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'data_emprestimo' => 'required|date',
            'data_prevista_devolucao' => 'required|date|after:data_emprestimo',
            'data_devolucao' => 'nullable|date',
            'status' => 'required|in:ativo,devolvido,atrasado',
            'observacoes' => 'nullable|string',
            'books' => 'required|array|min:1',
            'books.*' => 'exists:books,id'
        ]);

        $emprestimo->update($request->only([
            'client_id',
            'data_emprestimo',
            'data_devolucao',
            'data_prevista_devolucao',
            'status',
            'observacoes'
        ]));

        $emprestimo->books()->sync($request->books);

        return redirect()->route('emprestimos.index')
            ->with('success', 'Empréstimo atualizado com sucesso!');
    }

    public function destroy(Emprestimo $emprestimo)
    {
        $emprestimo->books()->detach();
        $emprestimo->delete();

        return redirect()->route('emprestimos.index')
            ->with('success', 'Empréstimo excluído com sucesso!');
    }
}

