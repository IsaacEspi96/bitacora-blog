<?php require_once __DIR__ . '/../../clases/claseArchivo.php'; ?>

<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<script>
  Dropzone.autoDiscover = false;
</script>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Archivos</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Archivos</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header d-flex flex-wrap gap-2 align-items-center">
          <button type="button" id="botSubirArchivo" class="btn btn-primary">
            <i class="bi bi-cloud-upload me-1" aria-hidden="true"></i>
            Subir archivo
          </button>

          <div class="input-group input-group-sm" style="width: 14rem">
            <span class="input-group-text">
              <i class="bi bi-search" aria-hidden="true"></i>
            </span>
            <input id="filtroArchivos" type="search" class="form-control" placeholder="Buscar archivos…" aria-label="Buscar archivos">
          </div>
        </div>

        <div class="card-body">
          <div id="galeria" class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3"></div>
        </div>

        <div class="card-footer text-secondary small" id="contadorArchivos"></div>
      </div>
    </div>
  </div>
</main>

<div class="modal fade" id="subirModal" tabindex="-1" aria-labelledby="subirModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="subirModalLabel">Subir archivo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form action="controladores/controladorUploadAdmin.php" class="dropzone" id="myDropzone"></form>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="subirCompartido">
          <label class="form-check-label" for="subirCompartido">Compartir con los demás usuarios del panel</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="renombrarModal" tabindex="-1" aria-labelledby="renombrarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formRenombrar" novalidate>
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="renombrarModalLabel">Renombrar archivo</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="renombrarId" value="">
          <label for="renombrarNombre" class="form-label">Nombre</label>
          <div class="input-group">
            <input type="text" class="form-control" id="renombrarNombre" maxlength="100" autocomplete="off" required>
            <span class="input-group-text" id="renombrarExtension"></span>
          </div>
          <div class="form-text">Se admiten letras, números, espacios, punto, guion y guion bajo. Lo demás se sustituye por un guion bajo.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="borrarModal" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="eliminarModalLabel">Eliminar un archivo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="callout callout-danger">
          <p class="mb-0 fw-semibold">¿Está seguro de que desea eliminar este archivo?</p>
          <small class="text-secondary">Esto no se puede deshacer. El archivo desaparecerá para todos los usuarios que lo tengan compartido.</small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Archivo</p>
          <small class="text-secondary" id="borrarNombre"></small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="botConfirmarEliminar">Confirmar eliminación</button>
      </div>
    </div>
  </div>
</div>

