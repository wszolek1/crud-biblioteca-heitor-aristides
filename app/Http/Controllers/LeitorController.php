<?php

namespace App\Http\Controllers;

use App\Models\Leitor;
use App\Services\Operations;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeitorController extends Controller
{
    public function index()
    {
        $leitores = Leitor::orderBy('nome')->paginate(5);
        return view('leitores.index', compact('leitores'));
    }

    public function create()
    {
        return view('leitores.create');
    }

    public function store(Request $request)
    {
        $this->limparCpf($request);

        $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|digits:11|unique:leitores,cpf',
            'telefone' => 'required|string|max:20',
        ], [
            'nome.required' => 'O nome do leitor é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.digits' => 'O CPF deve ter 11 números.',
            'cpf.unique' => 'Já existe um leitor com este CPF.',
            'telefone.required' => 'O telefone é obrigatório.',
        ]);

        Leitor::create($request->all());

        return redirect()->route('leitores.index')->with('sucesso', 'Leitor cadastrado com sucesso!');
    }

    public function edit($idCriptografado)
    {
        $id = Operations::decryptId($idCriptografado);

        if (!$id) {
            return redirect()->route('leitores.index')->with('erro', 'Link inválido.');
        }

        $leitor = Leitor::findOrFail($id);
        return view('leitores.edit', compact('leitor'));
    }

    public function update(Request $request, $idCriptografado)
    {
        $id = Operations::decryptId($idCriptografado);

        if (!$id) {
            return redirect()->route('leitores.index')->with('erro', 'Link inválido.');
        }

        $this->limparCpf($request);

        $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => ['required', 'digits:11', Rule::unique('leitores', 'cpf')->ignore($id)],
            'telefone' => 'required|string|max:20',
        ], [
            'nome.required' => 'O nome do leitor é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.digits' => 'O CPF deve ter 11 números.',
            'cpf.unique' => 'Já existe um leitor com este CPF.',
            'telefone.required' => 'O telefone é obrigatório.',
        ]);

        $leitor = Leitor::findOrFail($id);
        $leitor->update($request->all());

        return redirect()->route('leitores.index')->with('sucesso', 'Leitor atualizado com sucesso!');
    }

    public function destroy($idCriptografado)
    {
        $id = Operations::decryptId($idCriptografado);

        if (!$id) {
            return redirect()->route('leitores.index')->with('erro', 'Link inválido.');
        }

        $leitor = Leitor::findOrFail($id);

        if ($leitor->emprestimos()->exists()) {
            return redirect()->route('leitores.index')->with('erro', 'Este leitor possui empréstimos registrados e não pode ser excluído.');
        }

        $leitor->delete();

        return redirect()->route('leitores.index')->with('sucesso', 'Leitor excluído com sucesso!');
    }

    private function limparCpf(Request $request): void
    {
        $request->merge(['cpf' => preg_replace('/\D/', '', (string) $request->cpf)]);
    }
}
