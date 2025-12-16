<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Categoria::all()]);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        Categoria::create($request->only('name', 'description'));

        return redirect()->route('categories.index');
    }

    public function edit(Categoria $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Categoria $category)
    {
        $category->update($request->only('name', 'description'));

        return redirect()->route('categories.index');
    }

    public function destroy(Categoria $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }
}
