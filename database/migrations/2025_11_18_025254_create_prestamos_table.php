<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Define la tabla 'prestamos' con las relaciones y la lógica de fechas/multas.
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();

            // Claves Foráneas: ForeignId es el método preferido en Laravel
            $table->foreignId('libro_id')->constrained('libros')->onDelete('cascade');
            $table->foreignId('socio_id')->constrained('socios')->onDelete('cascade');

            $table->date('fecha_prestamo');
            $table->date('fecha_devolucion_prevista');
            $table->date('fecha_devolucion_real')->nullable();
            $table->decimal('multa_total', 8, 2)->default(0.00); // 8 dígitos en total, 2 decimales
            $table->string('estado')->default('Prestado'); // 'Prestado', 'Devuelto', 'Vencido'

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};