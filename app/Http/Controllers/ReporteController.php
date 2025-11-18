<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // <-- ESTA LÍNEA ES LA SOLUCIÓN

class ReporteController extends Controller
{
    /**
     * Genera un reporte PDF de los libros más prestados.
     */
    public function librosMasPrestados()
    {
        // 1. Lógica de consulta
        $librosReporte = Libro::select('libros.titulo', 'libros.autor', DB::raw('count(prestamos.id) as total_prestamos'))
            ->join('prestamos', 'libros.id', '=', 'prestamos.libro_id')
            ->groupBy('libros.titulo', 'libros.autor')
            ->orderByDesc('total_prestamos')
            ->limit(10) 
            ->get();

        // 2. Datos para la vista
        $data = [
            'titulo' => 'Reporte de los 10 Libros Más Prestados',
            'fecha' => now()->format('d/m/Y H:i:s'),
            'libros' => $librosReporte,
        ];

        // 3. Generar el PDF
        // Esta línea ahora funcionará porque la clase 'Pdf' fue importada en la línea 7
        $pdf = Pdf::loadView('reportes.mas_prestados', $data); 

        // 4. Retornar el PDF para descarga
        return $pdf->download('reporte_libros_mas_prestados_' . now()->format('Ymd_His') . '.pdf');
    }
}