@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-2xl rounded-xl">
    <header class="mb-8 border-b pb-4">
        <h1 class="text-3xl font-extrabold text-indigo-700 flex items-center">
            <i class="fas fa-edit mr-3 text-indigo-500"></i> Editar Libro: {{ $libro->titulo }}
        </h1>
    </header>

    <!-- El formulario usa el método POST, pero Laravel lo intercepta con @method('PUT') -->
    <form action="{{ route('libros.update', $libro->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Título y Autor -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">Título (*)</label>
                    <input type="text" name="titulo" id="titulo" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('titulo') border-red-500 @enderror" 
                           value="{{ old('titulo', $libro->titulo) }}" required>
                    @error('titulo')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="autor" class="block text-sm font-medium text-gray-700 mb-1">Autor (*)</label>
                    <input type="text" name="autor" id="autor" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('autor') border-red-500 @enderror" 
                           value="{{ old('autor', $libro->autor) }}" required>
                    @error('autor')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Editorial y Categoría -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="editorial" class="block text-sm font-medium text-gray-700 mb-1">Editorial (*)</label>
                    <input type="text" name="editorial" id="editorial" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('editorial') border-red-500 @enderror" 
                           value="{{ old('editorial', $libro->editorial) }}" required>
                    @error('editorial')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="categoria" class="block text-sm font-medium text-gray-700 mb-1">Categoría (*)</label>
                    <input type="text" name="categoria" id="categoria" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('categoria') border-red-500 @enderror" 
                           value="{{ old('categoria', $libro->categoria) }}" required>
                    @error('categoria')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Estado y Foto Actual -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div>
                    <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado (*)</label>
                    <select name="estado" id="estado" 
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 @error('estado') border-red-500 @enderror" required>
                        <!-- Usamos old() y el valor actual del libro para mantener el dato correcto -->
                        <option value="Disponible" {{ old('estado', $libro->estado) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="Prestado" {{ old('estado', $libro->estado) == 'Prestado' ? 'selected' : '' }}>Prestado</option>
                        <option value="Extraviado" {{ old('estado', $libro->estado) == 'Extraviado' ? 'selected' : '' }}>Extraviado</option>
                    </select>
                    @error('estado')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Cambiar Foto</label>
                    <input type="file" name="foto" id="foto" accept="image/*"
                           class="w-full p-3 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer @error('foto') border-red-500 @enderror">
                    @error('foto')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Foto Actual (Si existe) -->
            @if($libro->foto)
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Actual</label>
                <img src="{{ asset('storage/' . $libro->foto) }}" alt="Portada actual" class="w-24 h-32 object-cover rounded-lg shadow-md border border-gray-200">
            </div>
            @endif
        </div>
        
        <!-- Botones de Acción -->
        <div class="flex justify-end mt-10 space-x-4 border-t pt-6">
            <a href="{{ route('libros.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Cancelar
            </a>
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 transform hover:scale-105 flex items-center">
                <i class="fas fa-save mr-2"></i> Actualizar Libro
            </button>
        </div>
    </form>
</div>
@endsection