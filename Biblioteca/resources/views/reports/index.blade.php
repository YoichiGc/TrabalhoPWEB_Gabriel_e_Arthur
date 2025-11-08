@extends('layouts.app')

@section('title', 'Relatórios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>📄 Central de Relatórios</h2>
        <p class="text-muted mb-0">Baixe relatórios em PDF com um clique.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar ao início
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">Relatório de Livros</h5>
                    <p class="text-muted mb-4">Lista completa dos livros cadastrados, incluindo autor, categoria, ano e páginas.</p>
                    <span class="badge bg-info">{{ $booksCount }} livros cadastrados</span>
                </div>
                <a href="{{ route('reports.books') }}" target="_blank" class="btn btn-danger mt-4">
                    <i class="fas fa-file-pdf"></i> Baixar PDF
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">Relatório de Empréstimos</h5>
                    <p class="text-muted mb-4">Visão geral dos empréstimos, com informações de clientes, livros e status.</p>
                    <span class="badge bg-info">{{ $emprestimosCount }} empréstimos registrados</span>
                </div>
                <a href="{{ route('reports.emprestimos') }}" target="_blank" class="btn btn-danger mt-4">
                    <i class="fas fa-file-pdf"></i> Baixar PDF
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-md-6">
        <div class="alert alert-info mb-0">
            <strong>Dica:</strong> use os filtros nas telas de livros e empréstimos para manter os dados sempre atualizados antes de gerar os relatórios.
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Resumo rápido</h6>
                <p class="mb-1">Autores cadastrados: <strong>{{ $authorsCount }}</strong></p>
                <p class="mb-0">Clientes cadastrados: <strong>{{ $clientsCount }}</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection

