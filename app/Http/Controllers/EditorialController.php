<?php

namespace App\Http\Controllers;

use App\Models\Editorial;
use Illuminate\Http\Request;

class EditorialController extends Controller
{
    public function index()
    {
        $editoriales = Editorial::all();
        return view('editoriales.index', compact('editoriales'));
    }

    public function create()
    {
        return view('editoriales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:editorials',
        ]);

        Editorial::create($request->all());

        return redirect()->route('editoriales.index')->with('success', 'Editorial creada exitosamente.');
    }

    public function show(Editorial $editoriale)
    {
        return view('editoriales.show', compact('editoriale'));
    }

    public function edit(Editorial $editoriale)
    {
        return view('editoriales.edit', compact('editoriale'));
    }

    public function update(Request $request, Editorial $editoriale)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:editorials,nombre,' . $editoriale->id,
        ]);

        $editoriale->update($request->all());

        return redirect()->route('editoriales.index')->with('success', 'Editorial actualizada.');
    }

    public function destroy(Editorial $editoriale)
    {
        $editoriale->delete();
        return redirect()->route('editoriales.index')->with('success', 'Editorial eliminada.');
    }
}
