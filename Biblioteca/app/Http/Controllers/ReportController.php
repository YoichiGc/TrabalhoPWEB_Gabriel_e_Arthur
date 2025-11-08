<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Emprestimo;
use App\Models\Author;
use App\Models\Client;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'booksCount' => Book::count(),
            'emprestimosCount' => Emprestimo::count(),
            'authorsCount' => Author::count(),
            'clientsCount' => Client::count(),
        ]);
    }

    public function books()
    {
        $books = Book::with(['author', 'category'])->get();
        
        $pdf = PDF::loadView('reports.books', compact('books'));
        return $pdf->download('relatorio_livros.pdf');
    }

    public function emprestimos()
    {
        $emprestimos = Emprestimo::with(['client', 'books'])->get();
        
        $pdf = PDF::loadView('reports.emprestimos', compact('emprestimos'));
        return $pdf->download('relatorio_emprestimos.pdf');
    }
}

