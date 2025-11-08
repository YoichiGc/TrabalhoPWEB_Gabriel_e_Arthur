@extends('layouts.app') 

@section('title', 'Listagem de Empréstimos') 

@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📚 Listagem de Empréstimos</h2>
    <a href="{{ route('emprestimos.create') }}" class="btn btn-primary"> 
        <i class="fas fa-plus"></i> Novo Empréstimo
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('emprestimos.index') }}" class="row g-3"> 
            <div class="col-md-3">
                <label for="search_type" class="form-label">Buscar por:</label>
                <select class="form-select" name="search_type" id="search_type"> 
                    <option value="client" {{ request('search_type') == 'client' || !request('search_type') ? 'selected' : '' }}>Cliente</option>
                    <option value="status" {{ request('search_type') == 'status' ? 'selected' : '' }}>Status</option>
                    <option value="data_emprestimo" {{ request('search_type') == 'data_emprestimo' ? 'selected' : '' }}>Data do Empréstimo</option>
                </select>
            </div>
            <div class="col-md-7">
                <label for="search" class="form-label">Termo de busca:</label>
                <div class="input-group">
                    <span class="input-group-text"> 
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" name="search" id="search"
                           value="{{ request('search') }}" 
                           placeholder="Digite o termo de busca...">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label> 
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary"> 
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }} 
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button> 
    </div>
@endif

@if($emprestimos->count() > 0) 
    <div class="table-responsive"> 
        <table class="table table-striped table-hover border-0"> 
            <thead class="table-dark"> 
                <tr>
                    <th class="border-0">ID</th>
                    <th class="border-0">Cliente</th>
                    <th class="border-0">Data Empréstimo</th>
                    <th class="border-0">Data Prevista</th>
                    <th class="border-0">Data Devolução</th>
                    <th class="border-0">Livros</th>
                    <th class="border-0">Status</th>
                    <th class="border-0">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($emprestimos as $emprestimo) 
                <tr>
                    <td class="border-0">{{ $emprestimo->id }}</td>
                    <td class="border-0">{{ $emprestimo->client->name }}</td>
                    <td class="border-0">{{ $emprestimo->data_emprestimo->format('d/m/Y') }}</td>
                    <td class="border-0">{{ $emprestimo->data_prevista_devolucao->format('d/m/Y') }}</td>
                    <td class="border-0">{{ $emprestimo->data_devolucao ? $emprestimo->data_devolucao->format('d/m/Y') : 'Não devolvido' }}</td>
                    <td class="border-0">
                        <span class="badge bg-info">{{ $emprestimo->books->count() }} livros</span>
                    </td>
                    <td class="border-0">
                        @if($emprestimo->status == 'ativo')
                            <span class="badge bg-success">Ativo</span>
                        @elseif($emprestimo->status == 'devolvido')
                            <span class="badge bg-info">Devolvido</span>
                        @else
                            <span class="badge bg-danger">Atrasado</span>
                        @endif
                    </td>
                    <td class="border-0">
                        <div class="btn-group" role="group"> 
                            <a href="{{ route('emprestimos.show', $emprestimo) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> 
                            </a>
                            <a href="{{ route('emprestimos.edit', $emprestimo) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> 
                            </a>
                            <form action="{{ route('emprestimos.destroy', $emprestimo) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE') 
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Tem certeza que deseja excluir este empréstimo?')"> 
                                    <i class="fas fa-trash"></i> 
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else 
    <div class="text-center py-5"> 
        <h4>Nenhum empréstimo encontrado</h4>
        <p class="text-muted">Comece criando seu primeiro empréstimo!</p>
        <a href="{{ route('emprestimos.create') }}" class="btn btn-primary"> 
            <i class="fas fa-plus"></i> Criar Empréstimo
        </a>
    </div>
@endif
@endsection

