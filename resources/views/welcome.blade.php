<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asignación 2 | Laravel - Capa de Persistencia</title>
    
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px; 
            background-color: #f8f9fa; 
            color: #333; 
            margin: 0;
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { 
            color: #e74c3c; 
            margin-bottom: 30px; 
            border-bottom: 3px solid #eee; 
            padding-bottom: 15px;
            text-align: center;
        }
        .description {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #3498db;
        }
        .btn {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 10px;
            transition: background-color 0.3s;
            text-align: center;
        }
        .btn:hover {
            background-color: #2980b9;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .feature {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #27ae60;
        }
        .feature h3 {
            color: #27ae60;
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Asignación 2: Capa de Persistencia en Laravel</h1>
        
        <div class="description">
            <p><strong>Objetivo completado:</strong> Hemos implementado exitosamente la capa de persistencia de datos en Laravel, incluyendo:</p>
            <ul>
                <li>Configuración de base de datos SQLite</li>
                <li>Creación de migración para tabla 'productos'</li>
                <li>Modelo Eloquent 'Producto'</li>
                <li>Seeder con datos de prueba</li>
                <li>Controlador y rutas</li>
                <li>Vista con bucle @foreach</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="/productos" class="btn">
                📦 Ver Lista de Productos
            </a>
        </div>

        <div class="features">
            <div class="feature">
                <h3>✅ Base de Datos</h3>
                <p>SQLite configurado y funcionando correctamente con migraciones ejecutadas.</p>
            </div>
            <div class="feature">
                <h3>✅ Modelo Eloquent</h3>
                <p>Modelo 'Producto' creado para interactuar con la tabla 'productos'.</p>
            </div>
            <div class="feature">
                <h3>✅ Datos de Prueba</h3>
                <p>4 productos de ejemplo insertados usando ProductoSeeder.</p>
            </div>
            <div class="feature">
                <h3>✅ Vista Dinámica</h3>
                <p>Vista Blade con bucle @foreach para mostrar productos de la base de datos.</p>
            </div>
        </div>
        
    </div>
</body>
</html>