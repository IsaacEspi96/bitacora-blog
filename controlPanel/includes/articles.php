<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.20/jspdf.plugin.autotable.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<style>
  .ql-toolbar .ql-formats:not(:last-child) {
    border-right: 1px solid var(--bs-border-color);
    padding-right: 10px;
    margin-right: 10px;
  }

  [data-bs-theme="dark"] .ql-toolbar.ql-snow,
  [data-bs-theme="dark"] .ql-container.ql-snow {
    border-color: var(--bs-border-color);
  }

  [data-bs-theme="dark"] .ql-snow .ql-stroke {
    stroke: var(--bs-body-color);
  }

  [data-bs-theme="dark"] .ql-snow .ql-fill {
    fill: var(--bs-body-color);
  }

  [data-bs-theme="dark"] .ql-snow .ql-picker {
    color: var(--bs-body-color);
  }

  [data-bs-theme="dark"] .ql-snow .ql-picker-options {
    background-color: var(--bs-body-bg);
  }

  [data-bs-theme="dark"] .ql-editor.ql-blank::before {
    color: var(--bs-secondary-color);
  }
</style>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Artículos</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Artículos</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Mantenimiento de artículos</h3>
          <div class="card-tools">
            <div class="input-group input-group-sm" style="width: 16rem">
              <span class="input-group-text">
                <i class="bi bi-search" aria-hidden="true"></i>
              </span>
              <input id="filtroPosts" type="search" class="form-control" placeholder="Filtrar por título o subtítulo…" aria-label="Filtrar artículos">
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="d-flex flex-wrap gap-2 mb-3">
            <button id="botCrearPost" type="button" class="btn btn-primary">
              <i class="bi bi-patch-plus-fill me-1" aria-hidden="true"></i>
              Crear artículo
            </button>
            <button id="botExportarCsv" type="button" class="btn btn-outline-secondary">
              <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
              Exportar CSV
            </button>
            <button id="botExportarPdf" type="button" class="btn btn-outline-secondary">
              <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>
              Exportar a PDF
            </button>
          </div>

          <div id="postTable"></div>
        </div>
      </div>
    </div>
  </div>
</main>

<div class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="tituloModalPost" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formPost" novalidate>
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="tituloModalPost">Nuevo artículo</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="inputEditarId" value="">
          <input type="hidden" id="inputEditarImagen" value="">

          <div class="mb-3">
            <label for="inputEditarTitulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="inputEditarTitulo" maxlength="200" autocomplete="off" required>
          </div>

          <div class="mb-3">
            <label for="inputEditarSubtitulo" class="form-label">Subtítulo</label>
            <input type="text" class="form-control" id="inputEditarSubtitulo" maxlength="200" autocomplete="off">
          </div>

          <div class="mb-3">
            <label class="form-label">Texto</label>
            <div id="editor"></div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="inputEditarCategoria" class="form-label">Categoría</label>
              <select class="form-select" id="inputEditarCategoria"></select>
            </div>
            <div class="col-md-6 mb-3">
              <label for="inputEditarFecha" class="form-label">Fecha de creación</label>
              <input type="date" class="form-control" id="inputEditarFecha">
            </div>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="inputEditarPublicado">
            <label class="form-check-label" for="inputEditarPublicado">Publicado</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir sin guardar</button>
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="borrarModal" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="eliminarModalLabel">Eliminar un artículo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="callout callout-danger">
          <p class="mb-0 fw-semibold">¿Está seguro de que desea eliminar este artículo?</p>
          <small class="text-secondary">Esto no se puede deshacer.</small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Título</p>
          <small class="text-secondary" id="modalEliminarTitulo"></small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Autor</p>
          <small class="text-secondary" id="modalEliminarAutor"></small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Fecha de creación</p>
          <small class="text-secondary" id="modalEliminarFecha"></small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="botConfirmarEliminarPost">Confirmar eliminación</button>
      </div>
    </div>
  </div>
</div>

