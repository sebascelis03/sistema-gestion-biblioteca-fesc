<!DOCTYPE html>
<html>
<head>
    <title>{{ $titulo }}</title>
    <style>
        /* Estilos básicos para DomPDF */
        body { font-family: sans-serif; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .header h1 { color: #333; margin: 0; font-size: 20px; }
        .info { text-align: right; font-size: 10px; margin-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        .table th { background-color: #f2f2f2; color: #555; text-align: center; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8px; color: #999; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Sistema de Gestión de Biblioteca</h1>
        <h2>{{ $titulo }}</h2>
    </div>
    
    <div class="info">
        Generado el: {{ $fecha }}
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Posición</th>
                <th>Título del Libro</th>
                <th>Autor</th>
                <th>Total de Préstamos</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($libros as $index => $libro)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $libro->titulo }}</td>
                    <td>{{ $libro->autor }}</td>
                    <td style="text-align: center;">{{ $libro->total_prestamos }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No hay datos suficientes para generar el reporte.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Página 1 de 1.
    </div>

</body>
</html>