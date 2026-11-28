@extends('layouts.app')

@section('conteudo')
    <h2>Novo Leitor</h2>

    <form action="{{ route('leitores.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome') }}">
            @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">CPF</label>
            <input type="text" name="cpf" maxlength="14" placeholder="000.000.000-00" class="form-control @error('cpf') is-invalid @enderror" value="{{ old('cpf') }}">
            @error('cpf') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Telefone</label>
            <input type="text" name="telefone" class="form-control @error('telefone') is-invalid @enderror" value="{{ old('telefone') }}">
            @error('telefone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-success" type="submit">Salvar</button>
        <a href="{{ route('leitores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
