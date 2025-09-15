<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar livro</title>
</head>
<body>
    <h1>Editar livro</h1>
    
    <form action="{{ route('books.update', ['book' => $book->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Nome:</label>
        <input type="text" name="name" value="{{ $book->name }}">
        <label for="author">Autor:</label>
        <input type="text" name="author" value="{{ $book->author }}">
        <label for="amount">Quantidade:</label>
        <input type="text" name="amount" value="{{ $book->amount }}">
        <button type="submit">Editar</button>
    </form>

</body>
</html>