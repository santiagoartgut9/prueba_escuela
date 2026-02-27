<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 Debug Info</h1>";
echo "<h2>Directorio Actual:</h2>";
echo "<pre>" . __DIR__ . "</pre>";

echo "<h2>Archivos en el Directorio:</h2>";
$files = scandir(__DIR__);
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo "<li>$file</li>";
    }
}
echo "</ul>";

echo "<h2>Layout.php - Ruta Absoluta:</h2>";
$layoutPath = __DIR__ . '/classes/Layout.php';
echo "<pre>$layoutPath</pre>";
echo "<pre>" . (file_exists($layoutPath) ? "✅ Existe" : "❌ NO existe") . "</pre>";

echo "<h2>Componentes - Rutas:</h2>";
$componentsPath = __DIR__ . '/components/';
echo "<pre>$componentsPath</pre>";
if (is_dir($componentsPath)) {
    echo "<pre>✅ Directorio existe</pre>";
    $components = scandir($componentsPath);
    foreach ($components as $comp) {
        if ($comp != '.' && $comp != '..') {
            echo "<li>$comp</li>";
        }
    }
} else {
    echo "<pre>❌ Directorio NO existe</pre>";
}

echo "<h2>Intentando cargar Layout.php:</h2>";
try {
    require_once $layoutPath;
    echo "<pre>✅ Layout.php cargado exitosamente</pre>";
    
    if (class_exists('Layout')) {
        echo "<pre>✅ Clase Layout definida</pre>";
    } else {
        echo "<pre>❌ Clase Layout NO definida</pre>";
    }
} catch (Exception $e) {
    echo "<pre>❌ Error: " . $e->getMessage() . "</pre>";
}
?>
