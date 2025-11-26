<h1>Editar Categoria</h1>

<form action="{{ route('categorias.update', $categoria) }}" method="POST">
    @csrf
    @method('PUT')
    Nome: <input name="nome" value="{{ $categoria->nome }}" required><br><br>
    Descrição: <textarea name="descricao">{{ $categoria->descricao }}</textarea><br><br>
    <button>Salvar</button>
</form>
