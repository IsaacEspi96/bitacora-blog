<!-- Cargas para exportar pdfs -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.20/jspdf.plugin.autotable.min.js"></script>

<!-- Cargas de editor de texto -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<!-- Carga de dropzone -->
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Archivos</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Archivos</li>
          </ol>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">

          <div id="galeria" class="galeria">
              <!-- File browser -->
              <div class="col-lg-12">
                <div class="card">

                  <!-- Header -->
                  <div class="card-header d-flex flex-wrap gap-2 align-items-center">

                    <button type="button" id="botSubirArchivo" class="btn btn-primary" onClick="subirArchivo()"><i class="bi bi-cloud-upload"></i> Subir Archivo </button>

                    <div class="input-group input-group-sm" style="width: 14rem">
                      <span class="input-group-text">
                        <i class="bi bi-search" aria-hidden="true"></i>
                      </span>
                      <input
                        type="search"
                        class="form-control"
                        placeholder="Search files&hellip;"
                        aria-label="Search files"
                      />
                    </div>

                    <div class="btn-group btn-group-sm" role="group" aria-label="View">
                      <input type="radio" class="btn-check" name="view" id="view-grid" checked />
                      <label class="btn btn-outline-secondary" for="view-grid">
                        <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                      </label>
                      <input type="radio" class="btn-check" name="view" id="view-list" />
                      <label class="btn btn-outline-secondary" for="view-list">
                        <i class="bi bi-list-ul" aria-hidden="true"></i>
                      </label>
                    </div>

                  </div>

                  <div class="card-body">
                    <!-- Grid view -->
                    <div id="grid-view" class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
                      <!-- Archivos en modo tarjeta -->
                    </div>

                    <!-- List view -->
                    <div id="list-view" class="d-none">
                      <div class="table-responsive">
                        <table class="table align-middle mb-0">
                          <thead>
                            <tr>
                              <th>Name</th>
                              <th>Size</th>
                              <th>Modified</th>
                              <th class="text-end">Actions</th>
                            </tr>
                          </thead>
                          <tbody>

                            <!--Primer Archivo-->
                            <tr>
                              <td>
                                <i
                                  class="bi bi-folder-fill text-warning me-2"
                                  aria-hidden="true"
                                ></i>
                                Customer interviews
                              </td>
                              <td>—</td>
                              <td>Today</td>
                              <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                  <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    title="Download"
                                  >
                                    <i class="bi bi-download" aria-hidden="true"></i>
                                  </button>
                                  <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    title="Share"
                                  >
                                    <i class="bi bi-share" aria-hidden="true"></i>
                                  </button>
                                  <button
                                    class="btn btn-outline-danger"
                                    type="button"
                                    title="Delete"
                                  >
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>

                            <!-- Segundo Archivo -->
                            <tr>
                              <td>
                                <i
                                  class="bi bi-folder-fill text-warning me-2"
                                  aria-hidden="true"
                                ></i>
                                Q2 planning
                                <span class="badge text-bg-info ms-2"> Shared </span>
                              </td>
                              <td>—</td>
                              <td>Yesterday</td>
                              <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                  <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    title="Download"
                                  >
                                    <i class="bi bi-download" aria-hidden="true"></i>
                                  </button>
                                  <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    title="Share"
                                  >
                                    <i class="bi bi-share" aria-hidden="true"></i>
                                  </button>
                                  <button
                                    class="btn btn-outline-danger"
                                    type="button"
                                    title="Delete"
                                  >
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>

                            <!-- Tercer Archivo -->
                            <tr>
                              <td>
                                <i
                                  class="bi bi-file-earmark-pdf-fill text-danger me-2"
                                  aria-hidden="true"
                                ></i>
                                design-review.pdf
                              </td>
                              <td>1.4 MB</td>
                              <td>10:42 AM</td>
                              <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                  <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    title="Download"
                                  >
                                    <i class="bi bi-download" aria-hidden="true"></i>
                                  </button>
                                  <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    title="Share"
                                  >
                                    <i class="bi bi-share" aria-hidden="true"></i>
                                  </button>
                                  <button
                                    class="btn btn-outline-danger"
                                    type="button"
                                    title="Delete"
                                  >
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>

                          </tbody>
                        </table>
                      </div>
                    </div>

                  </div>

                  <div class="card-footer text-secondary small">3 items</div>
                </div>
              </div>
          </div>
      </div>
      <!--end::Row-->
      <!--begin::Row-->
      <div class="row">

      </div>
      <!-- /.row (main row) -->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>
<!--end::App Main-->

<!-- Modal de subir archivos -->
<div class="modal fade" id="subirModal" tabindex="-1" aria-labelledby="subirModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="subirModalLabel">Subir archivo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form action="controladores/controladorUploadAdmin.php" class="dropzone" id="myDropzone"></form>

        <script>
          
          Dropzone.options.myDropzone = {
            uploadMultiple: false,
            maxFileSize: 2,
            paramName: 'archivoSubido',
            maxFiles: 1,
            acceptFiles: 'jpg, png, jpeg, pdf',
            dictDefaultMessage: 'Arrastre archivos o haga click.<br> Solo se aceptan jpg, png, jpeg y pdf'
          };

        </script>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="botConfirmarSubir" onClick="enviarArchivo()">Subir</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de eliminar archivos -->
<div class="modal fade" id="borrarModal" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="eliminarModalLabel">Eliminar un archivo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="callout callout-danger">
          <p class="mb-0 fw-semibold">¿Está seguro de que desea eliminar este archivo?</p>
          <small class="text-secondary">Esto no se puede deshacer. El archivo desaparecerá para todos los usuarios que lo tengan compartido.</small>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="botConfirmarEliminar">Confirmar eliminacion</button>
      </div>
    </div>
  </div>
