@extends('layouts.app') 

@section('title', 'Detalhes do Cliente') 

@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>👥 Detalhes do Cliente</h2>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary"> 
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                @if($client->photo)
                    <img src="{{ asset('storage/' . $client->photo) }}" alt="{{ $client->name }}" 
                         class="rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                @else
                    <img src="{{ asset('images/default-client.png') }}" alt="Sem foto" 
                         class="rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/200'">
                @endif
                <h4>{{ $client->name }}</h4>
                <p class="text-muted">{{ $client->email }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>Informações</h5>
                <p><strong>Telefone:</strong> {{ $client->phone ?? 'Não informado' }}</p>
                <p><strong>Endereço:</strong> {{ $client->address ?? 'Não informado' }}</p>
                <p><strong>Total de Empréstimos:</strong> {{ $client->emprestimos_count }}</p>
            </div>
        </div>

        @if($client->emprestimos->count() > 0)
            <div class="card mt-3">
                <div class="card-body">
                    <h5>Empréstimos</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Status</th>
                                    <th>Livros</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client->emprestimos as $emprestimo)
                                <tr>
                                    <td>{{ $emprestimo->data_emprestimo->format('d/m/Y') }}</td>
                                    <td>
                                        @if($emprestimo->status == 'ativo')
                                            <span class="badge bg-success">Ativo</span>
                                        @elseif($emprestimo->status == 'devolvido')
                                            <span class="badge bg-info">Devolvido</span>
                                        @else
                                            <span class="badge bg-danger">Atrasado</span>
                                        @endif
                                    </td>
                                    <td>{{ $emprestimo->books->count() }} livros</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

