<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // NECESARIO para manejar las fotos

class LibroController extends Controller
{
    /**
     * Muestra una lista de todos los Libros y maneja la búsqueda.
     */
    public function index()
    {
        $busqueda = request('busqueda');
        
        $libros = Libro::query()
            ->when($busqueda, function ($query, $busqueda) {
                // Filtro por título o autor
                $query->where('titulo', 'like', "%{$busqueda}%")
                      ->orWhere('autor', 'like', "%{$busqueda}%");
            })
            ->orderBy('titulo', 'asc')
            ->paginate(10); // Paginación de 10 elementos por página

        return view('libros.index', compact('libros'));
    }

    /**
     * Muestra el formulario para crear un nuevo libro.
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * Almacena un nuevo libro en la base de datos.
     */
    public function store(Request $request)
    {
        // Validación de datos
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'estado' => 'required|in:Disponible,Prestado,Extraviado',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // 2MB máximo
        ]);

        $data = $request->except('foto');

        // Manejar la carga de la imagen
        if ($request->hasFile('foto')) {
            // Guardamos la imagen en 'storage/app/public/libros_fotos'
            $data['foto'] = $request->file('foto')->store('libros_fotos', 'public');
        }

        Libro::create($data);

        return redirect()->route('libros.index')->with('success', '¡Libro "' . $request->titulo . '" creado exitosamente!');
    }

    /**
     * Muestra el formulario para editar un libro.
     */
    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    /**
     * Actualiza el libro en la base de datos.
     */
    public function update(Request $request, Libro $libro)
    {
        // Validación de datos, excluyendo el 'unique' ya que estamos actualizando
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'estado' => 'required|in:Disponible,Prestado,Extraviado',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except('foto');

        // 1. Manejar la Foto: Si se sube una nueva
        if ($request->hasFile('foto')) {
            // Eliminar la foto anterior si existe
            if ($libro->foto) {
                Storage::disk('public')->delete($libro->foto);
            }
            
            // Guardar la nueva foto
            $data['foto'] = $request->file('foto')->store('libros_fotos', 'public');
        }

        // 2. Actualizar el registro
        $libro->update($data);

        return redirect()->route('libros.index')->with('success', '¡Libro "' . $libro->titulo . '" actualizado exitosamente!');
    }

    /**
     * Elimina el libro de la base de datos.
     */
    public function destroy(Libro $libro)
    {
        // Eliminar la foto asociada del storage si existe
        if ($libro->foto) {
            Storage::disk('public')->delete($libro->foto);
        }
        
        // Eliminar el registro del libro
        $libro->delete();

        return redirect()->route('libros.index')->with('success', 'Libro eliminado exitosamente.');
    }
}