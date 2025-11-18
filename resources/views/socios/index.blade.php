@extends('layouts.app')

@section('content')
<div class="p-6 bg-white shadow-xl rounded-xl">
    <header class="flex justify-between items-center mb-6 border-b pb-4">
        <h1 class="text-3xl font-extrabold text-teal-800 flex items-center">
            <i class="fas fa-users mr-3 text-teal-500"></i> Gestión de Socios
        </h1>
        <a href="{{ route('socios.create') }}" 
           class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-105 flex items-center">
            <i class="fas fa-user-plus mr-2"></i> Nuevo Socio
        </a>
    </header>

    <!-- Barra de Búsqueda -->
    <form action="{{ route('socios.index') }}" method="GET" class="mb-8">
        <div class="flex flex-wrap space-y-4 md:space-y-0 md:flex-nowrap md:space-x-4">
            <input type="text" name="busqueda" placeholder="Buscar por Nombre, Apellido o Email..." 
                   class="flex-grow p-3 border-2 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 shadow-sm" 
                   value="{{ request('busqueda') }}">
            <button type="submit" class="w-full md:w-auto bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                <i class="fas fa-search mr-2"></i> Buscar
            </button>
            @if(request('busqueda'))
            <a href="{{ route('socios.index') }}" class="w-full md:w-auto bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                Limpiar
            </a>
            @endif
        </div>
    </form>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tabla de Socios -->
    <div class="overflow-x-auto bg-gray-50 rounded-xl shadow-inner">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-teal-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nombre Completo</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contacto</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Membresía</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($socios as $socio)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $socio->nombre }} {{ $socio->apellido }}
                            <div class="text-xs text-gray-500 mt-1">Dir: {{ $socio->direccion }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <i class="fas fa-envelope mr-1"></i> {{ $socio->email }}<br>
                            <i class="fas fa-phone mr-1"></i> {{ $socio->telefono ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @php
                                $color = [
                                    'Activa' => 'bg-green-100 text-green-800',
                                    'Inactiva' => 'bg-gray-100 text-gray-800',
                                    'Suspendida' => 'bg-red-100 text-red-800',
                                ][$socio->membresia] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                {{ $socio->membresia }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('socios.edit', $socio->id) }}" class="text-indigo-600 hover:text-indigo-900 transition duration-150 mr-3" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('socios.destroy', $socio->id) }}" method="POST" class="inline-block">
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
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            No se encontraron socios. (Prueba ejecutando 'php artisan db:seed')
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $socios->links() }}
    </div>
</div>
@endsection