<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Editorial;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::with('editorial')->get();
        return view('autores.index', compact('autores'));
    }

    public function create()
    {
        $editoriales = Editorial::all();
        return view('autores.create', compact('editoriales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_real' => 'required|string|max:255',
            'email' => 'required|email|unique:autors',
            'editorial_id' => 'required|exists:editorials,id',
        ]);

        Autor::create($request->all());

        return redirect()->route('autores.index')->with('success', 'Autor creado exitosamente.');
    }

    public function show(Autor $autore)
    {
        return view('autores.show', compact('autore'));
    }

    public function edit(Autor $autore)
    {
        $editoriales = Editorial::all();
        return view('autores.edit', compact('autore', 'editoriales'));
    }

    public function update(Request $request, Autor $autore)
    {
        $request->validate([
            'nombre_real' => 'required|string|max:255',
            'email' => 'required|email|unique:autors,email,' . $autore->id,
            'editorial_id' => 'required|exists:editorials,id',
        ]);

        $autore->update($request->all());

        return redirect()->route('autores.index')->with('success', 'Autor actualizado.');
    }

    public function destroy(Autor $autore)
    {
        $autore->delete();
        return redirect()->route('autores.index')->with('success', 'Autor eliminado.');
    }
}
