@extends('layouts.app')
@section('content')
<h1>Editar Autor</h1>
<form action="{{ route('autores.update', $autore) }}" method="POST">
    @csrf @method('PUT')
    <label>Nombre Real:</label><br>
    <input type="text" name="nombre_real" value="{{ $autore->nombre_real }}" required><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ $autore->email }}" required><br>

    <label>Nombre de Pluma:</label><br>
    <input type="text" name="nombre_pluma" value="{{ $autore->nombre_pluma }}"><br>

    <label>País:</label><br>
    <input type="text" name="pais" value="{{ $autore->pais }}"><br>

    <label>Fecha de Registro:</label><br>
    <input type="date" name="fecha_registro" value="{{ $autore->fecha_registro }}"><br>

    <label>Editorial:</label><br>
    <select name="editorial_id" required>
        @foreach(\App\Models\Editorial::all() as $editorial)
            <option value="{{ $editorial->id }}" {{ $editorial->id == $autore->editorial_id ? 'selected' : '' }}>
                {{ $editorial->nombre }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Actualizar</button>
</form>
@endsection
