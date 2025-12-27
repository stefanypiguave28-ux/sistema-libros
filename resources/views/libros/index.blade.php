@extends('layouts.app')
@section('content')
<h1>Lista de Libros</h1>
<a href="{{ route('libros.create') }}">Crear nuevo libro</a>
<table border="1" cellpadding="6">
    <tr>
        <th>Título</th>
        <th>ISBN</th>
        <th>Páginas</th>
        <th>Acciones</th>
    </tr>
    @foreach($libros as $libro)
    <tr>
        <td>{{ $libro->titulo }}</td>
        <td>{{ $libro->isbn }}</td>
        <td>{{ $libro->paginas }}</td>
        <td>
            <a href="{{ route('libros.edit', $libro) }}">Editar</a>
            <form action="{{ route('libros.destroy', $libro) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button onclick="return confirm('¿Seguro?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
