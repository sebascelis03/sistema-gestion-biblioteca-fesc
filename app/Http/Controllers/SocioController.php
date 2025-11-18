<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\Request;

class SocioController extends Controller
{
    /**
     * Muestra una lista de todos los Socios y maneja la búsqueda.
     */
    public function index()
    {
        $busqueda = request('busqueda');

        $socios = Socio::query()
            ->when($busqueda, function ($query, $busqueda) {
                // Filtro por nombre, apellido o email
                $query->where('nombre', 'like', "%{$busqueda}%")
                      ->orWhere('apellido', 'like', "%{$busqueda}%")
                      ->orWhere('email', 'like', "%{$busqueda}%");
            })
            ->orderBy('apellido', 'asc')
            ->paginate(10); 

        return view('socios.index', compact('socios'));
    }

    /**
     * Muestra el formulario para crear un nuevo socio.
     */
    public function create()
    {
        return view('socios.create');
    }

    /**
     * Almacena un nuevo socio en la base de datos con validación.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:socios,email|max:255', // Email debe ser único en la tabla 'socios'
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'membresia' => 'required|in:Activa,Inactiva,Suspendida',
        ]);

        Socio::create($request->all());

        return redirect()->route('socios.index')->with('success', 'Socio "' . $request->nombre . ' ' . $request->apellido . '" registrado exitosamente.');
    }

    // El método show() no es estrictamente necesario para el CRUD básico
    public function show(Socio $socio) { 
        return view('socios.show', compact('socio')); 
    }

    /**
     * Muestra el formulario para editar un socio.
     */
    public function edit(Socio $socio)
    {
        return view('socios.edit', compact('socio'));
    }

    /**
     * Actualiza el socio en la base de datos.
     */
    public function update(Request $request, Socio $socio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            // El email debe ser único, excluyendo el email actual del socio
            'email' => 'required|email|max:255|unique:socios,email,' . $socio->id, 
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'membresia' => 'required|in:Activa,Inactiva,Suspendida',
        ]);

        $socio->update($request->all());

        return redirect()->route('socios.index')->with('success', 'Socio "' . $socio->nombre . ' ' . $socio->apellido . '" actualizado exitosamente.');
    }

    /**
     * Elimina el socio de la base de datos.
     */
    public function destroy(Socio $socio)
    {
        // Consideración: se debería validar que el socio no tenga préstamos activos antes de eliminar.
        $socio->delete();
        return redirect()->route('socios.index')->with('success', 'Socio eliminado exitosamente.');
    }
}