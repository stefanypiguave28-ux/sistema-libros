@extends('layouts.app')
@section('content')
<h1>Lista de Editoriales</h1>
<a href="{{ route('editoriales.create') }}">Crear nueva editorial</a>
<table border="1" cellpadding="6">
    <tr>
        <th>Nombre</th>
        <th>Acciones</th>
    </tr>
    @foreach($editoriales as $editorial)
    <tr>
        <td>{{ $editorial->nombre }}</td>
        <td>
            <a href="{{ route('editoriales.edit', $editorial) }}">Editar</a>
            <form action="{{ route('editoriales.destroy', $editorial) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button onclick="return confirm('¿Seguro?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