<script>
  $(function() {
    const urlControlador = 'controladores/controladorPostAdmin.php';
    const miId = <?= (int) idUsuarioActual() ?>;
    const esAdmin = <?= rolActual() === 1 ? 'true' : 'false' ?>;
    let tabla = null;

    const modalEditar = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('editarModal'));
    const modalBorrar = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('borrarModal'));

    const iconos = Quill.import('ui/icons');
    iconos.undo = '<i class="bi bi-arrow-counterclockwise"></i>';
    iconos.redo = '<i class="bi bi-arrow-clockwise"></i>';

    const quill = new Quill('#editor', {
      theme: 'snow',
      modules: {
        history: {
          delay: 2500,
          userOnly: true,
          maxStack: 50
        },
        toolbar: {
          container: [
            [{
              font: []
            }, {
              size: ['small', false, 'large', 'huge']
            }],
            ['bold', 'italic', 'underline', 'strike', {
              script: 'sub'
            }, {
              script: 'super'
            }, {
              color: []
            }, {
              background: []
            }],
            [{
              align: []
            }, {
              header: 1
            }, {
              header: 2
            }, {
              header: 3
            }],
            ['blockquote', 'link', 'image', 'video'],
            [{
              list: 'ordered'
            }, {
              list: 'bullet'
            }, {
              list: 'check'
            }, {
              indent: '-1'
            }, {
              indent: '+1'
            }],
            ['undo', 'redo', 'clean']
          ],
          handlers: {
            undo: function() {
              this.quill.history.undo();
            },
            redo: function() {
              this.quill.history.redo();
            }
          }
        }
      }
    });

    function hoy() {
      return new Date().toLocaleDateString('sv-SE');
    }

    function cargarCategorias() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'listarCategorias'
        }
      }).done(function(respuesta) {
        const selector = $('#inputEditarCategoria').empty();

        selector.append($('<option>').val('').text('Seleccione una categoría'));

        for (const categoria of respuesta) {
          selector.append($('<option>').val(categoria.idCategoria).text(categoria.nombreCategoria));
        }
      });
    }

    function cargarTabla() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'listarPosts'
        }
      }).done(function(respuesta) {
        if (tabla !== null) {
          tabla.setData(respuesta);
          return;
        }

        tabla = new Tabulator('#postTable', {
          data: respuesta,
          index: 'idPost',
          layout: 'fitColumns',
          pagination: true,
          paginationSize: 10,
          paginationSizeSelector: [10, 25, 50, 100],
          movableColumns: true,
          placeholder: 'No hay artículos todavía.',
          columns: [{
              field: 'subtitulo',
              visible: false
            },
            {
              field: 'idPost',
              title: 'Nº',
              hozAlign: 'center',
              width: 70
            },
            {
              field: 'titulo',
              title: 'Título',
              headerFilter: 'input'
            },
            {
              field: 'nombreCompleto',
              title: 'Usuario'
            },
            {
              field: 'nombreCategoria',
              title: 'Categoría'
            },
            {
              field: 'fechaCreacion',
              title: 'Fecha de creación'
            },
            {
              field: 'publicado',
              title: 'Publicado',
              hozAlign: 'center',
              headerFilter: 'tickCross',
              formatter: function(celda) {
                return Number(celda.getValue()) === 1 ? '✔️' : '❌';
              }
            },
            {
              field: 'acciones',
              title: 'Acciones',
              download: false,
              headerSort: false,
              hozAlign: 'center',
              width: 190,
              formatter: function(celda) {
                const datos = celda.getRow().getData();
                const id = parseInt(datos.idPost, 10);

                if (!esAdmin && parseInt(datos.idUsuario, 10) !== miId) {
                  return '<span class="text-secondary small">—</span>';
                }

                return '<button type="button" class="btn btn-primary btn-sm btn-editar" data-id="' + id + '">Editar</button> <button type="button" class="btn btn-danger btn-sm btn-borrar" data-id="' + id + '">Borrar</button>';
              }
            }
          ]
        });
      });
    }

    $('#botCrearPost').on('click', function() {
      $('#tituloModalPost').text('Nuevo artículo');
      $('#inputEditarId').val('');
      $('#inputEditarImagen').val('');
      $('#inputEditarTitulo').val('');
      $('#inputEditarSubtitulo').val('');
      $('#inputEditarCategoria').val('');
      $('#inputEditarFecha').val(hoy());
      $('#inputEditarPublicado').prop('checked', true);
      quill.setText('');
      quill.history.clear();
      modalEditar().show();
    });

    $('#postTable').on('click', '.btn-editar', function() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'buscarPost',
          'idPost': $(this).data('id')
        }
      }).done(function(post) {
        $('#tituloModalPost').text('Editar artículo');
        $('#inputEditarId').val(post.idPost);
        $('#inputEditarImagen').val(post.imagenFondo ?? '');
        $('#inputEditarTitulo').val(post.titulo);
        $('#inputEditarSubtitulo').val(post.subtitulo);
        $('#inputEditarCategoria').val(String(post.idCategoria));
        $('#inputEditarFecha').val(post.fechaCreacion);
        $('#inputEditarPublicado').prop('checked', parseInt(post.publicado, 10) === 1);
        quill.clipboard.dangerouslyPasteHTML(post.texto ?? '');
        quill.history.clear();
        modalEditar().show();
      });
    });

    document.getElementById('editarModal').addEventListener('shown.bs.modal', function() {
      $('#inputEditarTitulo').trigger('focus');
    });

    $('#formPost').on('submit', function(evento) {
      evento.preventDefault();

      const datos = {
        'orden': 'guardarPost',
        'idPost': $('#inputEditarId').val(),
        'idCategoria': $('#inputEditarCategoria').val(),
        'titulo': $('#inputEditarTitulo').val(),
        'subtitulo': $('#inputEditarSubtitulo').val(),
        'texto': quill.getSemanticHTML(),
        'imagenFondo': $('#inputEditarImagen').val(),
        'fechaCreacion': $('#inputEditarFecha').val()
      };

      if ($('#inputEditarPublicado').is(':checked')) {
        datos.publicado = 'on';
      }

      $.ajax({
        method: "POST",
        url: urlControlador,
        data: datos
      }).done(function(respuesta) {
        modalEditar().hide();
        mostrarAviso('exito', respuesta.exito);
        cargarTabla();
      });
    });

    $('#postTable').on('click', '.btn-borrar', function() {
      const datos = tabla.getRow($(this).data('id')).getData();

      $('#modalEliminarTitulo').text(datos.titulo);
      $('#modalEliminarAutor').text(datos.nombreCompleto);
      $('#modalEliminarFecha').text(datos.fechaCreacion);
      $('#botConfirmarEliminarPost').data('id', datos.idPost);
      modalBorrar().show();
    });

    $('#botConfirmarEliminarPost').on('click', function() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'borrar',
          'idPost': $(this).data('id')
        }
      }).done(function(respuesta) {
        mostrarAviso('exito', respuesta.exito);
        cargarTabla();
      }).always(function() {
        modalBorrar().hide();
      });
    });

    $('#filtroPosts').on('input', function() {
      if (tabla === null) {
        return;
      }

      const valor = $(this).val();

      if (valor) {
        tabla.setFilter([
          [{
              field: 'titulo',
              type: 'like',
              value: valor
            },
            {
              field: 'subtitulo',
              type: 'like',
              value: valor
            }
          ]
        ]);
      } else {
        tabla.clearFilter();
      }
    });

    $('#botExportarCsv').on('click', function() {
      if (tabla !== null) {
        tabla.download('csv', 'articulos.csv');
      }
    });

    $('#botExportarPdf').on('click', function() {
      if (tabla === null) {
        return;
      }

      tabla.download('pdf', 'articulos.pdf', {
        orientation: 'portrait',
        title: 'Artículos de Bitácora',
        jsPDF: {
          unit: 'cm'
        },
        autoTable: {
          margin: {
            top: 2,
            right: 2,
            bottom: 2,
            left: 2
          },
          styles: {
            fontSize: 10,
            textColor: [0, 0, 0],
            fillColor: [255, 255, 255],
            lineColor: [180, 180, 180],
            lineWidth: 0.02
          },
          headStyles: {
            fillColor: [0, 70, 160],
            textColor: [255, 255, 255],
            lineColor: [0, 70, 160],
            lineWidth: 0.02,
            fontStyle: 'bold'
          },
          bodyStyles: {
            fillColor: [255, 255, 255],
            textColor: [0, 0, 0]
          }
        },
        documentProcessing: function(doc) {
          const totalPaginas = doc.internal.getNumberOfPages();

          for (let n = 1; n <= totalPaginas; n++) {
            doc.setPage(n);
            doc.setFontSize(10);
            doc.setTextColor(100);
            doc.text(
              'Página ' + n + ' de ' + totalPaginas,
              doc.internal.pageSize.getWidth() / 2,
              doc.internal.pageSize.getHeight() - 0.8, {
                align: 'center'
              }
            );
          }
        }
      });
    });

    cargarCategorias();
    cargarTabla();
  });
</script>