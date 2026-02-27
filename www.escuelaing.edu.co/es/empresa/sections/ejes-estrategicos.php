<?php
/**
 * Sección: Ejes Estratégicos DeepTech
 * Componente reutilizable de los 6 ejes estratégicos
 */
?>
<section class="ag-l-section" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 40px 0;">
  <div class="ag-l-wrap ag-l-canvas">
    <header class="ag-o-hgroup" style="text-align: center; margin-bottom: 40px;">
      <h2 class="ag-o-headline" style="color: #2c3e50; font-size: 2.5rem; position: relative; display: inline-block;">
        Ejes estratégicos
        <span style="display: block; width: 80px; height: 4px; background: #e74c3c; margin: 15px auto 0;"></span>
      </h2>
      <p style="color: #7f8c8d; font-size: 1.2rem; max-width: 800px; margin: 20px auto 0;">
        Nuestros ejes estratégicos definen el rumbo de la innovación DeepTech, integrando tecnología avanzada con soluciones prácticas para el sector empresarial.
      </p>
    </header>
    
    <div class="ag-grid ag-grid_wrap">
      
      <?php 
      // Definir los ejes estratégicos
      $ejes = [
        [
          'numero' => 1,
          'color' => '#3498db',
          'titulo' => 'Validación Tecnológica y Prototipado',
          'capacidades' => [
            'Diseño 3D, manufactura y ensamble.',
            'Prototipos funcionales y pruebas de desempeño.',
            'Evaluación de madurez tecnológica (TRL).',
            'Iteración técnica para ajuste rápido.',
            'Acompañamiento experto para reducción de riesgo técnico.'
          ],
          'resultados' => [
            'Reducción de riesgo tecnológico.',
            'Más proyectos aptos para escalamiento.',
            'Evidencia técnica para inversionistas y entidades públicas.'
          ]
        ],
        [
          'numero' => 2,
          'color' => '#2ecc71',
          'titulo' => 'Simulación Avanzada y Optimización',
          'capacidades' => [
            'Simulación mecánica, térmica, eléctrica y fluidodinámica.',
            'Predicción de fallas y análisis estructural.',
            'Optimización digital de diseños y procesos.',
            'Validación virtual antes de pruebas físicas.'
          ],
          'resultados' => [
            'Ahorro del 40%–70% en desarrollo.',
            'Diseño más preciso y confiable.',
            'Identificación temprana de fallas.'
          ]
        ],
        [
          'numero' => 3,
          'color' => '#9b59b6',
          'titulo' => 'Ingeniería de software, Ciencia de Datos e IA',
          'capacidades' => [
            'Machine learning y deep learning.',
            'Mantenimiento predictivo y monitoreo inteligente.',
            'Big data industrial.',
            'Automatización de decisiones.',
            'Modelos de predicción y optimización.'
          ],
          'resultados' => [
            'Procesos más eficientes y confiables.',
            'Reducción de fallas operacionales.',
            'Nuevos servicios intensivos en datos.'
          ]
        ],
        [
          'numero' => 4,
          'color' => '#e67e22',
          'titulo' => 'Gemelos Digitales e Integración Ciberfísica',
          'capacidades' => [
            'Réplicas digitales conectadas a sensores reales.',
            'Modelos dinámicos de sistemas energéticos, urbanos e industriales.',
            'Integración con IoT, SCADA y automatización.',
            'Simulación de escenarios críticos.',
            'Monitoreo en tiempo real.'
          ],
          'resultados' => [
            'Reducción de riesgos operacionales.',
            'Mejor control y trazabilidad.',
            'Infraestructura optimizada.'
          ]
        ],
        [
          'numero' => 5,
          'color' => '#e74c3c',
          'titulo' => 'Due Diligence Técnico y Auditoría DeepTech',
          'capacidades' => [
            'Auditoría técnica basada en estándares científicos.',
            'Certificación de madurez tecnológica (TRL).',
            'Evaluación de riesgos tecnológicos y ciberseguridad.',
            'Revisión de prototipos, pruebas y documentación técnica.',
            'Acompañamiento a fondos, empresas y Estado.'
          ],
          'resultados' => [
            'Menor riesgo de inversión.',
            'Aumento de la confianza en tecnologías emergentes.',
            'Mayor financiamiento para proyectos DeepTech nacionales.'
          ]
        ],
        [
          'numero' => 6,
          'color' => '#1abc9c',
          'titulo' => 'Gestión de Innovación y Tecnología',
          'capacidades' => [
            'Identificamos el problema real.',
            'Evaluamos la capacidad instalada.',
            'Definimos la solución tecnológica adecuada.',
            'Diseñamos soluciones con software, IA y Big Data.',
            'Acompañamos la implementación.'
          ],
          'resultados' => [
            'Menos riesgos y costos.',
            'Soluciones ajustadas al tamaño y realidad de la empresa.',
            'Mejor aprovechamiento de tecnología existente.',
            'Adopción tecnológica efectiva y sostenible.'
          ]
        ]
      ];
      
      // Renderizar cada eje
      foreach ($ejes as $eje):
      ?>
      
      <div class="ag-grid__size_medium ag-grid__size_1-of-2">
        <article class="ag-c-card-tab" style="background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: none; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; height: 100%; margin-bottom: 30px;">
          <header class="ag-c-card-tab__header" style="background: linear-gradient(135deg, <?php echo $eje['color']; ?> 0%, <?php echo $eje['color']; ?>dd 100%); padding: 25px 20px; border-bottom: none;">
            <h3 class="ag-o-subtitle ag-o-head-brand" style="color: white; font-size: 1.4rem; margin: 0; display: flex; align-items: center;">
              <span style="display: inline-block; width: 30px; height: 30px; background: rgba(255,255,255,0.2); border-radius: 50%; text-align: center; line-height: 30px; margin-right: 10px;"><?php echo $eje['numero']; ?></span>
              Eje <?php echo $eje['numero']; ?>: <?php echo $eje['titulo']; ?>
            </h3>
          </header>
          <div class="ag-c-card-tab__content" style="padding: 25px 20px;">
            <ul class="ag-c-card__quick" style="list-style: none; padding-left: 0;">
              <?php foreach ($eje['capacidades'] as $index => $capacidad): ?>
              <li class="ag-c-card__item" style="padding: 10px 0; <?php echo $index < count($eje['capacidades'])-1 ? 'border-bottom: 1px solid #eee;' : ''; ?> position: relative; padding-left: 25px;">
                <span style="position: absolute; left: 0; color: <?php echo $eje['color']; ?>; font-weight: bold;">✓</span>
                <?php echo $capacidad; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="ag-c-card-tab__content ag-c-card-tab__band" style="background: #f8f9fa; padding: 20px; border-top: 3px solid <?php echo $eje['color']; ?>;">
            <h4 class="ag-o-subtitle" style="color: #2c3e50; font-size: 1.2rem; margin-top: 0; display: flex; align-items: center;">
              <span style="color: <?php echo $eje['color']; ?>; margin-right: 8px;">▶</span>
              Resultados esperados
            </h4>
            <ul class="ag-c-card__quick" style="list-style: none; padding-left: 0; margin-bottom: 0;">
              <?php foreach ($eje['resultados'] as $resultado): ?>
              <li class="ag-c-card__item" style="padding: 8px 0; color: #27ae60;">
                <strong style="color: #27ae60;">✓</strong> <?php echo $resultado; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </article>
      </div>
      
      <?php endforeach; ?>
      
    </div>
  </div>
</section>
