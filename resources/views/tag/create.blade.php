<form action="/tag" method="POST">
    @csrf
    <label for="name">Tag</label> 
    <input type="text" name="name">
    <button type="submit">Criar Tag</button>
</form>