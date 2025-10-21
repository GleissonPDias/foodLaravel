
<form action="/tag/{{$tag->id}}" method="POST">
    @method('PUT')
    @csrf
    <div> 
        <label for="name">Nome</label>
        <input type="text" name="name" id="name" value="{{$tag->name}}"  />
    </div>
    <button type="submit">Editar</button> 
</form>