<?php
/**
 * DEEPTECH - Página de Portafolio DeepTech
 * Sistema modular con PHP POO
 * 
 * @package Escuela
 * @subpackage DeepTech
 * @version 2.0
 */

// Cargar la clase Layout
require_once __DIR__ . '/classes/Layout.php';

// Instanciar el layout
$layout = new Layout("DeepTech - Escuela Colombiana de Ingeniería Julio Garavito", "Sector DeepTech - Innovación y Tecnología");
?>
<!DOCTYPE html>
<html lang="es" class="ag-u-smooth">

<!-- Mirrored from www.escuelaing.edu.co/es/empresa/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 07 Feb 2026 01:16:00 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<?php $layout->renderHead(); ?>

<?php $layout->renderBodyStart(); ?>

    <?php $layout->renderNavbar(); ?>
    
    <!-- CONTENIDO PRINCIPAL DE DEEPTECH -->
    <div class="ag-l-sticky">
      <main class="ag-l-sticky__main">

<!-- Hero Banner -->
<article class="ag-c-hero ag-l-section_net">
  <img alt="DEEPTECH" class="ag-c-hero__img" height="373" src="../../../escuelaing.s3.amazonaws.com/production/images/shutterstock_2334257217.min-1440x700_dFDfhRS9304.jpg?AWSAccessKeyId=AKIAWFY3NGTFJHVI634A&amp;Signature=xRF5gpJ4X7lN%2FpbujU02WJH5yRM%3D&amp;Expires=1772845833" width="1000">
</article>

<!-- Introducción -->
<section class="ag-l-section">
  <div class="ag-l-wrap ag-l-canvas">
    <header class="ag-o-hgroup">
      <h2 class="ag-o-headline">DeepTech</h2>
    </header>
    <p>
      Presentar el enfoque y propósito del sector DeepTech dentro del Portafolio de Innovación.
    </p>
  </div>
</section>

