@extends('layouts.app')

@section('conteudo')
    <h2>Empréstimos</h2>
    <a href="{{ route('emprestimos.create') }}" class="btn btn-success mb-3">+ Novo Empréstimo</a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Livro</th>
                <th>Leitor</th>
                <th>Empréstimo</th>
                <th>Prev. devolução</th>
                <th>Devolução</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($emprestimos as $emprestimo)
                @php
                    $cor = match ($emprestimo->status) {
                        'Devolvido' => 'success',
                        'Atrasado' => 'danger',
                        default => 'warning text-dark',
                    };
                @endphp
                <tr>
                    <td>{{ $emprestimo->livro->titulo }}</td>
                    <td>{{ $emprestimo->leitor->nome }}</td>
                    <td>{{ $emprestimo->data_emprestimo->format('d/m/Y') }}</td>
                    <td>{{ $emprestimo->data_prevista_devolucao->format('d/m/Y') }}</td>
                    <td>{{ $emprestimo->data_devolucao?->format('d/m/Y') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $cor }}">{{ $emprestimo->status }}</span></td>
                    <td>
                        @if (!$emprestimo->data_devolucao)
                            <form action="{{ route('emprestimos.devolver', \App\Services\Operations::encryptId($emprestimo->id)) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-primary btn-sm" onclick="return confirm('Confirmar a devolução deste livro?')">Devolver</button>
                            </form>
                        @endif
                        <form action="{{ route('emprestimos.destroy', \App\Services\Operations::encryptId($emprestimo->id)) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Nenhum empréstimo registrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $emprestimos->links('vendor.pagination.biblioteca') }}
@endsection
