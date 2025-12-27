@extends('layouts.app')
@section('content')
<h1>Crear Libro</h1>
<form action="{{ route('libros.store') }}" method="POST">
    @csrf
    <label>Título:</label><br>
    <input type="text" name="titulo" required><br>

    <label>ISBN:</label><br>
    <input type="text" name="isbn" required><br>

    <label>Páginas:</label><br>
    <input type="number" name="paginas"><br><br>

    <button type="submit">Guardar</button>
</form>
@endsection
