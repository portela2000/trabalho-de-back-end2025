<h1>Categorias</h1>

<a href="{{ route('categorias.create') }}">Nova Categoria</a>

<table border="1">
    <tr>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Ações</th>
    </tr>
@foreach ($categorias as $c)
    <tr>
        <td>{{ $c->nome }}</td>
        <td>{{ $c->descricao }}</td>
        <td>
            <a href="{{ route('categorias.edit', $c) }}">Editar</a>
            <form action="{{ route('categorias.destroy', $c) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Excluir</button>
            </form>
        </td>
    </tr>
@endforeach
</table>
