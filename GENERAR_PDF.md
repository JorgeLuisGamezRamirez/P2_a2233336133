# 📄 Instrucciones para Generar PDF

## Opción 1: Usando Herramientas Online (Recomendado)

1. **Abrir el archivo** `Documentacion_Asignacion2.md` en VS Code
2. **Copiar todo el contenido**
3. **Ir a una herramienta online** como:
   - [Markdown to PDF](https://md-to-pdf.fly.dev/)
   - [Dillinger.io](https://dillinger.io/)
   - [StackEdit](https://stackedit.io/)
4. **Pegar el contenido** y exportar como PDF
5. **Guardar como**: `Documentacion_Asignacion2.pdf`

## Opción 2: Usando Extensión de VS Code

1. **Instalar la extensión** "Markdown PDF" en VS Code
2. **Abrir** `Documentacion_Asignacion2.md`
3. **Presionar** Ctrl+Shift+P (Cmd+Shift+P en Mac)
4. **Buscar** "Markdown PDF: Export (pdf)"
5. **Seleccionar** la opción y esperar la generación

## Opción 3: Usando Pandoc (Para usuarios avanzados)

Si tienes Pandoc instalado:

```bash
pandoc Documentacion_Asignacion2.md -o Documentacion_Asignacion2.pdf --from markdown --template eisvogel --listings
```

## Contenido del PDF Final

El PDF debe incluir:

✅ Descripción detallada del proyecto  
✅ Implementación técnica de cada componente  
✅ Reflexiones sobre migraciones de Laravel  
✅ Reflexiones sobre Eloquent ORM  
✅ Desafíos encontrados y soluciones  
✅ Capturas de pantalla del funcionamiento  
✅ Conclusiones y aprendizajes  

## Verificación del PDF

Antes de entregar, verifica que el PDF contiene:

- [ ] Todas las secciones del documento
- [ ] Código formateado correctamente
- [ ] Capturas de pantalla (si las agregaste)
- [ ] Enlaces internos funcionando
- [ ] Formato profesional y legible

## Archivo Final

El archivo final debe llamarse: **`Documentacion_Asignacion2.pdf`** y estar listo para incluir en tu repositorio de GitHub junto con el código.