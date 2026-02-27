# ========================================
# Script de Inicio - Servidor PHP Local
# Escuela Colombiana de Ingeniería
# ========================================

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   🚀 SERVIDOR PHP - SISTEMA POO" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Verificar si PHP está instalado
Write-Host "🔍 Verificando instalación de PHP..." -ForegroundColor Yellow
$phpVersion = $null

try {
    $phpVersion = php -v 2>&1 | Select-Object -First 1
    
    if ($phpVersion -match "PHP (\d+\.\d+\.\d+)") {
        $version = $matches[1]
        Write-Host "✅ PHP $version encontrado" -ForegroundColor Green
        Write-Host ""
    } else {
        throw "PHP no detectado correctamente"
    }
} catch {
    Write-Host "❌ ERROR: PHP no está instalado o no está en el PATH" -ForegroundColor Red
    Write-Host ""
    Write-Host "📥 Para instalar PHP:" -ForegroundColor Yellow
    Write-Host "   1. Descarga PHP desde: https://windows.php.net/download/" -ForegroundColor White
    Write-Host "   2. Extrae el archivo ZIP en C:\php\" -ForegroundColor White
    Write-Host "   3. Agrega C:\php\ al PATH del sistema" -ForegroundColor White
    Write-Host ""
    Write-Host "O usa XAMPP/WAMP:" -ForegroundColor Yellow
    Write-Host "   - XAMPP: https://www.apachefriends.org/" -ForegroundColor White
    Write-Host "   - WAMP: https://www.wampserver.com/" -ForegroundColor White
    Write-Host ""
    
    # Preguntar si quiere abrir la página de descarga
    $download = Read-Host "¿Abrir página de descarga de PHP? (S/N)"
    if ($download -eq 'S' -or $download -eq 's') {
        Start-Process "https://windows.php.net/download/"
    }
    
    exit 1
}

# Verificar versión mínima (PHP 7.0+)
if ($version -match "^([0-9]+)\.") {
    $majorVersion = [int]$matches[1]
    
    if ($majorVersion -lt 7) {
        Write-Host "⚠️  ADVERTENCIA: PHP $version detectado" -ForegroundColor Yellow
        Write-Host "    Se recomienda PHP 7.4+ o PHP 8.x" -ForegroundColor Yellow
        Write-Host ""
    }
}

# Mostrar directorio actual
$currentDir = Get-Location
Write-Host "📁 Directorio: $currentDir" -ForegroundColor Cyan
Write-Host ""

# Verificar archivos principales
Write-Host "🔍 Verificando archivos..." -ForegroundColor Yellow

$filesCheck = @{
    "DEEPTECH.php" = "Página principal PHP"
    "test-php.php" = "Script de testing"
    "classes\Layout.php" = "Clase Layout"
    "components\navbar.php" = "Navbar"
    "components\footer.php" = "Footer"
    "sections\ejes-estrategicos.php" = "Ejes estratégicos"
}

$allFilesExist = $true

foreach ($file in $filesCheck.Keys) {
    if (Test-Path $file) {
        Write-Host "   ✓ $($filesCheck[$file])" -ForegroundColor Green
    } else {
        Write-Host "   ✗ $($filesCheck[$file]) - FALTANTE" -ForegroundColor Red
        $allFilesExist = $false
    }
}

Write-Host ""

if (-not $allFilesExist) {
    Write-Host "⚠️  Algunos archivos faltan. El sistema puede no funcionar correctamente." -ForegroundColor Yellow
    Write-Host ""
}

# Opciones de servidor
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   OPCIONES DE SERVIDOR" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. 🌐 Iniciar servidor PHP en puerto 8000 (Recomendado)" -ForegroundColor White
Write-Host "2. 🔧 Iniciar en puerto personalizado" -ForegroundColor White
Write-Host "3. 🧪 Ejecutar test-php.php (verificación del sistema)" -ForegroundColor White
Write-Host "4. 📖 Abrir documentación (README-PHP.md)" -ForegroundColor White
Write-Host "5. ❌ Salir" -ForegroundColor White
Write-Host ""

$choice = Read-Host "Selecciona una opción (1-5)"

