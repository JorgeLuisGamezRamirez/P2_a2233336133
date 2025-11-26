# 🚀 Guía para Subir el Proyecto a GitHub

## Pasos para Crear el Repositorio en GitHub

### 1. Crear Repositorio en GitHub.com

1. **Ir a** [GitHub.com](https://github.com) e iniciar sesión
2. **Hacer clic** en el botón "New" o "New repository"
3. **Configurar el repositorio**:
   - **Repository name**: `laravel-asignacion2-persistencia` (o el nombre que prefieras)
   - **Description**: "Asignación 2: Capa de Persistencia Laravel - Migraciones, Eloquent y Vistas Dinámicas"
   - **Visibilidad**: Public (para que el profesor pueda acceder)
   - **NO** seleccionar "Add a README file" (ya tenemos uno)
   - **NO** seleccionar .gitignore ni license (ya los tenemos)
4. **Hacer clic** en "Create repository"

### 2. Conectar el Repositorio Local con GitHub

Copia y pega estos comandos en tu terminal (reemplaza `TU_USUARIO` y `NOMBRE_REPO` con tus datos):

```bash
# Agregar el origen remoto
git remote add origin https://github.com/TU_USUARIO/NOMBRE_REPO.git

# Renombrar la rama principal a 'main' (recomendado)
git branch -M main

# Subir el código por primera vez
git push -u origin main
```

### 3. Verificar que Todo se Subió Correctamente

En GitHub, debes ver estos archivos:

```
📁 Repositorio
├── 📁 app/
│   ├── 📁 Http/Controllers/
│   │   └── ProductoController.php
│   └── 📁 Models/
│       └── Producto.php
├── 📁 database/
│   ├── 📁 migrations/
│   │   └── create_productos_table.php
│   └── 📁 seeders/
│       └── ProductoSeeder.php
├── 📁 resources/views/
│   ├── 📁 productos/
│   │   └── index.blade.php
│   └── welcome.blade.php
├── 📁 capturas/
│   └── README_CAPTURAS.md
├── .env.example
├── .gitignore
├── README.md
├── Documentacion_Asignacion2.md
├── GENERAR_PDF.md
└── composer.json
```

### 4. Verificaciones Importantes

#### ✅ Verificar .gitignore
Confirma que estos archivos/carpetas NO están en GitHub:
- `/vendor` (carpeta de dependencias)
- `.env` (archivo de configuración local)
- `/database/database.sqlite` (base de datos local)

#### ✅ Verificar README
El archivo `README.md` debe mostrar:
- Descripción del proyecto
- Instrucciones de instalación
- Tecnologías utilizadas
- Enlaces de navegación

### 5. Completar Entregables

Antes de entregar, asegúrate de tener:

- [x] ✅ **Repositorio GitHub**: Código completo subido
- [ ] 📸 **Capturas de pantalla**: En carpeta `/capturas`
- [ ] 📄 **PDF**: `Documentacion_Asignacion2.pdf` generado

### 6. URL Final para Entregar

Tu URL de entrega será algo como:
```
https://github.com/TU_USUARIO/laravel-asignacion2-persistencia
```

## Comandos de Respaldo

Si necesitas hacer cambios adicionales después:

```bash
# Agregar cambios
git add .

# Hacer commit
git commit -m "Descripción de los cambios"

# Subir cambios
git push origin main
```

## Resolución de Problemas Comunes

### Error: "Repository not found"
- Verifica que la URL del repositorio sea correcta
- Asegúrate de tener permisos en el repositorio

### Error: "Permission denied"
- Configura tu autenticación SSH o usa HTTPS con token
- Verifica tus credenciales de GitHub

### Archivo demasiado grande
- Verifica que `/vendor` esté en `.gitignore`
- Usa `git rm --cached nombre_archivo` para remover archivos grandes

¡Una vez completado esto, tendrás tu proyecto listo para entregar! 🎉