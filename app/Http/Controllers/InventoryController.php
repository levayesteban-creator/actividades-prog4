<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Inicializa el constructor de consultas (query builder)
        $query = Inventory::query(); // Usamos Inventory::query() directamente

        // 2. Comprueba si hay un parámetro 'search' en la URL
        if ($request->has('search')) {
            // 3. Si existe, agrega la cláusula WHERE para filtrar
            // Busca coincidencias parciales (%) en el nombre del producto
            $query->where('product_name', 'like', '%' . $request->search . '%');
        }

        // 4. Ejecuta la consulta y retorna los resultados (JSON)
        return $query->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    // ... (El resto de los métodos se mantienen sin cambios: store, show, edit, update, destroy) ...

    public function store(Request $request)
    {
        //
    }

    public function show(Inventory $inventory)
    {
        //
    }

    public function edit(Inventory $inventory)
    {
        //
    }

    public function update(Request $request, Inventory $inventory)
    {
        //
    }

    public function destroy(Inventory $inventory)
    {
        //
    }
}