<script>
  $(function() {
    const urlControlador = 'controladores/controladorFilesAdmin.php';
    let archivos = [];

    const modalSubir = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('subirModal'));
    const modalRenombrar = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('renombrarModal'));
    const modalBorrar = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('borrarModal'));

    function nombreCompleto(archivo) {
      return archivo.nombreOriginal + '.' + archivo.extensionOriginal;
    }

    function urlArchivo(archivo) {
      return '../download/' + parseInt(archivo.idArchivo, 10) + '/' + encodeURIComponent(nombreCompleto(archivo));
    }

    function buscarArchivo(id) {
      return archivos.find(function(archivo) {
        return parseInt(archivo.idArchivo, 10) === parseInt(id, 10);
      });
    }

    function tarjetaArchivo(archivo) {
      const id = parseInt(archivo.idArchivo, 10);
      const compartido = parseInt(archivo.compartido, 10) === 1;
      const nombre = escaparHtml(nombreCompleto(archivo));
      const url = urlArchivo(archivo);

      const vista = archivo.extensionOriginal === 'pdf' ?
        '<div class="d-flex align-items-center justify-content-center" style="height:140px"><i class="bi bi-file-earmark-pdf-fill text-danger display-3" aria-hidden="true"></i></div>' :
        '<img src="' + url + '" class="card-img-top" style="height:140px;object-fit:cover" alt="' + nombre + '" loading="lazy">';

      const distintivo = compartido ?
        '<span class="badge text-bg-info position-absolute top-0 end-0 m-2"><i class="bi bi-people-fill me-1" aria-hidden="true"></i>Compartido</span>' :
        '';

      let acciones = '';

      if (archivo.puedeModificar) {
        acciones += '<button type="button" class="btn btn-link btn-sm p-0 me-2 text-success btn-renombrar" data-id="' + id + '" title="Renombrar" aria-label="Renombrar"><i class="bi bi-pencil" aria-hidden="true"></i></button>';
        acciones += '<button type="button" class="btn btn-link btn-sm p-0 me-2 text-body btn-compartir" data-id="' + id + '" title="' + (compartido ? 'Dejar de compartir' : 'Compartir') + '" aria-label="' + (compartido ? 'Dejar de compartir' : 'Compartir') + '"><i class="bi ' + (compartido ? 'bi-share-fill' : 'bi-share') + '" aria-hidden="true"></i></button>';
      }

      if (archivo.puedeEliminar) {
        acciones += '<button type="button" class="btn btn-link btn-sm p-0 me-2 text-danger btn-borrar" data-id="' + id + '" title="Borrar" aria-label="Borrar"><i class="bi bi-trash" aria-hidden="true"></i></button>';
      }

      acciones += '<button type="button" class="btn btn-link btn-sm p-0 me-2 text-primary btn-enlace" data-id="' + id + '" title="Copiar enlace" aria-label="Copiar enlace"><i class="bi bi-link-45deg" aria-hidden="true"></i></button>';
      acciones += '<a class="btn btn-link btn-sm p-0 text-warning" href="' + url + '?descargar" title="Descargar" aria-label="Descargar"><i class="bi bi-download" aria-hidden="true"></i></a>';

      return '<div class="col"><div class="card text-center h-100 position-relative border border-3 ' + (compartido ? 'border-info' : 'border-info-subtle') + '">' +
        distintivo +
        vista +
        '<div class="card-body py-2"><p class="card-title fw-medium small text-break mb-1">' + nombre + '</p><p class="small text-secondary mb-0 text-truncate">' + escaparHtml(archivo.propietario) + '</p></div>' +
        '<div class="card-footer bg-transparent small text-secondary py-2"><div class="d-flex justify-content-between align-items-center gap-2"><span>' + acciones + '</span><span class="text-truncate" title="' + escaparHtml(archivo.fechaSubida) + '">' + escaparHtml(archivo.fechaSubida) + '</span></div></div>' +
        '</div></div>';
    }

    function pintarGaleria() {
      const filtro = $('#filtroArchivos').val().trim().toLowerCase();

      const visibles = archivos.filter(function(archivo) {
        return nombreCompleto(archivo).toLowerCase().includes(filtro);
      });

      if (visibles.length === 0) {
        $('#galeria').html('<div class="col-12 text-secondary">' + (archivos.length === 0 ? 'Todavía no hay archivos.' : 'Ningún archivo coincide con la búsqueda.') + '</div>');
      } else {
        $('#galeria').html(visibles.map(tarjetaArchivo).join(''));
      }

      $('#contadorArchivos').text(visibles.length + (visibles.length === 1 ? ' archivo' : ' archivos'));
    }

    function cargarArchivos() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'listar'
        }
      }).done(function(respuesta) {
        archivos = respuesta;
        pintarGaleria();
      });
    }

    $('#filtroArchivos').on('input', pintarGaleria);

    $('#galeria').on('click', '.btn-renombrar', function() {
      const archivo = buscarArchivo($(this).data('id'));

      $('#renombrarId').val(archivo.idArchivo);
      $('#renombrarNombre').val(archivo.nombreOriginal);
      $('#renombrarExtension').text('.' + archivo.extensionOriginal);
      modalRenombrar().show();
    });

    document.getElementById('renombrarModal').addEventListener('shown.bs.modal', function() {
      $('#renombrarNombre').trigger('select');
    });

    $('#formRenombrar').on('submit', function(evento) {
      evento.preventDefault();

      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'renombrar',
          'idArchivo': $('#renombrarId').val(),
          'nombreOriginal': $('#renombrarNombre').val()
        }
      }).done(function(respuesta) {
        modalRenombrar().hide();
        mostrarAviso('exito', respuesta.exito);
        cargarArchivos();
      });
    });

    $('#galeria').on('click', '.btn-compartir', function() {
      const archivo = buscarArchivo($(this).data('id'));
      const nuevoValor = parseInt(archivo.compartido, 10) === 1 ? 0 : 1;

      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'compartir',
          'idArchivo': archivo.idArchivo,
          'compartido': nuevoValor
        }
      }).done(function(respuesta) {
        mostrarAviso('exito', respuesta.exito);
        cargarArchivos();
      });
    });

    $('#galeria').on('click', '.btn-enlace', function() {
      const archivo = buscarArchivo($(this).data('id'));
      const enlace = new URL(urlArchivo(archivo), window.location.href).href;

      navigator.clipboard.writeText(enlace).then(function() {
        mostrarAviso('exito', 'Enlace copiado.');
      }).catch(function() {
        window.prompt('Copie el enlace:', enlace);
      });
    });

    $('#galeria').on('click', '.btn-borrar', function() {
      const archivo = buscarArchivo($(this).data('id'));

      $('#borrarNombre').text(nombreCompleto(archivo));
      $('#botConfirmarEliminar').data('id', archivo.idArchivo);
      modalBorrar().show();
    });

    $('#botConfirmarEliminar').on('click', function() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'eliminar',
          'idArchivo': $(this).data('id')
        }
      }).done(function(respuesta) {
        mostrarAviso('exito', respuesta.exito);
        cargarArchivos();
      }).always(function() {
        modalBorrar().hide();
      });
    });

    $('#botSubirArchivo').on('click', function() {
      modalSubir().show();
    });

    const dropzone = new Dropzone('#myDropzone', {
      url: 'controladores/controladorUploadAdmin.php',
      paramName: 'archivoSubido',
      uploadMultiple: false,
      maxFiles: 1,
      maxFilesize: <?= (int) Archivo::TAMANO_MAXIMO_MB ?>,
      acceptedFiles: 'image/jpeg,image/png,application/pdf,.jpg,.jpeg,.png,.pdf',
      dictDefaultMessage: 'Arrastre un archivo o haga clic.<br>Solo se aceptan jpg, png y pdf (máximo <?= (int) Archivo::TAMANO_MAXIMO_MB ?> MB).',
      dictInvalidFileType: 'Tipo de archivo no permitido. Solo jpg, png y pdf.',
      dictFileTooBig: 'El archivo pesa {{filesize}} MB. El máximo es {{maxFilesize}} MB.',
      dictMaxFilesExceeded: 'Solo se puede subir un archivo cada vez.',
      dictResponseError: 'Error del servidor ({{statusCode}}).'
    });

    dropzone.on('sending', function(archivo, xhr, formData) {
      formData.append('compartido', $('#subirCompartido').is(':checked') ? 'on' : '');
    });

    dropzone.on('success', function(archivo, respuesta) {
      dropzone.removeFile(archivo);
      modalSubir().hide();
      mostrarAviso('exito', respuesta.exito);
      cargarArchivos();
    });

    dropzone.on('error', function(archivo, mensaje) {
      let texto = 'No se pudo subir el archivo.';

      if (mensaje && typeof mensaje === 'object' && mensaje.error) {
        texto = mensaje.error;
      } else if (typeof mensaje === 'string') {
        texto = mensaje;
      }

      dropzone.removeFile(archivo);
      mostrarAviso('error', texto);
    });

    document.getElementById('subirModal').addEventListener('hidden.bs.modal', function() {
      dropzone.removeAllFiles(true);
      $('#subirCompartido').prop('checked', false);
    });

    cargarArchivos();
  });
</script>