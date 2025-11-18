@extends('layouts.app')

@section('content')
<div class="p-6 bg-white shadow-xl rounded-xl">
    <header class="flex justify-between items-center mb-6 border-b pb-4">
        <h1 class="text-3xl font-extrabold text-purple-800 flex items-center">
            <i class="fas fa-exchange-alt mr-3 text-purple-500"></i> Gestión de Préstamos
        </h1>
        <a href="{{ route('prestamos.create') }}" 
           class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:scale-105 flex items-center">
            <i class="fas fa-plus mr-2"></i> Nuevo Préstamo
        </a>
    </header>

    <!-- Filtros y Búsqueda -->
    <div class="flex flex-wrap items-center justify-between mb-8 space-y-4 md:space-y-0">
        <!-- Filtro por Estado -->
        <div class="flex space-x-2">
            <a href="{{ route('prestamos.index', ['filtro' => 'activos']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium transition duration-150 {{ $filtro == 'activos' ? 'bg-purple-600 text-white shadow-md' : 'bg-gray-200 text-gray-700 hover:bg-purple-100' }}">
                Préstamos Activos
            </a>
            <a href="{{ route('prestamos.index', ['filtro' => 'devueltos']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium transition duration-150 {{ $filtro == 'devueltos' ? 'bg-purple-600 text-white shadow-md' : 'bg-gray-200 text-gray-700 hover:bg-purple-100' }}">
                Préstamos Devueltos
            </a>
            <a href="{{ route('prestamos.index', ['filtro' => 'todos']) }}" 
               class="px-4 py-2 rounded-lg text-sm font-medium transition duration-150 {{ $filtro == 'todos' ? 'bg-purple-600 text-white shadow-md' : 'bg-gray-200 text-gray-700 hover:bg-purple-100' }}">
                Todos
            </a>
        </div>

        <!-- Búsqueda -->
        <form action="{{ route('prestamos.index') }}" method="GET" class="flex space-x-2">
            <input type="hidden" name="filtro" value="{{ $filtro }}">
            <input type="text" name="busqueda" placeholder="Buscar Socio o Libro..." 
                   class="p-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500" 
                   value="{{ request('busqueda') }}">
            <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white p-2 rounded-lg">
                <i class="fas fa-search"></i>
            </button>
            @if(request('busqueda'))
            <a href="{{ route('prestamos.index', ['filtro' => $filtro]) }}" class="bg-gray-400 hover:bg-gray-500 text-white p-2 rounded-lg">
                <i class="fas fa-times"></i>
            </a>
            @endif
        </form>
    </div>

    <!-- Mensajes de Éxito/Error -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Tabla de Préstamos -->
    <div class="overflow-x-auto bg-gray-50 rounded-xl shadow-inner">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-purple-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Libro</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Socio</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha Préstamo</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Devolución Prevista</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Multa</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($prestamos as $prestamo)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $prestamo->libro->titulo }}
                            <div class="text-xs text-gray-500">Autor: {{ $prestamo->libro->autor }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $prestamo->socio->nombre }} {{ $prestamo->socio->apellido }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium 
                            {{ $prestamo->estado == 'Prestado' && \Carbon\Carbon::parse($prestamo->fecha_devolucion_prevista)->isPast() ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                            {{ \Carbon\Carbon::parse($prestamo->fecha_devolucion_prevista)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-700">
                            ${{ number_format($prestamo->multa_total, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @php
                                $color = [
                                    'Prestado' => 'bg-yellow-100 text-yellow-800',
                                    'Devuelto' => 'bg-green-100 text-green-800',
                                    'Vencido' => 'bg-red-100 text-red-800',
                                ][$prestamo->estado] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                {{ $prestamo->estado }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            @if(!$prestamo->fecha_devolucion_real)
                                <!-- Formulario para la acción DEVOLVER -->
                                <form action="{{ route('prestamos.devolver', $prestamo->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Confirmar la devolución de este libro?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-1 px-3 rounded-lg shadow-sm transition duration-150 text-xs flex items-center">
                                        <i class="fas fa-check-circle mr-1"></i> Devolver
                                    </button>
                                </form>
                            @else
                                <span class="text-green-600 text-xs font-semibold">Devuelto el: {{ \Carbon\Carbon::parse($prestamo->fecha_devolucion_real)->format('d/m/Y') }}</span>
                            @endif
                            
                            <!-- Opción para Eliminar el Registro de Préstamo (siempre disponible) -->
                            <form action="{{ route('prestamos.destroy', $prestamo->id) }}" method="POST" class="inline-block ml-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button text-gray-400 hover:text-red-600 transition duration-150" title="Eliminar Registro">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No se encontraron registros de préstamos con este filtro.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="mt-6">
        {{ $prestamos->links() }}
    </div>
</div>
@endsection