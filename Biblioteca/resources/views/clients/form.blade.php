@extends('layouts.app') 

@section('title', isset($client) ? 'Editar Cliente' : 'Novo Cliente') 

@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4"> 
    <h2>{{ isset($client) ? '👥 Editar Cliente' : '👥 Novo Cliente' }}</h2> 
    <a href="{{ route('clients.index') }}" class="btn btn-secondary"> 
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

<div class="card"> 
    <div class="card-body"> 
        <form action="{{ isset($client) ? route('clients.update', $client) : route('clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf 
            @if(isset($client))
                @method('PUT') 
            @endif
            
            @if(isset($client) && $client->photo)
                <div class="mb-3 text-center">
                    <img src="{{ asset('storage/' . $client->photo) }}" alt="{{ $client->name }}" 
                         class="rounded-circle mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                    <p class="text-muted">Foto atual</p>
                </div>
            @endif

            <div class="mb-3">
                <label for="photo" class="form-label">Foto</label>
                <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                       id="photo" name="photo" accept="image/*">
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nome *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $client->name ?? '') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6"> 
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $client->email ?? '') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6"> 
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telefone</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $client->phone ?? '') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Endereço</label>
                <input type="text" class="form-control @error('address') is-invalid @enderror" 
                       id="address" name="address" value="{{ old('address', $client->address ?? '') }}">
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-end gap-2"> 
                <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancelar</a> 
                <button type="submit" class="btn btn-primary"> 
                    <i class="fas fa-save"></i> {{ isset($client) ? 'Atualizar' : 'Salvar' }} 
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

