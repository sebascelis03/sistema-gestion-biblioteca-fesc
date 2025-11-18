<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Socio;
use App\Models\Libro;
use App\Models\Prestamo;
use Carbon\Carbon;

class BibliotecaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear un Socio
        $socio = Socio::create([
            'nombre' => 'María',
            'apellido' => 'García',
            'email' => 'maria.garcia@fesc.com',
            'telefono' => '3001234567',
            'direccion' => 'Calle 10 # 5-20',
            'membresia' => 'Activa',
        ]);

        // 2. Crear Libros
        $libro1 = Libro::create([
            'titulo' => 'Introducción a Laravel',
            'autor' => 'Juan Pérez',
            'editorial' => 'TechBooks',
            'categoria' => 'Programación',
            'estado' => 'Prestado', // Inicialmente prestado para el seeder
            'foto' => null,
        ]);
        
        $libro2 = Libro::create([
            'titulo' => 'Bases de Datos con MySQL',
            'autor' => 'Ana López',
            'editorial' => 'DataPub',
            'categoria' => 'Base de Datos',
            'estado' => 'Disponible', // Este queda disponible
            'foto' => null,
        ]);

        $libro3 = Libro::create([
            'titulo' => 'Diseño Web con Tailwind',
            'autor' => 'Carlos Ruiz',
            'editorial' => 'FrontEndPress',
            'categoria' => 'Diseño',
            'estado' => 'Disponible', 
            'foto' => null,
        ]);


        // 3. Crear Préstamo (con retraso para probar la multa)
        // Usamos Carbon para simular un préstamo que debía devolverse hace 5 días
        $fecha_devolucion_prevista_vencida = Carbon::now()->subDays(5);
        $fecha_prestamo_inicio = $fecha_devolucion_prevista_vencida->subDays(7); // Fecha de inicio hace 12 días

        Prestamo::create([
            'socio_id' => $socio->id,
            'libro_id' => $libro1->id,
            'fecha_prestamo' => $fecha_prestamo_inicio,
            'fecha_devolucion_prevista' => $fecha_devolucion_prevista_vencida,
            'multa_total' => 0.00,
            'estado' => 'Prestado',
        ]);
    }
}