<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Producto; // En tu proyecto el modelo es Producto
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Muestra la lista de proveedores con sus productos precargados.
     */
    public function index()
    {
        $suppliers = Supplier::with('productos')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Muestra el formulario para crear un nuevo proveedor.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Guarda el proveedor.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:suppliers|max:255',
            'email' => 'required|email|unique:suppliers',
        ]);
        Supplier::create($request->only('name', 'contact_person', 'phone', 'email'));

        return redirect()->route('suppliers.index')->with('success', 'Proveedor creado.');
    }

    /**
     * Muestra el detalle de un proveedor.
     */
    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Muestra el formulario de edición con todos los productos disponibles.
     */
    public function edit(Supplier $supplier)
    {
        $allProducts = Producto::all();
        return view('suppliers.edit', compact('supplier', 'allProducts'));
    }

    /**
     * Actualiza y sincroniza la tabla pivote product_supplier.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:suppliers,name,' . $supplier->id,
            'email' => 'required|email|unique:suppliers,email,' . $supplier->id,
            'productos' => 'nullable|array',
            'productos.*' => 'exists:productos,id',
        ]);

        // Actualizamos solo los datos del proveedor
        $supplier->update($request->only('name', 'contact_person', 'phone', 'email'));

        // Sincronizamos los productos en la tabla pivote
        $supplier->productos()->sync($request->input('productos', []));

        return redirect()->route('suppliers.index')->with('success', 'Proveedor actualizado.');
    }

    /**
     * Elimina el proveedor.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Proveedor eliminado.');
    }
}