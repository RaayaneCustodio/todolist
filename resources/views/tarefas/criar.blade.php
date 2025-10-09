@extends ('layout')

@section('conteudo')

<form class="form" method="POST" action="/tarefas">
    @csrf

    <h1>Nova Tarefa</h1>.
    <label >Nome da Tarefa</label>
    <input type="text" name="nomeTarefa" placeholder="Digite o nome da tarefa">
    <label >Descrição</label>
    <textarea name="descricao" placeholder="Descrição"></textarea>
    <button class="botao" type="submit">Enviar</button>
</form>

<a href="/">← Voltar para a lista</a>

@endsection