@extends('layouts.app')

@section('content')
<div class="p-6 bg-white shadow-xl rounded-xl">
    <header class="flex justify-between items-center mb-6 border-b pb-4">
        <h1 class="text-3xl font-bold text-blue-800 flex items-center">
            <i class="fas fa-book mr-3 text-blue-500"></i> Gestión de Libros
        </h1>
        <a href="{{ route('libros.create') }}" 
           class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-105 flex items-center">
            <i class="fas fa-plus mr-2"></i> Nuevo Libro
        </a>
    </header>

    <!-- Barra de Búsqueda y Filtros -->
    <form action="{{ route('libros.index') }}" method="GET" class="mb-8">
        <div class="flex flex-wrap space-y-4 md:space-y-0 md:flex-nowrap md:space-x-4">
            <input type="text" name="busqueda" placeholder="Buscar por Título, Autor o Categoría..." 
                   class="flex-grow p-3 border-2 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 shadow-sm" 
                   value="{{ request('busqueda') }}">
            
            <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                <i class="fas fa-search mr-2"></i> Buscar
            </button>
            
            @if(request('busqueda'))
            <a href="{{ route('libros.index') }}" class="w-full md:w-auto bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                Limpiar
            </a>
            @endif
        </div>
    </form>

    <!-- Mensajes de Éxito -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tabla de Libros -->
    <div class="overflow-x-auto bg-gray-50 rounded-xl shadow-inner">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Foto</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Autor / Editorial</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Categoría</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($libros as $libro)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($libro->foto)
                                <img src="{{ asset('storage/' . $libro->foto) }}" alt="Portada" class="w-10 h-14 object-cover rounded shadow">
                            @else
                                <div class="w-10 h-14 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">
                                    N/A
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $libro->titulo }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $libro->autor }} 
                            <div class="text-xs text-gray-500">Ed: {{ $libro->editorial }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $libro->categoria }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @php
                                $color = [
                                    'Disponible' => 'bg-green-100 text-green-800',
                                    'Prestado' => 'bg-yellow-100 text-yellow-800',
                                    'Extraviado' => 'bg-red-100 text-red-800',
                                ][$libro->estado] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                {{ $libro->estado }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('libros.edit', $libro->id) }}" class="text-indigo-600 hover:text-indigo-900 transition duration-150 mr-3" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <!-- Botón de Eliminar usando la clase delete-button para el modal JS -->
                            <form action="{{ route('libros.destroy', $libro->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button text-red-600 hover:text-red-900 transition duration-150" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            No se encontraron libros. ¡Añade uno nuevo!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="mt-6">
        {{ $libros->links() }}
    </div>
</div>
@endsection