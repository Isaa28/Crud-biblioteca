<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros</title>
    <script src="https://kit.fontawesome.com/2e3161fd5b.js" crossorigin="anonymous"></script>
</head>
<body>
    <h1>Livros cadastrados</h1>
    <a href="{{route('books.create')}}">Cadastrar livro</a>
    @if (session()->has('message'))
        {{ session()->get('message')}}
    @else
        {{session()->get('messageErro')}}
    @endif
    <hr>
    <table>
        <tr>
            <th>Nome</th>
            <th>Autor</th>
            <th>Quantidade</th>
        </tr>
        @foreach ($books as $book)
            <tr>
                <td>{{$book->name}}</td>
                <td> | <a href="{{ route('books.edit', ['book'=> $book->id]) }}"><i class="fa-solid fa-pen"></i></a> | <a href="{{route('books.show',['book' => $book->id])}}">Show</a></td>
            </tr>
        @endforeach
    </table>
</body>
</html>