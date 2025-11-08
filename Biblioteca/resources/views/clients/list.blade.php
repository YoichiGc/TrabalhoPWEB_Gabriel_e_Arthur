@extends('layouts.app') 

@section('title', 'Listagem de Clientes') 

@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>👥 Listagem de Clientes</h2>
    <a href="{{ route('clients.create') }}" class="btn btn-primary"> 
        <i class="fas fa-plus"></i> Novo Cliente
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('clients.index') }}" class="row g-3"> 
            <div class="col-md-3">
                <label for="search_type" class="form-label">Buscar por:</label>
                <select class="form-select" name="search_type" id="search_type"> 
                    <option value="name" {{ request('search_type') == 'name' || !request('search_type') ? 'selected' : '' }}>Nome</option>
                    <option value="email" {{ request('search_type') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="phone" {{ request('search_type') == 'phone' ? 'selected' : '' }}>Telefone</option>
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

@if($clients->count() > 0) 
    <div class="table-responsive"> 
        <table class="table table-striped table-hover border-0"> 
            <thead class="table-dark"> 
                <tr>
                    <th class="border-0">Foto</th>
                    <th class="border-0">ID</th>
                    <th class="border-0">Nome</th>
                    <th class="border-0">Email</th>
                    <th class="border-0">Telefone</th>
                    <th class="border-0">Empréstimos</th>
                    <th class="border-0">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client) 
                <tr>
                    <td class="border-0">
                        @if($client->photo)
                            <img src="{{ asset('storage/' . $client->photo) }}" alt="{{ $client->name }}" 
                                 class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            <img src="{{ asset('images/default-client.png') }}" alt="Sem foto" 
                                 class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/50'">
                        @endif
                    </td>
                    <td class="border-0">{{ $client->id }}</td>
                    <td class="border-0">{{ $client->name }}</td>
                    <td class="border-0">{{ $client->email }}</td>
                    <td class="border-0">{{ $client->phone ?? 'Não informado' }}</td>
                    <td class="border-0">
                        <span class="badge bg-info">{{ $client->emprestimos_count }} empréstimos</span>
                    </td>
                    <td class="border-0">
                        <div class="btn-group" role="group"> 
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> 
                            </a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE') 
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Tem certeza que deseja excluir este cliente?')"> 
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
        <h4>Nenhum cliente encontrado</h4>
        <p class="text-muted">Comece adicionando seu primeiro cliente!</p>
        <a href="{{ route('clients.create') }}" class="btn btn-primary"> 
            <i class="fas fa-plus"></i> Adicionar Cliente
        </a>
    </div>
@endif
@endsection

