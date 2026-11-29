@extends('layouts.app')

@section('conteudo')
    <h2>Novo Empréstimo</h2>

    <form action="{{ route('emprestimos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Livro</label>
            <select name="livro_id" class="form-select @error('livro_id') is-invalid @enderror">
                <option value="">Selecione</option>
                @foreach ($livros as $livro)
                    <option value="{{ $livro->id }}" {{ old('livro_id') == $livro->id ? 'selected' : '' }}>
                        {{ $livro->titulo }} ({{ $livro->quantidade_estoque }} disponível(is))
                    </option>
                @endforeach
            </select>
            @error('livro_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Leitor</label>
            <select name="leitor_id" class="form-select @error('leitor_id') is-invalid @enderror">
                <option value="">Selecione</option>
                @foreach ($leitores as $leitor)
                    <option value="{{ $leitor->id }}" {{ old('leitor_id') == $leitor->id ? 'selected' : '' }}>
                        {{ $leitor->nome }} - CPF {{ $leitor->cpf_formatado }}
                    </option>
                @endforeach
            </select>
            @error('leitor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Data do Empréstimo</label>
            <input type="date" name="data_emprestimo" class="form-control @error('data_emprestimo') is-invalid @enderror" value="{{ old('data_emprestimo', date('Y-m-d')) }}">
            @error('data_emprestimo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Data Prevista de Devolução</label>
            <input type="date" name="data_prevista_devolucao" class="form-control @error('data_prevista_devolucao') is-invalid @enderror" value="{{ old('data_prevista_devolucao', date('Y-m-d', strtotime('+7 days'))) }}">
            @error('data_prevista_devolucao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-success" type="submit">Salvar</button>
        <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
