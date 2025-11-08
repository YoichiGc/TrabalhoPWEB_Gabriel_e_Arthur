<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Client;
use App\Models\Emprestimo;
use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class HomeController extends Controller
{
    public function index()
    {
        $stats = $this->getStats();

        return view('home', compact('stats'));
    }

    public function charts()
    {
        $stats = $this->getStats();
        $charts = $this->buildCharts();

        return view('charts.index', array_merge($charts, compact('stats')));
    }

    private function getStats(): array
    {
        $emprestimosAtivos = Emprestimo::where('status', 'ativo')->count();

        return [
            'total_books' => Book::count(),
            'total_authors' => Author::count(),
            'total_clients' => Client::count(),
            'total_emprestimos' => Emprestimo::count(),
            'emprestimos_ativos' => $emprestimosAtivos,
        ];
    }

    private function buildCharts(): array
    {
        $categories = Category::withCount('books')->get();

        $categoriaChart = (new LarapexChart)
            ->setType('pie')
            ->setTitle('Livros por Categoria')
            ->setLabels($categories->pluck('name')->toArray())
            ->setDataset($categories->pluck('books_count')->toArray());

        $emprestimosAtivos = Emprestimo::where('status', 'ativo')->count();
        $emprestimosDevolvidos = Emprestimo::where('status', 'devolvido')->count();
        $emprestimosAtrasados = Emprestimo::where('status', 'atrasado')->count();

        $emprestimoChart = (new LarapexChart)
            ->setType('bar')
            ->setTitle('Empréstimos por Status')
            ->setLabels(['Ativos', 'Devolvidos', 'Atrasados'])
            ->setDataset([
                $emprestimosAtivos,
                $emprestimosDevolvidos,
                $emprestimosAtrasados
            ])
            ->setColors(['#28a745', '#17a2b8', '#dc3545']);

        return [
            'categoriaChart' => $categoriaChart,
            'emprestimoChart' => $emprestimoChart,
        ];
    }
}