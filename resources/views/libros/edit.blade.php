@extends('layouts.app')
@section('content')
<h1>Editar Libro</h1>
<form action="{{ route('libros.update', $libro) }}" method="POST">
    @csrf @method('PUT')
    <label>Título:</label><br>
    <input type="text" name="titulo" value="{{ $libro->titulo }}" required><br>

    <label>ISBN:</label><br>
    <input type="text" name="isbn" value="{{ $libro->isbn }}" required><br>

    <label>Páginas:</label><br>
    <input type="number" name="paginas" value="{{ $libro->paginas }}"><br><br>

    <button type="submit">Actualizar</button>
</form>
@endsection
