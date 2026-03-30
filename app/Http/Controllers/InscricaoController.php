<?php

namespace App\Http\Controllers;

use App\Models\Bairro;
use App\Models\Idade;
use App\Models\Opiniao;
use App\Models\Tema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscricaoController extends Controller
{
    public function index()
    {
        $bairros = Bairro::all();
        $temas = Tema::with('topicos')->get();
        $idades = Idade::all();
//        dd($temas->toArray());
        return view('inscricoes', compact(['bairros', 'temas', 'idades']));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'nullable|string|unique:opinioes,cpf',
            'email' => 'nullable|email',
            'telefone' => 'nullable|string',
            'genero' => 'required|in:Masculino,Feminino',
            'idade' => 'required|exists:idades,id',
            'zona' => 'required|in:Zona Rural,Zona Urbana',
            'bairro' => 'nullable|required_if:zona,Zona Urbana|exists:bairros,id',
            'bairro_rural' => 'nullable|required_if:zona,Zona Rural|string|max:255',
            'observacao' => 'nullable|string',
            'temas' => 'required|array|min:1',
            'temas.*' => 'exists:temas,id',
            'topicos' => 'required|array|min:1',
            'topicos.*' => 'exists:topicos_temas,id',
        ]);

        DB::beginTransaction();

        try {
            // Criar a opinião
            $opiniao = Opiniao::create([
                'nome' => $validated['nome'],
                'cpf' => $validated['cpf'],
                'email' => $validated['email'],
                'telefone' => $validated['telefone'],
                'genero' => $validated['genero'],
                'idade_id' => $validated['idade'],
                'zona' => $validated['zona'],
                'bairro_id' => $validated['zona'] === 'Zona Urbana' ? $validated['bairro'] : null,
                'bairro_rural' => $validated['zona'] === 'Zona Rural' ? $validated['bairro_rural'] : null,
                'observacao' => $validated['observacao'],
            ]);

            // Associar os tópicos (muitos-para-muitos)
            $opiniao->topicos()->attach($validated['topicos']);

            DB::commit();

            return redirect()->route('inscricoes')->with('success', 'Sua opinião foi registrada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Erro ao salvar opinião: ' . $e->getMessage());
            return back()->withErrors('Ocorreu um erro ao salvar sua opinião. Tente novamente.');
        }
    }
}
