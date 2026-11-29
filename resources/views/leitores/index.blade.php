@extends('layouts.app')

@section('conteudo')
    <h2>Leitores</h2>
    <a href="{{ route('leitores.create') }}" class="btn btn-success mb-3">+ Novo Leitor</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nome</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($leitores as $leitor)
                <tr>
                    <td>{{ $leitor->nome }}</td>
                    <td>{{ $leitor->cpf_formatado }}</td>
                    <td>{{ $leitor->telefone }}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{ route('leitores.edit', \App\Services\Operations::encryptId($leitor->id)) }}">Editar</a>
                        <form action="{{ route('leitores.destroy', \App\Services\Operations::encryptId($leitor->id)) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Nenhum leitor cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $leitores->links('vendor.pagination.biblioteca') }}
@endsection
