<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{

    public function index()
    {
        $tarefas = Tarefa::latest()->get();
        return view('tarefas.index', ['tarefas' => $tarefas]);
    }


    public function create()
    {
         return view('tarefas.criar');
    }


    public function store(Request $request)
    {
        Tarefa::create(['nomeTarefa' => $request -> nomeTarefa, 'descricao'=>$request -> descricao]);
        return redirect('/');
    }


    public function show(Tarefa $tarefa)
    {
 
    }


    public function edit(Tarefa $tarefa)
    {
 
    }


    public function update(Request $request, Tarefa $tarefa)
    {

        $tarefa -> concluida = true;
        $tarefa -> save();
        return redirect('/');
    }


    public function destroy(Tarefa $tarefa)
    {
        $tarefa -> delete();
        return redirect('/');
    }
}
