<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Biblioteca - FESC</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Configuración para usar iconos (Font Awesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJ8u7V+k49T/2YlHA8uYw/zD2wJ/D8+mGz/B8Wd0L6cE9u/P9P1y5bFq6gB2w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Barra de Navegación -->
    <nav class="bg-blue-600 p-4 shadow-lg sticky top-0 z-10">
        <div class="container mx-auto flex flex-wrap justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-white tracking-wider hover:text-blue-200 transition duration-150">
                <i class="fas fa-book-reader mr-2"></i> Biblioteca FESC
            </a>
            <div class="flex space-x-4 mt-2 md:mt-0">
                <a href="{{ route('libros.index') }}" class="text-white hover:text-blue-200 transition duration-150 py-2 px-3 rounded-lg hover:bg-blue-700 font-medium">
                    <i class="fas fa-book"></i> Libros
                </a>
                <a href="{{ route('socios.index') }}" class="text-white hover:text-blue-200 transition duration-150 py-2 px-3 rounded-lg hover:bg-blue-700 font-medium">
                    <i class="fas fa-users"></i> Socios
                </a>
                <a href="{{ route('prestamos.index') }}" class="text-white hover:text-blue-200 transition duration-150 py-2 px-3 rounded-lg hover:bg-blue-700 font-medium">
                    <i class="fas fa-exchange-alt"></i> Préstamos
                </a>
                <!-- Botón de Reporte PDF -->
                <a href="{{ route('reportes.mas_prestados') }}" target="_blank" class="bg-yellow-400 text-gray-900 hover:bg-yellow-500 transition duration-150 py-2 px-3 rounded-lg font-bold flex items-center shadow-md">
                    <i class="fas fa-file-pdf mr-1"></i> Reporte
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal (Aquí se inyectará el contenido de cada vista) -->
    <main class="py-8 flex-grow">
        <div class="container mx-auto px-4">
            @yield('content')
        </div>
    </main>

    <!-- Pie de Página Sencillo -->
    <footer class="mt-auto py-4 text-center text-sm text-gray-500 border-t border-gray-200 bg-white">
        &copy; {{ date('Y') }} Sistema de Gestión de Biblioteca. Desarrollado con Laravel y Tailwind CSS.
    </footer>

</body>
</html>