</div>

<!-- TOAST con mensajes -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div id="toastHeader" class="toast-header text-white">
      <span id="toastIcono"></span>
      <strong id="toastTitulo"class="me-auto">Información</strong>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div id="toastMensaje" class="toast-body">
      Hello, world! This is a toast message.
    </div>
  </div>
</div>

<script>
  let idUsuario = 0;

  // Cogemos el idUsuario activo, simplemente llamándolo en el controlador por la sesión
  $.ajax({
      method: "POST",
      url: "controladores/controladorUserAdmin.php",
      data:{
          "orden": "identificar",
      },
    }).done(function(respuesta){
      idUsuario = respuesta;

      // Generamos la galería, cuando ya hemos identificado al usuario
      generaGaleria();
  });

  // Función para mostrar todos los archivos del usuario
  function generaGaleria(){
    $('#grid-view').html('');

    $.ajax({
        method: "POST",
        url: "controladores/controladorFilesAdmin.php",
        data:{
            "orden": "listarPorUsuario",
        },
    }).done(function(respuesta){
      respuesta= JSON.parse(respuesta);
        if(respuesta.error_tecnico){
          $('#grid-view').text(respuesta.error);
          $('#list-view').text(respuesta.error);
          console.log(respuesta.error_tecnico);
        }else{

          let modulo = '';
          for(let archivo of respuesta){
            modulo += '<div class="col">';

            if(archivo.compartido){
              modulo += '<a class="card text-center text-decoration-none text-body h-100 position-relative border border-3 border-info">';
              modulo += `<span class="badge text-bg-info position-absolute top-0 end-0 m-2">
                  <i class="bi bi-people-fill me-1" aria-hidden="true"></i>
                    Compartido
                  </span>`;
            }else{
              modulo += '<a class="card text-center text-decoration-none text-body h-100 position-relative border border-3 border-info-subtle">';
            }

            modulo += '<div class="card-body d-flex flex-column justify-content-center pb-2">';

            if(archivo.extensionOriginal == 'pdf'){
              modulo += '<i class="bi bi-file-earmark-pdf-fill text-warning display-5 mb-3" aria-hidden="true"></i>';
            }else{
              modulo += '<img src="'+'http://localhost/Modulo2/blog/download/'+archivo.idArchivo+'/'+archivo.nombreOriginal+'.'+archivo.extensionOriginal+'" class="display-5 mb-3">';
            }
            
            modulo += `<p class="card-title fw-medium small text-break mb-0">
                    ${archivo.nombreOriginal}.${archivo.extensionOriginal}
                      </p>
                    </div>`;
            modulo += `<div class="card-footer bg-transparent small text-secondary py-2">
                      <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="text-truncate" title="—">`;

            if(archivo.idUsuario == idUsuario){
              modulo +=`<div>
                          <i class="bi bi-pencil me-1 text-success" aria-hidden="true" title="Renombrar"></i>
                          <i class="bi bi-share me-1 text-dark" aria-hidden="true" title="Compartir"></i>
                          <i class="bi bi-trash me-1 text-danger" aria-hidden="true" title="Borrar" onClick="borrarArchivo(${archivo.idArchivo})"></i>
                        </div>`;
            }

            modulo+= `<div>
                        <i class="bi bi-link me-1 text-primary" aria-hidden="true" title="Ver enlace"></i>
                        <i class="bi bi-download me-1 text-warning" aria-hidden="true" title="Descargar"></i>
                      </div>`;
            modulo +=  `</span>
                        <span class="text-truncate" title="${archivo.fechaSubida}"> ${archivo.fechaSubida} </span>
                      </div>
                    </div>
                  </a>
                </div>`;
          } // Fin for

          $('#grid-view').html(modulo);

        } // Fin else
    }); // Fin ajax

  } // Fin generaGaleria()

  // AGREGAR

  function subirArchivo(){
    $('#subirModal').modal('show');
  } // Fin subirArchivo()

  function enviarArchivo(){
    Dropzone.forElement('#myDropzone').processQueue();
    $('#subirModal').modal('hide');
    generaGaleria();
  } // Fin enviarArchivo()

  // ELIMINAR

  function borrarArchivo(idArchivo){
    $('#botConfirmarEliminar').attr('onclick', 'confirmarBorrar('+idArchivo+')');
    $('#borrarModal').modal('show');
  } // Fin borrarArchivo()

  function confirmarBorrar(idArchivo){

    $.ajax({
      method: "POST",
      url: "controladores/controladorFilesAdmin.php",
      data: {
        'orden': 'eliminar',
        'idArchivo': idArchivo,
        'idUsuario': idUsuario
      }
    }).done(function(respuesta){
      console.log(respuesta);
      respuesta = JSON.parse(respuesta);
      if(respuesta.error){
        console.log(respuesta.error);
      }else{
        $('#borrarModal').modal('hide');
        generaGaleria();
      }
    }); // Fin ajax
  } // Fin confirmarBorrar()

  // Funcionalidad para cambiar la vista de los archivos
  document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('view-grid');
    const list = document.getElementById('view-list');
    const gridView = document.getElementById('grid-view');
    const listView = document.getElementById('list-view');
    grid.addEventListener('change', () => {
      gridView.classList.remove('d-none');
      listView.classList.add('d-none');
    });
    list.addEventListener('change', () => {
      listView.classList.remove('d-none');
      gridView.classList.add('d-none');
    });
  });

  // Funcionalidad de los toast
  function muestraToast() {
      const toastLiveExample = document.getElementById('liveToast');
      const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample);
      toastBootstrap.show();
  } // Fin muestraTostada()

</script>