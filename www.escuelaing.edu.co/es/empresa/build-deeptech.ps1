# Script para construir DEEPTECH.html desde sus componentes
# Ejecuta este script cada vez que modifiques navbar.html o footer.html

Write-Host "Construyendo DEEPTECH.html desde componentes..." -ForegroundColor Cyan

$basePath = "c:\Users\AGsan\OneDrive\Desktop\NU33\escuelapro\www.escuelaing.edu.co\es\empresa"

# Leer componentes
$navbar = Get-Content -Raw "$basePath\navbar.html" -Encoding UTF8
$footer = Get-Content -Raw "$basePath\footer.html" -Encoding UTF8
$template = Get-Content -Raw "$basePath\DEEPTECH-template.html" -Encoding UTF8

# Reemplazar placeholders
$output = $template -replace '<!-- NAVBAR-PLACEHOLDER -->', $navbar
$output = $output -replace '<!-- FOOTER-PLACEHOLDER -->', $footer

# Guardar DEEPTECH.html
Set-Content -Path "$basePath\DEEPTECH.html" -Value $output -Encoding UTF8

Write-Host "DEEPTECH.html construido exitosamente!" -ForegroundColor Green
Write-Host "navbar.html insertado" -ForegroundColor Gray
Write-Host "footer.html insertado" -ForegroundColor Gray
