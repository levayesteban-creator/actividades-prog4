<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\Response; // Importamos la clase Response

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    // ... (El resto de los métodos se mantienen sin cambios: create, store, etc.) ...

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Report $report)
    {
        //
    }

    public function edit(Report $report)
    {
        //
    }

    public function update(Request $request, Report $report)
    {
        //
    }

    public function destroy(Report $report)
    {
        //
    }

    /**
     * Exporta los datos de los reportes en formato CSV (simulado).
     */
    public function export()
    {
        // Simulación: Retorna un texto plano como si fuera un CSV
        return response("Titulo,Contenido\nReporte 1,Datos...\nReporte 2,Más Datos...", 200)
                ->header('Content-Type', 'text/csv')
                // La cabecera Content-Disposition fuerza al navegador a descargar el archivo
                ->header('Content-Disposition', 'attachment; filename="reporte_de_fecha_' . now()->format('Ymd_His') . '.csv"');
    }
}
