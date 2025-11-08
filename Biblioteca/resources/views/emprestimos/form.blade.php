@extends('layouts.app') 

@section('title', isset($emprestimo) ? 'Editar Empréstimo' : 'Novo Empréstimo') 

@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4"> 
    <h2>{{ isset($emprestimo) ? '📚 Editar Empréstimo' : '📚 Novo Empréstimo' }}</h2> 
    <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary"> 
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

<div class="card"> 
    <div class="card-body"> 
        <form action="{{ isset($emprestimo) ? route('emprestimos.update', $emprestimo) : route('emprestimos.store') }}" method="POST">
            @csrf 
            @if(isset($emprestimo))
                @method('PUT') 
            @endif
            
            <div class="row">
                <div class="col-md-6"> 
                    <div class="mb-3">
                        <label for="client_id" class="form-label">Cliente *</label>
                        <select class="form-select @error('client_id') is-invalid @enderror" 
                                id="client_id" name="client_id" required>
                            <option value="">Selecione um cliente</option> 
                            @foreach($clients as $client) 
                                <option value="{{ $client->id }}" 
                                        {{ old('client_id', $emprestimo->client_id ?? '') == $client->id ? 'selected' : '' }}> 
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6"> 
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="ativo" {{ old('status', $emprestimo->status ?? 'ativo') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="devolvido" {{ old('status', $emprestimo->status ?? '') == 'devolvido' ? 'selected' : '' }}>Devolvido</option>
                            <option value="atrasado" {{ old('status', $emprestimo->status ?? '') == 'atrasado' ? 'selected' : '' }}>Atrasado</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4"> 
                    <div class="mb-3">
                        <label for="data_emprestimo" class="form-label">Data do Empréstimo *</label>
                        <input type="date" class="form-control @error('data_emprestimo') is-invalid @enderror" 
                               id="data_emprestimo" name="data_emprestimo" 
                               value="{{ old('data_emprestimo', isset($emprestimo) && $emprestimo->data_emprestimo ? $emprestimo->data_emprestimo->format('Y-m-d') : '') }}" required>
                        @error('data_emprestimo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4"> 
                    <div class="mb-3">
                        <label for="data_prevista_devolucao" class="form-label">Data Prevista Devolução *</label>
                        <input type="date" class="form-control @error('data_prevista_devolucao') is-invalid @enderror" 
                               id="data_prevista_devolucao" name="data_prevista_devolucao" 
                               value="{{ old('data_prevista_devolucao', isset($emprestimo) && $emprestimo->data_prevista_devolucao ? $emprestimo->data_prevista_devolucao->format('Y-m-d') : '') }}" required>
                        @error('data_prevista_devolucao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="mb-3">
                        <label for="data_devolucao" class="form-label">Data de Devolução</label>
                        <input type="date" class="form-control @error('data_devolucao') is-invalid @enderror" 
                               id="data_devolucao" name="data_devolucao" 
                               value="{{ old('data_devolucao', isset($emprestimo) && $emprestimo->data_devolucao ? $emprestimo->data_devolucao->format('Y-m-d') : '') }}">
                        @error('data_devolucao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="books" class="form-label">Livros *</label>
                <select class="form-select @error('books') is-invalid @enderror" 
                        id="books" name="books[]" multiple required size="5">
                    @foreach($books as $book) 
                        <option value="{{ $book->id }}" 
                                {{ (isset($emprestimo) && $emprestimo->books->contains($book->id)) || (is_array(old('books')) && in_array($book->id, old('books'))) ? 'selected' : '' }}> 
                            {{ $book->title }} - {{ $book->author->name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Mantenha Ctrl pressionado para selecionar múltiplos livros</small>
                @error('books')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="observacoes" class="form-label">Observações</label>
                <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                          id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $emprestimo->observacoes ?? '') }}</textarea>
                @error('observacoes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end gap-2"> 
                <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Cancelar</a> 
                <button type="submit" class="btn btn-primary"> 
                    <i class="fas fa-save"></i> {{ isset($emprestimo) ? 'Atualizar' : 'Salvar' }} 
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

