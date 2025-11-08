@extends('layouts.app')

@section('title', 'Início')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🏠 Dashboard - Sistema Biblioteca</h2>
</div>

<!-- Estatísticas -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">📖 Livros</h5>
                <h2>{{ $stats['total_books'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">👤 Autores</h5>
                <h2>{{ $stats['total_authors'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">👥 Clientes</h5>
                <h2>{{ $stats['total_clients'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">📚 Empréstimos</h5>
                <h2>{{ $stats['total_emprestimos'] }}</h2>
                <small class="text-muted">{{ $stats['emprestimos_ativos'] }} ativos</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">🚀 Acesso rápido</h5>
                <p class="text-muted">Escolha uma área para gerenciar seus dados.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('books.index') }}" class="btn btn-primary">
                        <i class="fas fa-book"></i> Livros
                    </a>
                    <a href="{{ route('authors.index') }}" class="btn btn-primary">
                        <i class="fas fa-user"></i> Autores
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-primary">
                        <i class="fas fa-tags"></i> Categorias
                    </a>
                    <a href="{{ route('clients.index') }}" class="btn btn-primary">
                        <i class="fas fa-users"></i> Clientes
                    </a>
                    <a href="{{ route('emprestimos.index') }}" class="btn btn-primary">
                        <i class="fas fa-handshake"></i> Empréstimos
                    </a>
                    <a href="{{ route('categories.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Nova Categoria
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">Mais ferramentas</h5>
                    <p class="text-muted">Relatórios e visualizações estão a um clique de distância.</p>
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('charts.index') }}" class="btn btn-info">
                        <i class="fas fa-chart-pie"></i> Ver gráficos
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Gerar relatórios
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
