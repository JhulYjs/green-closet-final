<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre'],
        ]);

        Categoria::create($request->only('nombre'));

        return redirect()->route('admin.categorias.index')
            ->with('status_success', 'Categoría creada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('categorias')->ignore($categoria->id)],
        ]);

        $categoria->update($request->only('nombre'));

        return redirect()->route('admin.categorias.index')
            ->with('status_success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        try {
            $categoria->delete();
            return redirect()->route('admin.categorias.index')
                ->with('status_success', 'Categoría eliminada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('admin.categorias.index')
                ->with('status_error', 'No se puede eliminar la categoría porque tiene productos asociados.');
        }
    }
}
