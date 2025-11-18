<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Libro;
use App\Models\Socio;
use Illuminate\Http\Request;
use Carbon\Carbon; // Importamos Carbon para manejo avanzado de fechas

class PrestamoController extends Controller
{
    /**
     * Muestra la lista de préstamos, incluyendo activos, devueltos y vencidos.
     */
    public function index()
    {
        // 1. Obtener filtros y búsqueda
        $filtro = request('filtro', 'activos'); // 'activos', 'devueltos', 'todos'
        $busqueda = request('busqueda');
        
        $query = Prestamo::with(['socio', 'libro'])->orderBy('fecha_prestamo', 'desc');

        // 2. Aplicar filtros de estado
        if ($filtro == 'activos') {
            $query->whereNull('fecha_devolucion_real'); // Préstamos no devueltos
        } elseif ($filtro == 'devueltos') {
            $query->whereNotNull('fecha_devolucion_real');
        }
        
        // 3. Aplicar búsqueda (por nombre de socio o título de libro)
        if ($busqueda) {
             $query->whereHas('socio', function ($q) use ($busqueda) {
                    $q->where('nombre', 'like', "%{$busqueda}%")
                      ->orWhere('apellido', 'like', "%{$busqueda}%");
                })
                ->orWhereHas('libro', function ($q) use ($busqueda) {
                    $q->where('titulo', 'like', "%{$busqueda}%");
                });
        }
        
        // 4. Paginación y retorno
        $prestamos = $query->paginate(10);

        return view('prestamos.index', compact('prestamos', 'filtro'));
    }

    /**
     * Muestra el formulario para crear un préstamo.
     */
    public function create()
    {
        // Solo socios con membresía activa
        $socios = Socio::where('membresia', 'Activa')->orderBy('apellido')->get();
        // Solo libros disponibles
        $libros = Libro::where('estado', 'Disponible')->orderBy('titulo')->get();

        return view('prestamos.create', compact('socios', 'libros'));
    }

    /**
     * Almacena un nuevo préstamo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'libro_id' => 'required|exists:libros,id',
        ]);
        
        // 1. Verificar disponibilidad del libro
        $libro = Libro::findOrFail($request->libro_id);
        if ($libro->estado != 'Disponible') {
            return back()->withInput()->withErrors(['libro_id' => 'El libro seleccionado no está disponible para préstamo.']);
        }
        
        // 2. Definir fechas (7 días de plazo por defecto)
        $fecha_prestamo = Carbon::now();
        $fecha_devolucion_prevista = $fecha_prestamo->copy()->addDays(7); 
        
        // 3. Crear el préstamo
        Prestamo::create([
            'socio_id' => $request->socio_id,
            'libro_id' => $request->libro_id,
            'fecha_prestamo' => $fecha_prestamo,
            'fecha_devolucion_prevista' => $fecha_devolucion_prevista,
            'estado' => 'Prestado',
        ]);
        
        // 4. Actualizar el estado del libro a 'Prestado'
        $libro->update(['estado' => 'Prestado']);

        return redirect()->route('prestamos.index')->with('success', 'Préstamo registrado. Fecha de devolución prevista: ' . $fecha_devolucion_prevista->format('d/m/Y'));
    }
    
    /**
     * Procesa la devolución de un libro y calcula la multa.
     * Este método reemplaza a update() para manejar la lógica de negocio.
     */
    public function devolver(Prestamo $prestamo)
    {
        // 1. Evitar doble devolución
        if ($prestamo->fecha_devolucion_real) {
            return back()->with('error', 'Este préstamo ya fue marcado como devuelto.');
        }

        $fecha_devolucion_real = Carbon::now();
        $dias_retraso = 0;
        $multa = 0.0;
        
        $fecha_prevista = Carbon::parse($prestamo->fecha_devolucion_prevista); 
        
        // 2. Cálculo automático de multas (Criterio Único)
        if ($fecha_devolucion_real->greaterThan($fecha_prevista)) {
            $dias_retraso = $fecha_devolucion_real->diffInDays($fecha_prevista);
            $costo_por_dia = 1.00; // Multa de $1.00 por día
            $multa = $dias_retraso * $costo_por_dia;
        }

        // 3. Actualizar el registro de préstamo
        $prestamo->update([
            'fecha_devolucion_real' => $fecha_devolucion_real,
            'multa_total' => $multa, 
            'estado' => $multa > 0 ? 'Vencido' : 'Devuelto', 
        ]);

        // 4. Actualizar el estado del libro a 'Disponible'
        $prestamo->libro->update(['estado' => 'Disponible']);

        $mensaje = 'Devolución procesada. ';
        if ($multa > 0) {
             $mensaje .= "¡ATENCIÓN! El préstamo tenía {$dias_retraso} días de retraso. Se aplicó una multa de $ {$multa}.";
        } else {
             $mensaje .= "Devolución a tiempo, sin multas.";
        }
        
        return redirect()->route('prestamos.index')->with('success', $mensaje);
    }
    
    // El método update(Request $request, Prestamo $prestamo) se omite aquí 
    // porque la lógica de edición/actualización de un préstamo activo es compleja 
    // y se centra en la función "devolver" para cumplir los requisitos de la tarea.
    public function update(Request $request, Prestamo $prestamo)
    {
        return redirect()->route('prestamos.index')->with('error', 'La edición directa de préstamos está restringida. Use el botón "Devolver".');
    }

    /**
     * Elimina un registro de préstamo.
     */
    public function destroy(Prestamo $prestamo)
    {
        // Si el préstamo NO ha sido devuelto, actualizamos el libro a 'Disponible'
        if (!$prestamo->fecha_devolucion_real) {
            // Aseguramos que el libro exista antes de intentar actualizar
            if ($prestamo->libro) {
                $prestamo->libro->update(['estado' => 'Disponible']);
            }
        }

        $prestamo->delete();
        return redirect()->route('prestamos.index')->with('success', 'Registro de préstamo eliminado.');
    }

    /**
     * Muestra el formulario para editar un préstamo. (Innecesario por la lógica de devolución)
     */
    public function edit(Prestamo $prestamo)
    {
        return redirect()->route('prestamos.index')->with('error', 'Acceso denegado a edición. Use el flujo de devolución.');
    }
    
    /**
     * Muestra los detalles de un préstamo específico.
     */
    public function show(Prestamo $prestamo)
    {
        return view('prestamos.show', compact('prestamo'));
    }
}