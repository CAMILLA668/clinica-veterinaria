<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicoController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->get('search');
        $servicos = Servico::query();
        ->when($search, function ($query) use($search){
            $query->where('nome', 'like', '%{$search}%')
            orWhere->('descricao', 'like', '%{$search}%');

            ->orderBy('nome', 'asc')
            ->paginate(10)
            ->withQueryString();

            return view('servicos.index', compact('servicos', 'search'));
        })
    }

    public function create()
    {
        return view('servicos.create');
    }

    public function store(ServicosRequest $request )
    {
        servico::create({
            return redirect()
            ->route('servicos.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
        })
    }

    public function edit(string $servicos)
    {
         return view('servicos.edit', ['servico' => $servico]);
    }

    public function update(Request $request, servico $servico)
    {
         $servico->update($request->validated());

         return redirect()
            ->route('servicos.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }
    
    public function destroy(servico $servico)
    {
             $servico->delete();

         return redirect()
            ->route('servicos.index')
            ->with('success', 'Serviço excluído com sucesso!');
    }
}