switch ($choice) {
    "1" {
        $port = 8000
        Write-Host ""
        Write-Host "🚀 Iniciando servidor PHP en puerto $port..." -ForegroundColor Green
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Cyan
        Write-Host "   SERVIDOR ACTIVO" -ForegroundColor Cyan
        Write-Host "========================================" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "🌐 URLs disponibles:" -ForegroundColor Yellow
        Write-Host "   • Test Sistema:    http://localhost:$port/test-php.php" -ForegroundColor White
        Write-Host "   • DEEPTECH:        http://localhost:$port/DEEPTECH.php" -ForegroundColor White
        Write-Host "   • Documentación:   http://localhost:$port/README-PHP.md" -ForegroundColor White
        Write-Host ""
        Write-Host "💡 Consejo: Abre primero test-php.php para verificar" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "⏹️  Presiona Ctrl+C para detener el servidor" -ForegroundColor Red
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Cyan
        Write-Host ""
        
        # Abrir navegador automáticamente
        Start-Sleep -Seconds 2
        Start-Process "http://localhost:$port/test-php.php"
        
        # Iniciar servidor
        php -S localhost:$port
    }
    
    "2" {
        Write-Host ""
        $customPort = Read-Host "Ingresa el puerto deseado (ej: 3000, 8080)"
        
        if ($customPort -match '^\d+$') {
            Write-Host ""
            Write-Host "🚀 Iniciando servidor PHP en puerto $customPort..." -ForegroundColor Green
            Write-Host ""
            Write-Host "🌐 URLs disponibles:" -ForegroundColor Yellow
            Write-Host "   • Test Sistema: http://localhost:$customPort/test-php.php" -ForegroundColor White
            Write-Host "   • DEEPTECH:     http://localhost:$customPort/DEEPTECH.php" -ForegroundColor White
            Write-Host ""
            Write-Host "⏹️  Presiona Ctrl+C para detener el servidor" -ForegroundColor Red
            Write-Host ""
            
            Start-Sleep -Seconds 2
            Start-Process "http://localhost:$customPort/test-php.php"
            
            php -S localhost:$customPort
        } else {
            Write-Host "❌ Puerto inválido. Debe ser un número." -ForegroundColor Red
        }
    }
    
    "3" {
        Write-Host ""
        Write-Host "🧪 Ejecutando test-php.php..." -ForegroundColor Green
        Write-Host ""
        
        if (Test-Path "test-php.php") {
            # Iniciar servidor temporal solo para el test
            Write-Host "🚀 Iniciando servidor temporal en puerto 8888..." -ForegroundColor Yellow
            Write-Host ""
            
            $job = Start-Job -ScriptBlock {
                Set-Location $using:currentDir
                php -S localhost:8888
            }
            
            Start-Sleep -Seconds 3
            Start-Process "http://localhost:8888/test-php.php"
            
            Write-Host "✅ Navegador abierto con test-php.php" -ForegroundColor Green
            Write-Host ""
            Write-Host "⏹️  Presiona Enter para detener el servidor temporal..." -ForegroundColor Yellow
            Read-Host
            
            Stop-Job -Job $job
            Remove-Job -Job $job
            
            Write-Host "✅ Servidor detenido" -ForegroundColor Green
        } else {
            Write-Host "❌ ERROR: test-php.php no encontrado" -ForegroundColor Red
        }
    }
    
    "4" {
        Write-Host ""
        Write-Host "📖 Abriendo documentación..." -ForegroundColor Green
        
        if (Test-Path "README-PHP.md") {
            Start-Process "README-PHP.md"
            Write-Host "✅ README-PHP.md abierto en tu editor predeterminado" -ForegroundColor Green
        } else {
            Write-Host "❌ ERROR: README-PHP.md no encontrado" -ForegroundColor Red
        }
        
        Write-Host ""
        Write-Host "Presiona Enter para continuar..."
        Read-Host
    }
    
    "5" {
        Write-Host ""
        Write-Host "👋 ¡Hasta luego!" -ForegroundColor Cyan
        Write-Host ""
        exit 0
    }
    
    default {
        Write-Host ""
        Write-Host "❌ Opción inválida. Usa el script nuevamente." -ForegroundColor Red
        Write-Host ""
        exit 1
    }
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   SERVIDOR DETENIDO" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "💻 Escuela Colombiana de Ingeniería" -ForegroundColor Cyan
Write-Host "📚 Revisa README-PHP.md para más información" -ForegroundColor White
Write-Host ""
