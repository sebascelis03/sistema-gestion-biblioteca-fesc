@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-2xl rounded-xl">
    <header class="mb-8 border-b pb-4">
        <h1 class="text-3xl font-extrabold text-indigo-700 flex items-center">
            <i class="fas fa-edit mr-3 text-indigo-500"></i> Editar Socio: {{ $socio->nombre }}
        </h1>
    </header>

    <form action="{{ route('socios.update', $socio->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Nombre y Apellido -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre (*)</label>
                    <input type="text" name="nombre" id="nombre" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 @error('nombre') border-red-500 @enderror" 
                           value="{{ old('nombre', $socio->nombre) }}" required>
                    @error('nombre')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="apellido" class="block text-sm font-medium text-gray-700 mb-1">Apellido (*)</label>
                    <input type="text" name="apellido" id="apellido" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 @error('apellido') border-red-500 @enderror" 
                           value="{{ old('apellido', $socio->apellido) }}" required>
                    @error('apellido')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Email y Teléfono -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email (*)</label>
                    <input type="email" name="email" id="email" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 @error('email') border-red-500 @enderror" 
                           value="{{ old('email', $socio->email) }}" required>
                    @error('email')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="telefono" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 @error('telefono') border-red-500 @enderror" 
                           value="{{ old('telefono', $socio->telefono) }}">
                    @error('telefono')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Dirección y Membresía -->
            <div>
                <label for="direccion" class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                <input type="text" name="direccion" id="direccion" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 @error('direccion') border-red-500 @enderror" 
                       value="{{ old('direccion', $socio->direccion) }}">
                @error('direccion')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="membresia" class="block text-sm font-medium text-gray-700 mb-1">Estado de Membresía (*)</label>
                <select name="membresia" id="membresia" 
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 @error('membresia') border-red-500 @enderror" required>
                    <option value="Activa" {{ old('membresia', $socio->membresia) == 'Activa' ? 'selected' : '' }}>Activa</option>
                    <option value="Inactiva" {{ old('membresia', $socio->membresia) == 'Inactiva' ? 'selected' : '' }}>Inactiva</option>
                    <option value="Suspendida" {{ old('membresia', $socio->membresia) == 'Suspendida' ? 'selected' : '' }}>Suspendida</option>
                </select>
                @error('membresia')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <!-- Botones de Acción -->
        <div class="flex justify-end mt-10 space-x-4 border-t pt-6">
            <a href="{{ route('socios.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Cancelar
            </a>
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 transform hover:scale-105 flex items-center">
                <i class="fas fa-save mr-2"></i> Actualizar Socio
            </button>
        </div>
    </form>
</div>
@endsection