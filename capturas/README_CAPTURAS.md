# 📸 Guía para Capturas de Pantalla

## Capturas Requeridas para la Entrega

Para completar la documentación de la asignación, necesitas tomar las siguientes capturas de pantalla:

### 1. Página Principal (/)
- **URL**: http://127.0.0.1:8000
- **Nombre del archivo**: `pagina-principal.png`
- **Contenido**: Mostrar la página de bienvenida con el enlace a productos

### 2. Lista de Productos (/productos)
- **URL**: http://127.0.0.1:8000/productos
- **Nombre del archivo**: `productos-desktop.png`
- **Contenido**: Vista completa de la lista de productos en escritorio

### 3. Vista Mobile de Productos
- **URL**: http://127.0.0.1:8000/productos
- **Nombre del archivo**: `productos-mobile.png`
- **Contenido**: Usar herramientas de desarrollador para simular vista móvil

### 4. Navegación entre Páginas
- **Nombre del archivo**: `navegacion.png`
- **Contenido**: Captura mostrando la navegación entre páginas

### 5. Verificación de Base de Datos (Opcional)
- **Herramienta**: Cualquier visualizador SQLite o phpMyAdmin
- **Nombre del archivo**: `base-datos.png`
- **Contenido**: Mostrar los registros en la tabla productos

## Instrucciones para Tomar las Capturas

1. **Asegúrate de que el servidor esté corriendo**:
   ```bash
   php artisan serve
   ```

2. **Usa herramientas de captura**:
   - Windows: Win + Shift + S (Recorte de pantalla)
   - macOS: Cmd + Shift + 4
   - Extensiones del navegador como "Full Page Screen Capture"

3. **Guarda las imágenes** en formato PNG en la carpeta `capturas/`

4. **Verifica que las capturas muestren**:
   - Los 4 productos de la base de datos
   - El diseño responsive funcionando
   - La navegación entre páginas
   - Los precios formateados correctamente

## Capturas Completadas

- [ ] pagina-principal.png
- [ ] productos-desktop.png
- [ ] productos-mobile.png
- [ ] navegacion.png
- [ ] base-datos.png (opcional)

## Notas Importantes

- Las capturas serán incluidas en el PDF final
- Asegúrate de que la calidad sea buena y el texto sea legible
- Las imágenes deben mostrar claramente el funcionamiento de la aplicación
- Incluye la URL en el navegador para mostrar que estás navegando las rutas correctas

Una vez que tengas las capturas, podrás incluirlas en el archivo `Documentacion_Asignacion2.md` o convertir el markdown a PDF con las imágenes incluidas.