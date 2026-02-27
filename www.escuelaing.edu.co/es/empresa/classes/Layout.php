<?php
/**
 * Clase Layout - Manejo profesional de componentes de la página
 * Sistema POO para renderizar header, navbar, footer y contenido
 * 
 * @author Sistema Modular Escuela
 * @version 1.0
 */
class Layout {
    
    private $title;
    private $description;
    private $componentsPath;
    
    /**
     * Constructor de la clase Layout
     * 
     * @param string $title Título de la página
     * @param string $description Meta descripción
     */
    public function __construct($title = "DeepTech", $description = "") {
        $this->title = $title;
        $this->description = $description;
        $this->componentsPath = __DIR__ . '/../components/';
    }
    
    /**
     * Renderizar el <head> de la página
     */
    public function renderHead() {
        if (file_exists($this->componentsPath . 'head.php')) {
            include $this->componentsPath . 'head.php';
        } else {
            echo "<!-- Error: head.php no encontrado -->";
        }
    }
    
    /**
     * Renderizar el navbar (header + menú + breadcrumbs)
     */
    public function renderNavbar() {
        if (file_exists($this->componentsPath . 'navbar.php')) {
            include $this->componentsPath . 'navbar.php';
        } else {
            echo "<!-- Error: navbar.php no encontrado -->";
        }
    }
    
    /**
     * Renderizar el footer
     */
    public function renderFooter() {
        if (file_exists($this->componentsPath . 'footer.php')) {
            include $this->componentsPath . 'footer.php';
        } else {
            echo "<!-- Error: footer.php no encontrado -->";
        }
    }
    
    /**
     * Obtener el título de la página
     * 
     * @return string
     */
    public function getTitle() {
        return $this->title;
    }
    
    /**
     * Establecer el título de la página
     * 
     * @param string $title
     */
    public function setTitle($title) {
        $this->title = $title;
    }
    
    /**
     * Renderizar inicio del body con GTM
     */
    public function renderBodyStart() {
        ?>
<body class="js-body">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WSHSR53"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
        <?php
    }
    
    /**
     * Renderizar scripts finales antes de cerrar </body>
     */
    public function renderScripts() {
        ?>
    <script src="../../static/webpack/main.e9887b529f096e9907b8.640a255d53cd.js"></script>
    
    <!-- recaptcha -->
    <script src="../../../www.google.com/recaptcha/api.js"></script>
    
    <!-- Start of HubSpot Embed Code -->
    <script type="text/javascript" id="hs-script-loader" async defer src="../../../js-na1.hs-scripts.com/21615186.js"></script>
    <!-- End of HubSpot Embed Code -->
        <?php
    }
}
?>
