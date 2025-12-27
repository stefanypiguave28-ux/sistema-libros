@extends('layouts.app')

@section('content')
<h1>Crear Autor</h1>
<form action="{{ route('autores.store') }}" method="POST">
    @csrf
    <label>Nombre Real:</label>
    <input type="text" name="nombre_real" required><br>

    <label>Email:</label>
    <input type="email" name="email" required><br>

    <label>Nombre de Pluma:</label>
    <input type="text" name="nombre_pluma"><br>

    <label>País:</label>
    <input type="text" name="pais"><br>

    <label>Fecha de Registro:</label>
    <input type="date" name="fecha_registro"><br>

    <label>Editorial:</label>
    <select name="editorial_id" required>
        @foreach($editoriales as $editorial)
            <option value="{{ $editorial->id }}">{{ $editorial->nombre }}</option>
        @endforeach
    </select><br>

    <button type="submit">Guardar</button>
</form>
@endsection
