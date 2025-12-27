@extends('layouts.app')
@section('content')
<h1>Crear Editorial</h1>
<form action="{{ route('editoriales.store') }}" method="POST">
    @csrf
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>
    <button type="submit">Guardar</button>
</form>
@endsection
