<h1>Criar Categoria</h1>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf
    Nome: <input name="nome" required><br><br>
    Descrição: <textarea name="descricao"></textarea><br><br>
    <button>Salvar</button>
</form>
