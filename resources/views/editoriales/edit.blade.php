@extends('layouts.app')
@section('content')
<h1>Editar Editorial</h1>
<form action="{{ route('editoriales.update', $editoriale) }}" method="POST">
    @csrf @method('PUT')
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="{{ $editoriale->nombre }}" required><br><br>
    <button type="submit">Actualizar</button>
</form>
@endsection
