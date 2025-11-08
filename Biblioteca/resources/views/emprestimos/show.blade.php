@extends('layouts.app') 

@section('title', 'Detalhes do Empréstimo') 

@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📚 Detalhes do Empréstimo #{{ $emprestimo->id }}</h2>
    <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary"> 
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Informações do Empréstimo</h5>
                <p><strong>Cliente:</strong> {{ $emprestimo->client->name }}</p>
                <p><strong>Email:</strong> {{ $emprestimo->client->email }}</p>
                <p><strong>Data do Empréstimo:</strong> {{ $emprestimo->data_emprestimo->format('d/m/Y') }}</p>
                <p><strong>Data Prevista Devolução:</strong> {{ $emprestimo->data_prevista_devolucao->format('d/m/Y') }}</p>
                <p><strong>Data de Devolução:</strong> {{ $emprestimo->data_devolucao ? $emprestimo->data_devolucao->format('d/m/Y') : 'Não devolvido' }}</p>
                <p><strong>Status:</strong> 
                    @if($emprestimo->status == 'ativo')
                        <span class="badge bg-success">Ativo</span>
                    @elseif($emprestimo->status == 'devolvido')
                        <span class="badge bg-info">Devolvido</span>
                    @else
                        <span class="badge bg-danger">Atrasado</span>
                    @endif
                </p>
                @if($emprestimo->observacoes)
                    <p><strong>Observações:</strong> {{ $emprestimo->observacoes }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Livros Emprestados ({{ $emprestimo->books->count() }})</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>ISBN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($emprestimo->books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author->name }}</td>
                                <td>{{ $book->isbn }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

