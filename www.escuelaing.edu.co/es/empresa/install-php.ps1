# Script de Instalación Rápida de PHP
# Escuela Colombiana de Ingeniería

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   📥 INSTALACIÓN RÁPIDA DE PHP" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Crear directorio para PHP
$phpDir = "C:\php"
Write-Host "📁 Creando directorio $phpDir..." -ForegroundColor Yellow

if (-not (Test-Path $phpDir)) {
    New-Item -ItemType Directory -Path $phpDir -Force | Out-Null
    Write-Host "✅ Directorio creado" -ForegroundColor Green
} else {
    Write-Host "✅ Directorio ya existe" -ForegroundColor Green
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "   OPCIONES DE INSTALACIÓN" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. 🌐 Abrir página de descarga oficial de PHP" -ForegroundColor White
Write-Host "2. 🔧 Descargar XAMPP (incluye PHP + Apache + MySQL)" -ForegroundColor White
Write-Host "3. 💡 Ver instrucciones de instalación manual" -ForegroundColor White
Write-Host "4. ❌ Cancelar" -ForegroundColor White
Write-Host ""

$choice = Read-Host "Selecciona una opción (1-4)"

switch ($choice) {
    "1" {
        Write-Host ""
        Write-Host "🌐 Abriendo página oficial de PHP..." -ForegroundColor Green
        Start-Process "https://windows.php.net/download/"
        
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Yellow
        Write-Host "   📋 INSTRUCCIONES" -ForegroundColor Yellow
        Write-Host "========================================" -ForegroundColor Yellow
        Write-Host ""
        Write-Host "1. Descarga 'VS16 x64 Thread Safe' (archivo .zip)" -ForegroundColor White
        Write-Host "2. Extrae el contenido en: C:\php\" -ForegroundColor White
        Write-Host "3. Vuelve aquí y ejecuta: .\setup-php-path.ps1" -ForegroundColor White
        Write-Host ""
        
        # Crear script de configuración de PATH
        $setupScript = @"
# Configurar PHP en PATH
`$phpPath = "C:\php"

Write-Host "🔧 Configurando PHP en PATH..." -ForegroundColor Yellow

# Agregar al PATH de la sesión actual
`$env:Path += ";`$phpPath"

Write-Host "✅ PHP agregado al PATH de esta sesión" -ForegroundColor Green
Write-Host ""
Write-Host "Verificando instalación..." -ForegroundColor Yellow
php -v

Write-Host ""
Write-Host "✅ ¡PHP instalado correctamente!" -ForegroundColor Green
Write-Host ""
Write-Host "Ahora ejecuta: .\start-server.ps1" -ForegroundColor Cyan
"@
        
        Set-Content -Path "setup-php-path.ps1" -Value $setupScript
        Write-Host "✅ Script setup-php-path.ps1 creado" -ForegroundColor Green
        Write-Host ""
    }
    
    "2" {
        Write-Host ""
        Write-Host "🔧 Abriendo página de XAMPP..." -ForegroundColor Green
        Start-Process "https://www.apachefriends.org/download.html"
        
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Yellow
        Write-Host "   📋 INSTRUCCIONES XAMPP" -ForegroundColor Yellow
        Write-Host "========================================" -ForegroundColor Yellow
        Write-Host ""
        Write-Host "1. Descarga XAMPP para Windows" -ForegroundColor White
        Write-Host "2. Ejecuta el instalador" -ForegroundColor White
        Write-Host "3. Instala en C:\xampp\" -ForegroundColor White
        Write-Host "4. Una vez instalado, vuelve aquí" -ForegroundColor White
        Write-Host ""
        Write-Host "Luego ejecuta:" -ForegroundColor Cyan
        Write-Host "  C:\xampp\php\php.exe -S localhost:8000" -ForegroundColor White
        Write-Host ""
    }
    
    "3" {
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Yellow
        Write-Host "   📖 INSTALACIÓN MANUAL PASO A PASO" -ForegroundColor Yellow
        Write-Host "========================================" -ForegroundColor Yellow
        Write-Host ""
        Write-Host "PASO 1: Descargar PHP" -ForegroundColor Cyan
        Write-Host "  • Ve a: https://windows.php.net/download/" -ForegroundColor White
        Write-Host "  • Descarga: PHP 8.2 - VS16 x64 Thread Safe (ZIP)" -ForegroundColor White
        Write-Host ""
        Write-Host "PASO 2: Extraer" -ForegroundColor Cyan
        Write-Host "  • Extrae el ZIP en: C:\php\" -ForegroundColor White
        Write-Host "  • Deberías tener: C:\php\php.exe" -ForegroundColor White
        Write-Host ""
        Write-Host "PASO 3: Configurar PATH (Temporal)" -ForegroundColor Cyan
        Write-Host "  • Ejecuta en PowerShell:" -ForegroundColor White
        Write-Host '    $env:Path += ";C:\php"' -ForegroundColor Gray
        Write-Host ""
        Write-Host "PASO 4: Verificar" -ForegroundColor Cyan
        Write-Host "  • Ejecuta: php -v" -ForegroundColor White
        Write-Host "  • Deberías ver: PHP 8.2.x" -ForegroundColor White
        Write-Host ""
        Write-Host "PASO 5: Iniciar servidor" -ForegroundColor Cyan
        Write-Host "  • Ejecuta: .\start-server.ps1" -ForegroundColor White
        Write-Host ""
    }
    
    "4" {
        Write-Host ""
        Write-Host "❌ Instalación cancelada" -ForegroundColor Red
        Write-Host ""
        exit 0
    }
    
    default {
        Write-Host ""
        Write-Host "❌ Opción inválida" -ForegroundColor Red
        Write-Host ""
        exit 1
    }
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
