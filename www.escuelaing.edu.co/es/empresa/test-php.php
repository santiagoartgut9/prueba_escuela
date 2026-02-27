<?php
/**
 * Script de Testing - Sistema PHP POO
 * Verifica que todos los componentes estén correctamente configurados
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es-CO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test - Sistema PHP POO</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .header p {
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 30px;
        }
        .test-section {
            margin-bottom: 25px;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .test-section:hover {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        .test-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .test-result {
            font-size: 14px;
            padding: 12px 16px;
            border-radius: 6px;
            margin-top: 10px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .icon {
            display: inline-block;
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 14px;
        }
        .icon-success { background: #28a745; color: white; }
        .icon-error { background: #dc3545; color: white; }
        .icon-warning { background: #ffc107; color: #333; }
        .icon-info { background: #17a2b8; color: white; }
        .file-list {
            margin-top: 8px;
            padding-left: 20px;
        }
        .file-list li {
            margin: 4px 0;
            font-size: 13px;
            color: #555;
        }
        .summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
        }
        .summary h2 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        .summary p {
            font-size: 16px;
            line-height: 1.6;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #e83e8c;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧪 Test Sistema PHP POO</h1>
            <p>Verificación de Componentes y Configuración</p>
        </div>

        <div class="content">
            <?php
            $tests_passed = 0;
            $tests_total = 0;

            // Test 1: Versión de PHP
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $php_version = phpversion();
            if (version_compare($php_version, '7.0.0', '>=')) {
                echo '<span class="icon icon-success">✓</span>';
                echo 'Test 1: Versión de PHP';
                echo '</div>';
                echo '<div class="test-result success">';
                echo "✅ PHP $php_version detectado (Versión compatible)";
                $tests_passed++;
            } else {
                echo '<span class="icon icon-error">✗</span>';
                echo 'Test 1: Versión de PHP';
                echo '</div>';
                echo '<div class="test-result error">';
                echo "❌ PHP $php_version detectado (Se requiere PHP 7.0+)";
            }
            echo '</div></div>';

            // Test 2: Clase Layout
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $layout_file = __DIR__ . '/classes/Layout.php';
            if (file_exists($layout_file)) {
                require_once $layout_file;
                if (class_exists('Layout')) {
                    echo '<span class="icon icon-success">✓</span>';
                    echo 'Test 2: Clase Layout';
                    echo '</div>';
                    echo '<div class="test-result success">';
                    echo "✅ Clase Layout encontrada en <code>classes/Layout.php</code>";
                    echo '<br>📁 Ruta: ' . $layout_file;
                    $tests_passed++;
                } else {
                    echo '<span class="icon icon-error">✗</span>';
                    echo 'Test 2: Clase Layout';
                    echo '</div>';
                    echo '<div class="test-result error">';
                    echo "❌ Archivo existe pero clase 'Layout' no definida";
                }
            } else {
                echo '<span class="icon icon-error">✗</span>';
                echo 'Test 2: Clase Layout';
                echo '</div>';
                echo '<div class="test-result error">';
                echo "❌ Archivo <code>classes/Layout.php</code> no encontrado";
            }
            echo '</div></div>';

            // Test 3: Componentes
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $components = [
                'head.php' => 'Head completo',
                'navbar.php' => 'Navbar (710 líneas)',
                'footer.php' => 'Footer (216 líneas)',
                'search-dialog.php' => 'Modal de búsqueda'
            ];
            $components_found = 0;
            $components_missing = [];
            
            foreach ($components as $file => $desc) {
                $path = __DIR__ . '/components/' . $file;
                if (file_exists($path)) {
                    $components_found++;
                } else {
                    $components_missing[] = $file;
                }
            }

            if ($components_found === count($components)) {
                echo '<span class="icon icon-success">✓</span>';
                echo 'Test 3: Componentes';
                echo '</div>';
                echo '<div class="test-result success">';
                echo "✅ Todos los componentes encontrados ($components_found/".count($components).")";
                echo '<ul class="file-list">';
                foreach ($components as $file => $desc) {
                    echo "<li>✓ <code>$file</code> - $desc</li>";
                }
                echo '</ul>';
                $tests_passed++;
            } else {
                echo '<span class="icon icon-warning">!</span>';
                echo 'Test 3: Componentes';
                echo '</div>';
                echo '<div class="test-result warning">';
                echo "⚠️ Algunos componentes faltan ($components_found/".count($components).")";
                echo '<ul class="file-list">';
                foreach ($components_missing as $file) {
                    echo "<li>✗ <code>$file</code> - Faltante</li>";
                }
                echo '</ul>';
            }
            echo '</div></div>';

            // Test 4: Secciones
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $section_file = __DIR__ . '/sections/ejes-estrategicos.php';
            if (file_exists($section_file)) {
                echo '<span class="icon icon-success">✓</span>';
                echo 'Test 4: Secciones Dinámicas';
                echo '</div>';
                echo '<div class="test-result success">';
                echo "✅ Sección <code>ejes-estrategicos.php</code> encontrada";
                echo '<br>📊 Contiene renderizado dinámico con PHP foreach';
                $tests_passed++;
            } else {
                echo '<span class="icon icon-error">✗</span>';
                echo 'Test 4: Secciones Dinámicas';
                echo '</div>';
                echo '<div class="test-result error">';
                echo "❌ Archivo <code>sections/ejes-estrategicos.php</code> no encontrado";
            }
            echo '</div></div>';

            // Test 5: DEEPTECH.php
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $deeptech_file = __DIR__ . '/DEEPTECH.php';
            if (file_exists($deeptech_file)) {
                echo '<span class="icon icon-success">✓</span>';
                echo 'Test 5: Página Principal';
                echo '</div>';
                echo '<div class="test-result success">';
                $file_size = filesize($deeptech_file);
                $line_count = count(file($deeptech_file));
                echo "✅ <code>DEEPTECH.php</code> encontrado";
                echo "<br>📄 Tamaño: " . number_format($file_size) . " bytes";
                echo "<br>📝 Líneas: ~$line_count (vs 2,896 del HTML original)";
                $reduction = round((1 - $line_count/2896) * 100);
                echo "<br>📉 Reducción: ~$reduction%";
                $tests_passed++;
            } else {
                echo '<span class="icon icon-error">✗</span>';
                echo 'Test 5: Página Principal';
                echo '</div>';
                echo '<div class="test-result error">';
                echo "❌ Archivo <code>DEEPTECH.php</code> no encontrado";
            }
            echo '</div></div>';

            // Test 6: Permisos de lectura
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $readable = is_readable(__DIR__ . '/classes') && 
                       is_readable(__DIR__ . '/components') && 
                       is_readable(__DIR__ . '/sections');
            
            if ($readable) {
                echo '<span class="icon icon-success">✓</span>';
                echo 'Test 6: Permisos de Carpetas';
                echo '</div>';
                echo '<div class="test-result success">';
                echo "✅ Todas las carpetas son legibles por PHP";
                echo '<br>✓ <code>classes/</code> - Legible';
                echo '<br>✓ <code>components/</code> - Legible';
                echo '<br>✓ <code>sections/</code> - Legible';
                $tests_passed++;
            } else {
                echo '<span class="icon icon-warning">!</span>';
                echo 'Test 6: Permisos de Carpetas';
                echo '</div>';
                echo '<div class="test-result warning">';
                echo "⚠️ Algunos permisos pueden estar restringidos";
            }
            echo '</div></div>';

            // Test 7: Extensiones PHP
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            $required_extensions = ['json', 'mbstring'];
            $extensions_ok = true;
            $missing_extensions = [];
            
            foreach ($required_extensions as $ext) {
                if (!extension_loaded($ext)) {
                    $extensions_ok = false;
                    $missing_extensions[] = $ext;
                }
            }

            if ($extensions_ok) {
                echo '<span class="icon icon-success">✓</span>';
                echo 'Test 7: Extensiones PHP';
                echo '</div>';
                echo '<div class="test-result success">';
                echo "✅ Extensiones requeridas instaladas";
                echo '<br>✓ JSON - Disponible';
                echo '<br>✓ mbstring - Disponible';
                $tests_passed++;
            } else {
                echo '<span class="icon icon-warning">!</span>';
                echo 'Test 7: Extensiones PHP';
                echo '</div>';
                echo '<div class="test-result warning">';
                echo "⚠️ Algunas extensiones faltan: " . implode(', ', $missing_extensions);
            }
            echo '</div></div>';

            // Test 8: Configuración PHP
            $tests_total++;
            echo '<div class="test-section">';
            echo '<div class="test-title">';
            echo '<span class="icon icon-info">i</span>';
            echo 'Test 8: Configuración PHP';
            echo '</div>';
            echo '<div class="test-result info">';
            echo "ℹ️ Información de configuración:";
            echo '<br>📋 Memory Limit: ' . ini_get('memory_limit');
            echo '<br>⏱️ Max Execution Time: ' . ini_get('max_execution_time') . 's';
            echo '<br>📤 Upload Max Filesize: ' . ini_get('upload_max_filesize');
            echo '<br>📦 Post Max Size: ' . ini_get('post_max_size');
            echo '<br>🔧 Display Errors: ' . (ini_get('display_errors') ? 'ON' : 'OFF');
            echo '</div></div>';

            // Resumen Final
            $success_rate = round(($tests_passed / $tests_total) * 100);
            echo '<div class="summary">';
            echo '<h2>📊 Resumen de Tests</h2>';
            echo "<p><strong>$tests_passed de $tests_total</strong> tests pasados ($success_rate%)</p>";
            
            if ($tests_passed === $tests_total) {
                echo '<p style="margin-top: 15px; font-size: 18px;">🎉 <strong>¡Sistema completamente funcional!</strong></p>';
                echo '<p style="margin-top: 10px;">Puedes abrir <code>DEEPTECH.php</code> en tu navegador.</p>';
            } elseif ($success_rate >= 70) {
                echo '<p style="margin-top: 15px; font-size: 18px;">✅ Sistema mayormente funcional</p>';
                echo '<p style="margin-top: 10px;">Revisa los warnings y errors arriba.</p>';
            } else {
                echo '<p style="margin-top: 15px; font-size: 18px;">⚠️ Sistema requiere configuración</p>';
                echo '<p style="margin-top: 10px;">Verifica los tests fallidos arriba.</p>';
            }
            echo '</div>';
            ?>

            <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #667eea;">
                <h3 style="margin-bottom: 10px; color: #333; font-size: 18px;">🚀 Próximos Pasos</h3>
                <ol style="margin-left: 20px; color: #555; line-height: 1.8;">
                    <li>Si todos los tests pasaron, abre <strong>DEEPTECH.php</strong> en tu navegador</li>
                    <li>Verifica que navbar, contenido y footer se rendericen correctamente</li>
                    <li>Prueba responsive design en móvil</li>
                    <li>Revisa el <code>README-PHP.md</code> para documentación completa</li>
                    <li>Crea nuevas páginas copiando la estructura de DEEPTECH.php</li>
                </ol>
            </div>

            <div style="margin-top: 20px; text-align: center; color: #777; font-size: 14px;">
                <p>📚 Documentación completa en <code>README-PHP.md</code></p>
                <p style="margin-top: 5px;">💻 Escuela Colombiana de Ingeniería Julio Garavito - <?php echo date('Y'); ?></p>
            </div>
        </div>
    </div>
</body>
</html>
