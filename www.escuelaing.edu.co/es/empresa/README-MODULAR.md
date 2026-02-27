# Sistema Modular de DEEPTECH

## 📁 Estructura de Archivos

```
empresa/
├── navbar.html           ← Navbar completo (header, menús, breadcrumbs)
├── footer.html           ← Footer completo (menús footer, contacto, redes)
├── DEEPTECH-template.html ← Template con el contenido principal
├── DEEPTECH.html         ← Archivo FINAL generado (este se visualiza)
└── build-deeptech.ps1    ← Script constructor
```

## 🔧 Cómo Funciona (Orientado a Objetos)

Este sistema separa los componentes como si fueran "clases" independientes:

- **navbar.html** = Componente de navegación reutilizable
- **footer.html** = Componente de pie de página reutilizable  
- **DEEPTECH-template.html** = Contenido específico de la página
- **build-deeptech.ps1** = "Constructor" que ensambla los componentes

## ✏️ Cómo Editar

### Para modificar el NAVBAR:
1. Edita `navbar.html`
2. Ejecuta `.\build-deeptech.ps1`
3. Listo! DEEPTECH.html tendrá el navbar actualizado

### Para modificar el FOOTER:
1. Edita `footer.html`
2. Ejecuta `.\build-deeptech.ps1`
3. Listo! DEEPTECH.html tendrá el footer actualizado

### Para modificar el CONTENIDO de DeepTech:
1. Edita `DEEPTECH-template.html` (solo la sección main)
2. Ejecuta `.\build-deeptech.ps1`
3. Listo! DEEPTECH.html tendrá el contenido actualizado

## ⚡ Ejecutar el Constructor

```powershell
cd "c:\Users\AGsan\OneDrive\Desktop\NU33\escuelapro\www.escuelaing.edu.co\es\empresa"
.\build-deeptech.ps1
```

## ✅ Ventajas

✓ Navbar y Footer separados y reutilizables
✓ Editas una vez, aplica a todas las páginas que uses el constructor
✓ Código organizado y mantenible
✓ No depende de servidor web (funciona con archivos locales)

## 📝 Notas Importantes

- **NO edites** `DEEPTECH.html` directamente (se sobreescribe al ejecutar el script)
- **SÍ edita** navbar.html, footer.html o DEEPTECH-template.html
- Ejecuta el script después de cada cambio
- Puedes usar el mismo navbar.html y footer.html para otras páginas
