<div class="page-header">
  <div>
    <h1 class="page-title">Importar desde Excel</h1>
    <p class="page-subtitle">Carga masiva de casos desde la plantilla base oficial</p>
  </div>
  <a href="index.php?action=descargar_plantilla" class="btn btn-secondary">
    <i class="bi bi-file-earmark-arrow-down"></i> Descargar Plantilla
  </a>
</div>

<div class="grid grid-2" style="align-items:start">

  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-upload"></i> Subir Archivo</span>
    </div>
    <div class="card-body">
      <form id="importForm" method="POST" action="index.php?action=importar" enctype="multipart/form-data">

        <div class="drop-zone" id="dropZone" role="button" tabindex="0">
          <i class="bi bi-file-earmark-spreadsheet dz-icon"></i>
          <p><strong>Arrastra tu archivo aqui</strong></p>
          <p>o haz clic para seleccionarlo</p>
          <p id="fileLabel" style="margin-top:12px;color:var(--gold);font-size:.85rem"></p>
          <input type="file" id="file-input" name="archivo" accept=".xlsx,.xls">
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end">
          <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
            <i class="bi bi-cloud-upload"></i> Procesar Archivo
          </button>
        </div>

      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-info-circle"></i> Estructura esperada</span>
    </div>
    <div class="card-body">
      <p style="color:var(--text-secondary);font-size:.875rem;margin-bottom:16px">
        El formato base real del Excel usa las columnas en este orden exacto:
        <strong>N°</strong>, <strong>Fiscal Responsable</strong>, <strong>Fiscalia</strong>, <strong>Despacho</strong>,
        <strong>N° Caso y/o Carpeta Fiscal</strong>, <strong>Fecha</strong>, <strong>Delito</strong>,
        <strong>Proceso inmediato</strong>, <strong>Formalizacion</strong>,
        y luego los bloques de <strong>Prision Preventiva</strong>, <strong>Comparecencia</strong> y <strong>Sentencia</strong>.
      </p>
      <table style="width:100%;font-size:.8rem;border-collapse:collapse">
        <tr style="background:var(--gold-bg)">
          <td style="padding:8px;color:var(--gold);font-weight:700;border:1px solid var(--border-gold)">Fila 1</td>
          <td style="padding:8px;color:var(--text-secondary);border:1px solid var(--border-gold)">Titulo general del registro</td>
        </tr>
        <tr>
          <td style="padding:8px;color:var(--gold);font-weight:700;border:1px solid var(--border-gold)">Fila 2</td>
          <td style="padding:8px;color:var(--text-secondary);border:1px solid var(--border-gold)">Cabeceras principales; aqui se reconoce el orden del formato</td>
        </tr>
        <tr style="background:var(--bg-tbl-even)">
          <td style="padding:8px;color:var(--gold);font-weight:700;border:1px solid var(--border-gold)">Fila 3</td>
          <td style="padding:8px;color:var(--text-secondary);border:1px solid var(--border-gold)">Subcabeceras de los bloques: Fundado (Plazo), Infundado, Efectiva, Suspendida</td>
        </tr>
        <tr>
          <td style="padding:8px;color:var(--success);font-weight:700;border:1px solid var(--border-gold)">Fila 4+</td>
          <td style="padding:8px;color:var(--text-secondary);border:1px solid var(--border-gold)">Datos de los casos</td>
        </tr>
      </table>

      <div class="alert alert-info" style="margin-top:18px">
        <i class="bi bi-lightbulb"></i>
        <div>
          <strong>Compatibilidad:</strong><br>
          La columna inicial <strong>N°</strong> se toma como referencial y no afecta el guardado.
          El importador usa la estructura visual del Excel para ubicar correctamente las demas columnas.
        </div>
      </div>

      <div class="alert alert-warning" style="margin-top:10px">
        <i class="bi bi-exclamation-triangle"></i>
        <div>
          <strong>Reglas de negocio:</strong><br>
          Si el proceso es ARCHIVADO, se ignoran Formalizacion y los bloques al momento de guardar.<br>
          Si el proceso es NO ARCHIVADO y Formalizacion es SI, solo puede tener datos una seccion: Prision Preventiva, Comparecencia o Sentencia.
        </div>
      </div>
    </div>
  </div>

</div>

<script>
document.getElementById('file-input').addEventListener('change', function() {
  document.getElementById('uploadBtn').disabled = !this.files.length;
});
</script>
