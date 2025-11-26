<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos - Laravel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 3px solid #e74c3c;
        }
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .producto-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .producto-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .producto-nombre {
            font-size: 1.4em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .producto-descripcion {
            color: #666;
            line-height: 1.5;
            margin-bottom: 15px;
            text-align: justify;
        }
        .producto-precio {
            font-size: 1.3em;
            font-weight: bold;
            color: #e74c3c;
            text-align: right;
        }
        .no-productos {
            text-align: center;
            color: #666;
            font-style: italic;
            margin: 40px 0;
        }
        .nav-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .nav-link:hover {
            color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/" class="nav-link">← Volver al inicio</a>
        
        <h1>Lista de Productos</h1>
        
        @if($productos->count() > 0)
            <div class="productos-grid">
                @foreach($productos as $producto)
                    <div class="producto-card">
                        <div class="producto-nombre">{{ $producto->nombre }}</div>
                        <div class="producto-descripcion">{{ $producto->descripcion }}</div>
                        <div class="producto-precio">${{ number_format($producto->precio, 2) }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-productos">
                No hay productos disponibles en este momento.
            </div>
        @endif
        
        <div style="margin-top: 30px; text-align: center; color: #666; font-size: 0.9em;">
            Total de productos: {{ $productos->count() }}
        </div>
    </div>
</body>
</html>