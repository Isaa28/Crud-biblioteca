<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Controllers\Controller;
use App\Models\book as ModelsBook;
use Illuminate\Http\Request;

class BookController extends Controller
{

    public readonly Book $book;

    public function __construct()
    {
        $this->book = new Book();
    }

    public function index()
    {
        $books = $this->book->all();  

        return view('index', ['books' => $books]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $created =$this->book->create([
            'name'=> $request->input('name'),
            'author'=> $request->input('author'),
            'amount'=> $request->input('amount')
        ]);
        if($created){
            return redirect()->route('book.index')->with('message', 'Livro cadastrado com sucesso!');
        }else{
            return redirect()->route('book.index')->with('messageErro', '[ERRO] Não foi possível cadastrar o livro.');
        }
    }

    public function show(string $id)
    {
        $book = $this->book->findOrFail($id);
        return view('book_show', ['book' => $book]);
    }

    public function edit(string $id)
    {
        $book = $this->book->findOrFail($id);
        return view('book_edit', ['book' => $book]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $updated = $this->book->where('id', $id)->update($request->except(['_token', '_method']));
        if($updated){
            return redirect()->route('book.index')->with('message', 'Livro editado com sucesso!');
        }else{
            return redirect()->route('book.index')->with('messageErro', '[ERRO] Não foi possível editar o livro.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->book->where('id', $id)->delete();
        
        if($delete){
            return redirect()->route('book.index')->with('message', 'Livro deletado com sucesso!');
        }else{
            return redirect()->route('book.index')->with('messageErro', '[ERRO] Não foi possível deletar o livro.');
        }
    }
}
