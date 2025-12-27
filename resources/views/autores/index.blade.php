@extends('layouts.app')

@section('content')
<h1>Lista de Autores</h1>
<a href="{{ route('autores.create') }}">Crear nuevo autor</a>
<table border="1">
    <tr>
        <th>Nombre Real</th>
        <th>Email</th>
        <th>Editorial</th>
        <th>Acciones</th>
    </tr>
    @foreach($autores as $autor)
    <tr>
        <td>{{ $autor->nombre_real }}</td>
        <td>{{ $autor->email }}</td>
        <td>{{ $autor->editorial->nombre }}</td>
        <td>
            <a href="{{ route('autores.edit', $autor) }}">Editar</a>
            <form action="{{ route('autores.destroy', $autor) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button onclick="return confirm('¿Seguro?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
