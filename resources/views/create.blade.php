<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar livro</title>
</head>
<body>
    <h1>Cadastrar livro</h1>

    <form action="{{ route('books.store')}}" method="POST">
        @csrf
        <label for="name">Nome:</label>
        <input type="text" name="name" placeholder="Ex: Memórias Póstumas de Brás Cubas">
        <label for="author">Autor:</label>
        <input type="text" name="author" placeholder="Ex: Machado de Assis">
        <label for="amount">Quantidade:</label>
        <input type="text" name="amount" placeholder="Ex: 10">
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>