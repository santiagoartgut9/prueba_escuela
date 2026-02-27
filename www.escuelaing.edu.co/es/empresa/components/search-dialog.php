<?php
/**
 * Componente: Diálogo de Búsqueda
 * Modal de búsqueda del sitio
 */
?>
<dialog class="ag-c-search__dialog" data-dialog="dialogSearch">
  <button class="ag-c-search__dialog-close i-close js-search-dialogClose">
    <span class="ag-u-hidden">Cerrar</span>
  </button>
  <div class="ag-c-search__dialog-content">
    <div class="ag-l-section_band">
      <div class="ag-l-canvas">
        <form class="ag-o-form ag-c-search ag-js-form-validate" action="https://www.escuelaing.edu.co/search/" method="get" name="searchForm">
          <h2 class="ag-o-title">Busca en la escuela</h2>
          <div class="ag-o-form__wrap">
            <div class="ag-o-form__set js-validated-field">
              <span class="ag-o-form__label">
                <label for="id_search_text">¿Qué buscas?</label> 
              </span>
              <input type="text" name="search_text" class="ag-o-form__input" required id="id_search_text">
            </div>
          </div>
          <button class="ag-c-search__btn ag-o-btn ag-js-submit" type="submit">Buscar</button>
        </form>
      </div>
    </div>
  </div>
</dialog>
