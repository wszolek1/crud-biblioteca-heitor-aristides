<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Leitor;
use App\Models\Livro;
use App\Services\Operations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmprestimoController extends Controller
{
    public function index()
    {
        $emprestimos = Emprestimo::with(['livro', 'leitor'])
            ->orderByDesc('data_emprestimo')
            ->orderByDesc('id')
            ->paginate(5);

        return view('emprestimos.index', compact('emprestimos'));
    }

    public function create()
    {
        $livros = Livro::where('quantidade_estoque', '>', 0)->orderBy('titulo')->get();
        $leitores = Leitor::orderBy('nome')->get();

        return view('emprestimos.create', compact('livros', 'leitores'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'livro_id' => 'required|exists:livros,id',
            'leitor_id' => 'required|exists:leitores,id',
            'data_emprestimo' => 'required|date|before_or_equal:today',
            'data_prevista_devolucao' => 'required|date|after_or_equal:data_emprestimo',
        ], [
            'livro_id.required' => 'Selecione um livro.',
            'livro_id.exists' => 'O livro selecionado não existe.',
            'leitor_id.required' => 'Selecione um leitor.',
            'leitor_id.exists' => 'O leitor selecionado não existe.',
            'data_emprestimo.required' => 'Informe a data do empréstimo.',
            'data_emprestimo.before_or_equal' => 'A data do empréstimo não pode ser futura.',
            'data_prevista_devolucao.required' => 'Informe a data prevista de devolução.',
            'data_prevista_devolucao.after_or_equal' => 'A devolução deve ser igual ou posterior à data do empréstimo.',
        ]);

        DB::transaction(function () use ($dados) {
            $livro = Livro::lockForUpdate()->findOrFail($dados['livro_id']);

            if ($livro->quantidade_estoque < 1) {
                throw ValidationException::withMessages([
                    'livro_id' => 'Este livro não tem exemplares disponíveis no estoque.',
                ]);
            }

            Emprestimo::create($dados);
            $livro->decrement('quantidade_estoque');
        });

        return redirect()->route('emprestimos.index')->with('sucesso', 'Empréstimo registrado com sucesso!');
    }

    public function devolver($idCriptografado)
    {
        $id = Operations::decryptId($idCriptografado);

        if (!$id) {
            return redirect()->route('emprestimos.index')->with('erro', 'Link inválido.');
        }

        $emprestimo = Emprestimo::findOrFail($id);

        if ($emprestimo->data_devolucao) {
            return redirect()->route('emprestimos.index')->with('erro', 'Este empréstimo já foi devolvido.');
        }

        DB::transaction(function () use ($emprestimo) {
            $emprestimo->update(['data_devolucao' => today()]);
            $emprestimo->livro->increment('quantidade_estoque');
        });

        return redirect()->route('emprestimos.index')->with('sucesso', 'Devolução registrada com sucesso!');
    }

    public function destroy($idCriptografado)
    {
        $id = Operations::decryptId($idCriptografado);

        if (!$id) {
            return redirect()->route('emprestimos.index')->with('erro', 'Link inválido.');
        }

        $emprestimo = Emprestimo::findOrFail($id);

        DB::transaction(function () use ($emprestimo) {
            if (!$emprestimo->data_devolucao) {
                $emprestimo->livro->increment('quantidade_estoque');
            }

            $emprestimo->delete();
        });

        return redirect()->route('emprestimos.index')->with('sucesso', 'Empréstimo excluído com sucesso!');
    }
}