<!-- Objetivos -->
<section class="ag-l-section">
  <div class="ag-l-wrap ag-l-canvas">
    <header class="ag-o-hgroup">
      <h2 class="ag-o-headline">Introducción: Objetivo</h2>
    </header>
    <p>
      El sector DeepTech integra ciencia, ingeniería avanzada, inteligencia artificial y validación
      tecnológica para responder a las demandas del país frente a la transformación digital y el
      desarrollo de tecnologías emergentes.
    </p>
    <div class="ag-grid ag-grid_wrap">
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <ul class="ag-c-list-bullet-red" style="list-style-type: none; padding-left: 0;">
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Integra ciencia, ingeniería avanzada, IA y validación tecnológica.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Articula capacidades en prototipado, simulación, IA, ciencia de datos y auditoría técnica.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Asesora y potencia el desarrollo de software, ciberseguridad, robótica y automatización industrial.
          </li>
        </ul>
      </div>
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <ul class="ag-c-list-bullet-red" style="list-style-type: none; padding-left: 0;">
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Responde a la transformación digital y al desarrollo de tecnologías emergentes.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Acompaña procesos de automatización de negocio y operación.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Es un pilar estratégico para reducir brechas entre investigación y mercado.
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Modelo de Articulación -->
<section class="ag-l-section">
  <div class="ag-l-wrap ag-l-canvas">
    <header class="ag-o-hgroup">
      <h2 class="ag-o-headline">Modelo de Articulación Universidad–Empresa–Estado</h2>
    </header>
    <p>
      La Escuela articula sus capacidades con el entorno mediante un modelo de colaboración que integra
      investigación, innovación, desarrollo tecnológico y transferencia de conocimiento.
    </p>
    <div class="ag-grid ag-grid_wrap">
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <ul class="ag-c-list-bullet-red" style="list-style-type: none; padding-left: 0;">
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Ecosistema de innovación con participación activa de estudiantes, docentes, empresas y entidades públicas.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Modelos de co-desarrollo donde se diseñan, prototipan y validan soluciones junto a empresas.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Proyectos de investigación aplicada orientados a resolver retos sectoriales.
          </li>
        </ul>
      </div>
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <ul class="ag-c-list-bullet-red" style="list-style-type: none; padding-left: 0;">
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Transferencia tecnológica a través de servicios, consultorías, prácticas y proyectos especiales.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Relación con el Estado mediante estudios, asesorías técnicas y participación en políticas públicas.
          </li>
          <li style="position: relative; padding-left: 25px; margin-bottom: 15px; color: #333;">
            <span style="position: absolute; left: 0; top: 5px; color: #ff0000; font-size: 20px;">•</span>
            Alianzas estratégicas con instituciones nacionales e internacionales.
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Necesidades y Capacidades en 2 columnas -->
<section class="ag-l-section">
  <div class="ag-l-wrap ag-l-canvas">
    <div class="ag-grid ag-grid_wrap">
      <!-- Columna 1: ¿Qué necesita el sector DeepTech? -->
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <header class="ag-o-hgroup">
          <h2 class="ag-o-headline">¿Qué necesita el sector DeepTech?</h2>
        </header>
        <ul class="ag-quick">
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_biretta.b2afd9f51040.svg" alt="Icono validación">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Validación técnica y científica</strong>
            <span class="ag-quick__label">Reduce riesgo de inversión.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_dartboard.d582dd67f71b.svg" alt="Icono integración">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Integración de IA y analítica</strong>
            <span class="ag-quick__label">Procesos industriales más inteligentes.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_reader.a66e4147875f.svg" alt="Icono prototipado">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Espacios de prototipado</strong>
            <span class="ag-quick__label">Co-desarrollo con academia.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_calendar.c71db2ea2fa6.svg" alt="Icono simulación">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Simulación avanzada</strong>
            <span class="ag-quick__label">Optimiza tecnologías emergentes.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_cost.4dd2ccfb0a4e.svg" alt="Icono evaluación">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Acompañamiento para TRL</strong>
            <span class="ag-quick__label">Evaluaciones técnicas confiables.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_apple.b06ef63f4b31.svg" alt="Icono implementación">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Soluciones tecnológicas a medida</strong>
            <span class="ag-quick__label">Asesoría en implementación.</span>
          </li>
        </ul>
      </div>
      
      <!-- Columna 2: Capacidades de la Escuela -->
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <header class="ag-o-hgroup">
          <h2 class="ag-o-headline">Capacidades de la Escuela en DeepTech</h2>
        </header>
        <ul class="ag-quick">
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_reader.a66e4147875f.svg" alt="Icono laboratorio">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Laboratorio de Plataformas Computacionales</strong>
            <span class="ag-quick__label">Infraestructura para desarrollo tecnológico.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_biretta.b2afd9f51040.svg" alt="Icono prototipado">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Laboratorio de Prototipado y Manufactura Digital</strong>
            <span class="ag-quick__label">Diseño y fabricación avanzada.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_dartboard.d582dd67f71b.svg" alt="Icono IA">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Equipos de IA, datos, robótica y automatización</strong>
            <span class="ag-quick__label">Talento especializado.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_cost.4dd2ccfb0a4e.svg" alt="Icono simulación">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Experiencia en simulación (CAE / CFD / FEA)</strong>
            <span class="ag-quick__label">Optimiza diseños y procesos.</span>
          </li>
          <li class="ag-quick__item">
            <span class="ag-quick__ico">
              <img src="https://www.escuelaing.edu.co/static/esc_web/img/icon/ico_medal.65ee48cdce65.svg" alt="Icono grupos de investigación">
            </span>
            <strong class="ag-o-subtitle ag-quick__title">Grupos de investigación especializados</strong>
            <span class="ag-quick__label">Automatización, robótica, ciberseguridad e ingeniería de software.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Ejes Estratégicos -->
<?php include __DIR__ . '/sections/ejes-estrategicos.php'; ?>

      </main>
      
      <!-- Menú FAB flotante -->
      <nav class="ag-l-sticky__fab js-fab">
        <ul class="ag-c-menu-sticky">
          <li class="ag-c-menu-sticky__item">
            <a href="#servicios-y-sistemas" class="ag-c-menu-sticky__link i-help js-fab-action">
              <span class="ag-c-menu-sticky__label">Servicios y sistemas</span>
              <span class="ag-c-menu-sticky__line ag-c-menu-sticky__line_hidden"></span>
            </a>
            <button class="ag-c-menu-sticky__close js-fab-close" type="button">
              <span class="ag-u-hidden">Cerrar</span> 
            </button>
          </li>
          <li class="ag-c-menu-sticky__item">
            <a href="#enlaces-de-interes" class="ag-c-menu-sticky__link i-user js-fab-action">
              <span class="ag-c-menu-sticky__label">Enlaces de interés</span>
              <span class="ag-c-menu-sticky__line ag-c-menu-sticky__line_hidden"></span>
            </a>
            <button class="ag-c-menu-sticky__close js-fab-close" type="button">
              <span class="ag-u-hidden">Cerrar</span> 
            </button>
          </li>
        </ul>
      </nav>

    </div>

    <!-- Diálogo de búsqueda -->
    <?php include __DIR__ . '/components/search-dialog.php'; ?>

    <!-- FOOTER -->
    <?php $layout->renderFooter(); ?>

    <!-- Scripts finales -->
    <?php $layout->renderScripts(); ?>

  </body>

<!-- Mirrored from www.escuelaing.edu.co/es/empresa/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 07 Feb 2026 01:16:25 GMT -->
</html>
