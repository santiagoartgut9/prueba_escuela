# 🚀 Guía de Inicio Rápido - Sistema PHP POO

## ¡Bienvenido al nuevo sistema PHP con Programación Orientada a Objetos!

### ✅ Cambios Realizados

Tu sitio web ahora usa **PHP profesional con POO** en lugar de HTML monolítico:

| Antes (HTML) | Ahora (PHP POO) |
|--------------|-----------------|
| 2,896 líneas | ~300 líneas |
| Navbar/Footer repetidos | Componentes reutilizables |
| HTML estático | Renderizado dinámico |
| Difícil mantenimiento | Fácil mantenimiento |

---

## 📦 Archivos Creados

### 1. Sistema PHP
```
classes/
  └── Layout.php              # Clase principal OOP

components/
  ├── head.php               # <head> completo
  ├── navbar.php             # Navegación (710 líneas)
  ├── footer.php             # Footer (216 líneas)
  └── search-dialog.php      # Modal búsqueda

sections/
  └── ejes-estrategicos.php  # 6 ejes con PHP foreach
```

### 2. Página Principal
- **DEEPTECH.php** - Nueva versión PHP (300 líneas, 90% reducción)
- **DEEPTECH.html** - [BACKUP] Versión original (2,896 líneas)

### 3. Herramientas
- **test-php.php** - Script de verificación del sistema
- **start-server.ps1** - Servidor PHP automático
- **README-PHP.md** - Documentación completa

---

## ⚡ Inicio Rápido (3 Pasos)

### 🔷 Paso 1: Verificar PHP

Abre PowerShell y ejecuta:

```powershell
php -v
```

**Resultado esperado:**
```
PHP 7.4.x (o superior)
```

❌ **Si no tienes PHP:**
- Descarga: https://windows.php.net/download/
- O instala XAMPP: https://www.apachefriends.org/

---

### 🔷 Paso 2: Iniciar Servidor

**Opción A: Script Automático (Recomendado)**

```powershell
cd "c:\Users\AGsan\OneDrive\Desktop\NU33\escuelapro\www.escuelaing.edu.co\es\empresa"
.\start-server.ps1
```

Selecciona opción **1** para iniciar en puerto 8000.

---

**Opción B: Comando Manual**

```powershell
cd "c:\Users\AGsan\OneDrive\Desktop\NU33\escuelapro\www.escuelaing.edu.co\es\empresa"
php -S localhost:8000
```

---

### 🔷 Paso 3: Probar en Navegador

Abre tu navegador y ve a:

**1. Test del Sistema (¡EMPIEZA AQUÍ!)**
```
http://localhost:8000/test-php.php
```
📊 Verifica que todos los tests pasen (verde ✓)

**2. Página DEEPTECH**
```
http://localhost:8000/DEEPTECH.php
```
🎨 Deberías ver la página completa con navbar, contenido y footer

---

## 🧪 Interpretación de test-php.php

Cuando abras `http://localhost:8000/test-php.php`, verás:

### ✅ Tests que Deben Pasar (Verde)
1. **Versión de PHP** - PHP 7.0+ detectado
2. **Clase Layout** - Layout.php encontrado
3. **Componentes** - 4/4 archivos (head, navbar, footer, search-dialog)
4. **Secciones Dinámicas** - ejes-estrategicos.php existe
5. **Página Principal** - DEEPTECH.php existe
6. **Permisos de Carpetas** - Carpetas legibles

### ⚠️ Warnings (Amarillo) - No son críticos
- Extensiones PHP opcionales
- Configuración PHP (solo informativa)

### ❌ Errores (Rojo) - Requieren atención
- PHP < 7.0
- Archivos faltantes
- Permisos denegados

---

## 📖 Cómo Funciona

### Comparación Visual

**Antes (HTML):**
```html
<!-- DEEPTECH.html - 2,896 líneas -->
<!DOCTYPE html>
<html>
<head>
    <!-- 70 líneas de meta tags, CSS, scripts -->
</head>
<body>
    <header>
        <!-- 710 líneas de navbar -->
    </header>
    
    <main>
        <!-- 1,900 líneas de contenido -->
    </main>
    
    <footer>
        <!-- 216 líneas de footer -->
    </footer>
    
    <!-- Scripts -->
</body>
</html>
```

**Ahora (PHP POO):**
```php
<!-- DEEPTECH.php - 300 líneas -->
<?php
require_once 'classes/Layout.php';
$layout = new Layout("Título", "Descripción");
?>
<!DOCTYPE html>
<html>
<?php $layout->renderHead(); ?>        <!-- Incluye head.php -->
<?php $layout->renderBodyStart(); ?>
<?php $layout->renderNavbar(); ?>      <!-- Incluye navbar.php -->

<main>
    <!-- Solo 200 líneas de contenido específico -->
    <?php include 'sections/ejes-estrategicos.php'; ?>
</main>

<?php $layout->renderFooter(); ?>      <!-- Incluye footer.php -->
<?php $layout->renderScripts(); ?>
</body>
</html>
```

---

## 🎯 Ventajas Principales

### 1. **Sin Duplicación**
- Navbar en un solo archivo (`navbar.php`)
- Footer en un solo archivo (`footer.php`)
- Cambio en navbar.php → Afecta TODAS las páginas

### 2. **Renderizado Dinámico**
```php
// Antes (HTML estático - 800 líneas)
<div class="eje">Eje 1</div>
<div class="eje">Eje 2</div>
<div class="eje">Eje 3</div>
<!-- ... repetir 6 veces -->

// Ahora (PHP dinámico - 150 líneas)
<?php
$ejes = [
    ['color' => '#3498db', 'titulo' => 'Eje 1'],
    ['color' => '#2ecc71', 'titulo' => 'Eje 2'],
    // ...
];

foreach ($ejes as $eje):
    echo "<div style='color: {$eje['color']}'>{$eje['titulo']}</div>";
endforeach;
?>
```

