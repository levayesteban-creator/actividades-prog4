<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ... (Métodos index, create, etc., se mantienen sin cambios) ...

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos de entrada
        $request->validate([
            'title' => 'required|min:3|max:255', // Obligatorio, min 3 letras, máximo 255
        ]);

        // 2. Si pasa la validación, crea la tarea y la retorna
        return Task::create($request->all()); // Usamos 'Task::create' directamente
    }

    // ... (Métodos show, edit, update, destroy, etc., se mantienen sin cambios) ...

} // Fin de la clase TaskController
