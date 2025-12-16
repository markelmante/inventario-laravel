<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => Producto::with('category')->get()
        ]);
    }

    public function create()
    {
        return view('products.create', ['categories' => Categoria::all()]);
    }

    public function store(Request $request)
    {
        Producto::create($request->only('category_id', 'name', 'price', 'stock'));

        return redirect()->route('products.index');
    }

    public function edit(Producto $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Categoria::all()
        ]);
    }

    public function update(Request $request, Producto $product)
    {
        $product->update($request->only('category_id', 'name', 'price', 'stock'));

        return redirect()->route('products.index');
    }

    public function destroy(Producto $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
