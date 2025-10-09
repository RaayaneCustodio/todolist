@extends ('layout')

@section ('conteudo')

<h1>Lista de Tarefas</h1>
<a href="/tarefas/criar">Criar Nova Tarefa</a>.

@foreach ($tarefas as $tarefa)

<div class="recado">

    @if($tarefa -> concluida)
    <s>
        <h3>{{ $tarefa->nomeTarefa }}</h3>
    </s>
    <s>
        <p>{{ $tarefa->descricao }}</p>
    </s>
    @else
    <h3>{{ $tarefa->nomeTarefa }}</h3>
    <p>{{ $tarefa->descricao }}</p>
    @endif


    @if(!$tarefa->concluida)


    <form method="POST" action="/tarefas/{{ $tarefa->id }}">
        @csrf
        @method('PATCH')
        <button class="botao" type="submit">Concluir</button>
    </form>
    @endif

    <form method="POST" action="/tarefas/{{ $tarefa->id }}">
        @csrf
        @method('DELETE')
        <button class="botao" type="submit">Deletar</button>
    </form>
</div>


@endforeach



@endsection