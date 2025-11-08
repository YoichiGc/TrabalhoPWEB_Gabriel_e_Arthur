@extends('layouts.app')

@section('title', 'Gráficos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>📊 Painel de Gráficos</h2>
        <p class="text-muted mb-0">Visualize rapidamente os indicadores principais da biblioteca.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar ao início
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Livros</h6>
                <h3 class="fw-bold mb-0">{{ $stats['total_books'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Autores</h6>
                <h3 class="fw-bold mb-0">{{ $stats['total_authors'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Clientes</h6>
                <h3 class="fw-bold mb-0">{{ $stats['total_clients'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Empréstimos Ativos</h6>
                <h3 class="fw-bold mb-0">{{ $stats['emprestimos_ativos'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Livros por Categoria</h5>
                {!! $categoriaChart->container() !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Empréstimos por Status</h5>
                {!! $emprestimoChart->container() !!}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{!! $categoriaChart->script() !!}
{!! $emprestimoChart->script() !!}
@endpush