### 3. **Fácil Crear Nuevas Páginas**
```php
// Copia DEEPTECH.php → BIOTECH.php
// Cambia solo:
$layout = new Layout("BioTech", "Descripción BioTech");
// ¡Automáticamente tiene navbar y footer!
```

---

## 🛠️ Problemas Comunes y Soluciones

### ❌ "PHP no reconocido como comando"
**Causa:** PHP no está instalado o no está en PATH

**Solución:**
1. Descarga PHP: https://windows.php.net/download/
2. Extrae en `C:\php\`
3. Agrega `C:\php\` al PATH:
   - Panel de Control → Sistema → Variables de entorno
   - Editar PATH → Nuevo → `C:\php\`
4. Reinicia PowerShell

---

### ❌ "Failed opening required 'components/navbar.php'"
**Causa:** Rutas incorrectas o permisos

**Solución:**
```php
// En Layout.php, usa __DIR__:
include __DIR__ . '/../components/navbar.php';
```

Verifica permisos:
```powershell
icacls components /grant Everyone:F
```

---

### ❌ Navbar/Footer no aparecen
**Causa:** PHP tags mal cerrados

**Solución:**
Verifica que cada `<?php` tenga su `?>`

```php
<?php $layout->renderNavbar(); ?>  <!-- ✅ Correcto -->
<?php $layout->renderNavbar();     <!-- ❌ Falta ?> -->
```

---

### ❌ Estilos no se aplican
**Causa:** CSS no se carga

**Solución:**
1. Abre DevTools (F12)
2. Ve a Network → Filter: CSS
3. Verifica que `webpack.css` se cargue (200 OK)
4. Si falla, ajusta ruta en `head.php`

---

## 📚 Recursos

### Documentación
- **README-PHP.md** - Documentación completa
- **test-php.php** - Testing del sistema
- **start-server.ps1** - Servidor automático

### Comandos Útiles

**Iniciar servidor:**
```powershell
php -S localhost:8000
```

**Ver errores PHP:**
```powershell
php -l DEEPTECH.php  # Verificar sintaxis
```

**Listar archivos:**
```powershell
Get-ChildItem -Recurse classes, components, sections
```

---

## 🎨 Próximos Pasos

### 1. **Crear Más Páginas**
Copia `DEEPTECH.php` y crea:
- `BIOTECH.php` - Sector BioTech
- `FINTECH.php` - Sector FinTech
- `AGRITECH.php` - Sector AgriTech

### 2. **Personalizar Layout**
Edita `classes/Layout.php` para agregar:
```php
public function setMetaDescription($desc) {
    $this->description = $desc;
}

public function addCSSFile($file) {
    $this->cssFiles[] = $file;
}
```

### 3. **Agregar Más Secciones**
Crea en `sections/`:
- `testimonios.php` - Testimonios dinámicos
- `galeria.php` - Galería de imágenes
- `equipo.php` - Equipo con foreach

### 4. **Optimizar Rendimiento**
```php
// config.php
define('CACHE_ENABLED', true);
define('CACHE_TIME', 3600); // 1 hora
```

---

## 🎯 Checklist de Verificación

Antes de deploying a producción:

- [ ] ✅ `test-php.php` pasa todos los tests
- [ ] ✅ `DEEPTECH.php` se renderiza correctamente
- [ ] ✅ Navbar tiene todos los menús
- [ ] ✅ Footer tiene todos los links
- [ ] ✅ 6 ejes estratégicos se muestran con colores
- [ ] ✅ Modal de búsqueda funciona
- [ ] ✅ Responsive design en móvil
- [ ] ✅ CSS/JS se cargan sin errores (F12 DevTools)
- [ ] ✅ No hay errores PHP (check PHP error log)

---

## 💡 Tips Profesionales

### 1. **Git Ignore**
Agrega a `.gitignore`:
```
# Archivos temporales
DEEPTECH.html.backup
*.log

# Configuración local
config.local.php
```

### 2. **Variables de Entorno**
Crea `config.php`:
```php
<?php
define('SITE_NAME', 'Escuela Colombiana de Ingeniería');
define('SITE_URL', 'https://escuelaing.edu.co');
define('CDN_URL', 'https://cdn.escuelaing.edu.co');
?>
```

### 3. **Debugging**
Agrega al inicio de `DEEPTECH.php`:
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
```

---

## 📞 Soporte

### Archivos de Log
```powershell
# Ver errores PHP
Get-Content C:\xampp\apache\logs\error.log -Tail 50
```

### Validar Sintaxis
```powershell
php -l classes/Layout.php
php -l DEEPTECH.php
```

### Permisos Windows
```powershell
icacls classes /grant Everyone:F
icacls components /grant Everyone:F
icacls sections /grant Everyone:F
```

---

## ✅ Resumen Final

### Has Logrado:
✅ **90% reducción de código** (2,896 → 300 líneas)  
✅ **Sistema modular** con componentes reutilizables  
✅ **POO profesional** con clase Layout  
✅ **Renderizado dinámico** con PHP foreach  
✅ **Fácil mantenimiento** - cambios en 1 archivo afectan todo  
✅ **Escalable** - crear nuevas páginas es rápido  

### Próximo Paso Inmediato:
```powershell
.\start-server.ps1
# Selecciona opción 1
# Abre http://localhost:8000/test-php.php
```

---

**¡Disfruta tu nuevo sistema PHP POO!** 🚀

---

*Documentación completa en `README-PHP.md`*  
*Escuela Colombiana de Ingeniería Julio Garavito - 2026*
