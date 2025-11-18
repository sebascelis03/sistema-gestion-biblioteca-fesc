@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white shadow-2xl rounded-xl">
    <header class="mb-8 border-b pb-4">
        <h1 class="text-3xl font-extrabold text-purple-700 flex items-center">
            <i class="fas fa-handshake mr-3 text-purple-500"></i> Registrar Nuevo Préstamo
        </h1>
    </header>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">¡Error!</strong>
            <span class="block sm:inline">Por favor, corrige los siguientes errores:</span>
            <ul class="mt-1 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('prestamos.store') }}" method="POST">
        @csrf

        <div class="space-y-6">
            <!-- Selector de Socio -->
            <div>
                <label for="socio_id" class="block text-sm font-medium text-gray-700 mb-1">Socio (*)</label>
                <select name="socio_id" id="socio_id" 
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 @error('socio_id') border-red-500 @enderror" required>
                    <option value="">-- Seleccione un Socio --</option>
                    @foreach ($socios as $socio)
                        <option value="{{ $socio->id }}" {{ old('socio_id') == $socio->id ? 'selected' : '' }}>
                            {{ $socio->apellido }}, {{ $socio->nombre }} ({{ $socio->email }})
                        </option>
                    @endforeach
                </select>
                @error('socio_id')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Selector de Libro -->
            <div>
                <label for="libro_id" class="block text-sm font-medium text-gray-700 mb-1">Libro Disponible (*)</label>
                <select name="libro_id" id="libro_id" 
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 @error('libro_id') border-red-500 @enderror" required>
                    <option value="">-- Seleccione un Libro --</option>
                    @foreach ($libros as $libro)
                        <option value="{{ $libro->id }}" {{ old('libro_id') == $libro->id ? 'selected' : '' }}>
                            {{ $libro->titulo }} (Autor: {{ $libro->autor }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Solo se muestran libros con estado "Disponible".</p>
                @error('libro_id')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <p class="text-sm text-gray-600 border-t pt-4">El plazo de devolución por defecto será de 7 días, calculado automáticamente.</p>

        </div>
        
        <!-- Botones de Acción -->
        <div class="flex justify-end mt-10 space-x-4 border-t pt-6">
            <a href="{{ route('prestamos.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Cancelar
            </a>
            <button type="submit" 
                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 transform hover:scale-105 flex items-center">
                <i class="fas fa-plus mr-2"></i> Registrar Préstamo
            </button>
        </div>
    </form>
</div>
@endsection