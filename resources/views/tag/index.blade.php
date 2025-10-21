<h1>Lista de Tags</h1>
<div style="display:flex; justify-content:end; align-itens:center">
    <a href="/tag/create">Criar uma tag</a>
</div>

<table border="1px">
    <tr>
        <th>Id</th>
        <th>Nome</th>

</tr>
@foreach($allTag as $tag)
    <tr>
        <td>{{$tag->id}}</td>
        <td><a href="/tag/{{$tag->id}}">{{$tag->name}}</a></td>
        <td><a href="/tag/{{$tag->id}}/edit">Editar</a></td>
        <td>
            <form action="/tag/{{$tag->id}}" method="POST">
                @method('DELETE')
                @csrf
                <button type="submit">Deletar</button>
            </form>
        </td>

</tr>
@endforeach
</table> 