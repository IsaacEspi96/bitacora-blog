<!-- Cargas para exportar pdfs -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.20/jspdf.plugin.autotable.min.js"></script>

<!-- Cargas de editor de texto -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
      
<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Articulos</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Articulos</li>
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
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Mantenimiento de artículos </h3>
          <div class="card-tools">
            <div class="input-group input-group-sm" style="width: 16rem">
              <span class="input-group-text">
                <i class="bi bi-search" aria-hidden="true"></i>
              </span>
              <input id="table-filter" type="search" class="form-control" placeholder="Filter rows…" aria-label="Filter rows">
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="d-flex gap-2 mb-3">
            <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
              Export CSV
            </button>
            <button id="export-pdf" type="button" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>
              Exportar a PDF
            </button>

            <button id="crearPost" type="button" class="btn btn-primary" onClick="crearPost()" data-bs-toggle="modal" data-bs-target="#editarModal">
              <i class="bi bi-patch-plus-fill"></i>
               Crear Post
            </button>

          </div>



          <div id="postTable" class="tabulator">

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

<!-- Modal de creación de articulos ------------------------------------------------------------------------->
<div class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="max-height:90vh;">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Editar un artículo</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="overflow-y:auto;">
                <div class="row">

                    <!-- Columna izquierda -->
                    <div class="col-md-8">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Contenido del artículo</div>
                            </div>

                            <!-- FORM -->
                            <form id = "formEditarPost">

                              <input type="hidden" id="inputEditarId" name="idPost" value=""/>
                              <input type="hidden" id="orden" name="orden" value="guardarPost"/>
                              <input type="hidden" id="inputEditarIdUsuario" name="idUsuario" value=""/>
                              <input type="hidden" id="inputEditarImagen" name="imagenFondo" value=""/>
                              <input type="hidden" id="inputEditarTexto" name="texto" value=""/>

                                <div class="card-body">
                                    <div class="row mb-3">
                                        <label for="inputEditarTitulo" class="col-sm-2 col-form-label">Título</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="inputEditarTitulo" name="titulo">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="inputEditarSubtitulo" class="col-sm-2 col-form-label">Subtítulo</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="inputEditarSubtitulo" name="subtitulo">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div id="editor"></div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="form-label" for="inputEditarCategoria"> Categoría</label>
                                        <select class="form-select" id="inputEditarCategoria" name="idCategoria">
                                            <!-- Aquí se meterán las categorías -->
                                        </select>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="inputEditarFecha" class="col-sm-12 col-form-label">Fecha de Creación</label>
                                        <div class="col-sm-4">
                                            <input type="date" class="form-control" id="inputEditarFecha" name="fechaCreacion">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-10">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       id="inputEditarPublicado"
                                                       name="publicado">
                                                <label class="form-check-label" for="inputEditarPublicado">Publicado</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Columna derecha -->
                    <div class="col-md-4">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <div class="card-title">Herramientas</div>
                            </div>
                            <div class="card-body">
                                <form class="row row-cols-lg-auto g-3 align-items-center">
                                    <div class="col-12">
                                        <div class="input-group">
                                            <div class="input-group-text">@</div>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="inlineUser"
                                                placeholder="Username">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <select class="form-select" id="inlineSelect">
                                            <option selected>Choose…</option>
                                            <option>One</option>
                                            <option>Two</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   id="inlineCheck">

                                            <label class="form-check-label"
                                                   for="inlineCheck">
                                                Remember me
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            Submit
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Salir sin guardar
                </button>

                <button id="botModalEditar"
                        type="button"
                        class="btn btn-primary">
                    Guardar cambios
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Modal de eliminar articulos-->
<div class="modal fade" id="borrarModal" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="eliminarModalLabel">Eliminar un artículo</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="callout callout-danger">
          <p class="mb-0 fw-semibold">¿Está seguro de que desea eliminar este artículo?</p>
          <small class="text-secondary">Esto no se puede deshacer.</small>
        </div>
        
        <div>
          <p class="mb-0 fw-semibold">Título</p>
          <small class="text-secondary" id="modalEliminarTitulo">

          </small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Autor</p>
          <small class="text-secondary" id="modalEliminarAutor">

          </small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Fecha de Creación</p>
          <small class="text-secondary" id="modalEliminarFecha">
          </small>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="botConfirmarEliminarPost">Confirmar eliminacion</button>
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

creaTabla();

function creaTabla(){
    $.ajax({
        method: "POST",
        url: "controladores/controladorPostAdmin.php",
        data: {
            'orden': 'listarPosts'
        }
    }).done(function(respuesta){
      //console.log(respuesta);
      respuesta = JSON.parse(respuesta);

        // Usamos Tabulator, cargado en el index
        var table = new Tabulator("#postTable", {
            data:respuesta, //assign data to table
            pagination: true,
            paginationSize: 10,
            paginationSizeSelector: [10, 25, 50, 100],
            movableColumns: true,
            //autoColumns:true, //create columns from data field names
            columns:[
              {field:"idCategoria", visible:false},
              {field:"texto", visible:false },
              {field:"idUsuario", visible:false},
              {field:"imagenFondo", title:"Imagen de fondo", visible:false},
              {field:"idPost", title:"Nº", hozAlign:"center", width:"5%" },
              {field:"titulo", title: "Título", headerFilter: 'input'},
              {field:"nombreUsuario", title:"Usuario"},
              {field:"nombreCategoria", title:"Categoria"},
              {field:"fechaCreacion", title:"Fecha de Creación"},
              {field:"publicado", title:"Publicado", formatter: function(cell) {
                      return Number(cell.getValue()) === 1 ? "✔️" : "❌";
                  },headerFilter: 'tickCross'}
            ],
            layout:"fitColumns",      //fit columns to width of table
            //pagination:"local",       //paginate the data            
        });
        
        // Añadimos una columna para los botones de editar y eliminar
        table.on("tableBuilt", function () {
          table.addColumn({
              title: "Acciones",
              field: "acciones",
              download: false,
              formatter: function (cell) {
                  const datos = cell.getRow().getData();
                  return `
                      <button class="btn btn-primary btn-sm" id="`+datos.idPost+`" onClick="editaPost()" data-bs-toggle="modal" data-bs-target="#editarModal">Editar</button>
                      <button class="btn btn-danger btn-sm" id="`+datos.idPost+`" onClick="borraPost()" data-bs-toggle="modal" data-bs-target="#borrarModal">Borrar</button>
                  `;
              }
          }, false); // Fin addColumn
        }); // Fin table.on

        // Funcionalidad de botones de descarga y exportacion
        $('#export-csv').click(function(){
            table.download("csv", "articulos.csv")
        });

        $('#export-pdf').click(function(){
            table.download("pdf", "articulos.pdf", {
              orientation: "portrait",
              title: "Artículos del Superblog",
              jsPDF: {
                  unit: "cm",
              },
              autoTable: {
                  margin: {
                      top: 2,
                      right: 2,
                      bottom: 2,
                      left: 2
                  },
                  // Estilo por defecto de todas las celdas
                  styles: {
                      fontSize: 10,
                      textColor: [0, 0, 0],          // texto negro
                      fillColor: [255, 255, 255],    // fondo blanco
                      lineColor: [180, 180, 180],    // líneas grises
                      lineWidth: 0.02
                  },
                  // Encabezado
                  headStyles: {
                      fillColor: [0, 70, 160],       // azul
                      textColor: [255, 255, 255],    // blanco
                      lineColor: [0, 70, 160],       // mismo azul (sin líneas grises)
                      lineWidth: 0.02,
                      fontStyle: "bold"
                  },
                  // Filas de datos
                  bodyStyles: {
                      fillColor: [255, 255, 255],
                      textColor: [0, 0, 0]
                  }
              },
              documentProcessing: function(doc) {
                  // Número de página centrado en el margen inferior
                  const pageCount = doc.internal.getNumberOfPages();
                  for (let i = 1; i <= pageCount; i++) {
                      doc.setPage(i);
                      doc.setFontSize(10);
                      doc.setTextColor(100);
                      const pageWidth = doc.internal.pageSize.getWidth();
                      const pageHeight = doc.internal.pageSize.getHeight();
                      doc.text(
                          "Página " + i + " de " + pageCount,
                          pageWidth / 2,
                          pageHeight - 0.8,
                          { align: "center" }
                      );
                  }
              }
          });
        }); // Fin del botón de exportacion a pdf

        
        document.getElementById('table-filter').addEventListener('input', (event) => {
          const value = event.target.value;
          if (value) {
            table.setFilter([
              [
                { field: 'titulo', type: 'like', value: value },
                { field: 'subtitulo', type: 'like', value: value },
              ],
            ]);
          } else {
            table.clearFilter();
          }
        });

    }); // Fin ajax
} // Fin crea Tabla()

function crearPost(){
  event.preventDefault();
  let categoriaArticulo

  quill.clipboard.dangerouslyPasteHTML('');
  $('#inputEditarId').val('');
  $('#inputEditarTitulo').val('');
  $('#inputEditarSubtitulo').val('');
  $('#inputEditarTexto').val('');
  $('#inputEditarFecha').val('');
  $('#inputEditarImagen').val('');
  $('#inputEditarPublicado').prop('checked', true);
  $('#botModalEditar').click(confirmarEditarPost);

  // Rellenamos los input de categorias con todas
    $.ajax({
        method: "POST",
        url: "controladores/controladorPostAdmin.php",
        data:{
            "orden": "listarCategorias",
        },
    }).done(function(respuesta){
        if(respuesta.error){
          console.log(respuesta.error);
        }else{
          //console.log(respuesta);
          respuesta=JSON.parse(respuesta);

          $('#inputEditarCategoria').text('');
          let option = '<option selected>Seleccione una categoría</option>'
          $('#inputEditarCategoria').append(option)
          for(let categoria of respuesta){
              option = '<option value="'+categoria.idCategoria+'">'+categoria.nombreCategoria+'</option>';

              $('#inputEditarCategoria').append(option)
            } // Fin for

        } // Fin else
    }); // Fin ajax

} // Fin crearPost()

function editaPost(){
  event.preventDefault();
  const id = event.target.id;
  let categoriaArticulo;

  // Recogemos los datos del post para rellenarlos en el formulario como placeholders
  $.ajax({
      method: "POST",
      url: "controladores/controladorPostAdmin.php",
      data:{
          "orden": "buscarPost",
          "idPost": id
      },
    }).done(function(respuesta){
      if(respuesta.error){
        console.log(respuesta.error);
      }else{
        //console.log(respuesta);
        respuesta=JSON.parse(respuesta);

        $('#inputEditarId').val(respuesta.idPost);
        $('#inputEditarIdUsuario').val(respuesta.idUsuario);
        $('#inputEditarTitulo').val(respuesta.titulo);
        $('#inputEditarSubtitulo').val(respuesta.subtitulo);
        quill.clipboard.dangerouslyPasteHTML(respuesta.texto);
        //$('#inputEditarTexto').val(respuesta.texto);
        $('#inputEditarFecha').val(respuesta.fechaCreacion);
        $('#inputEditarImagen').val(respuesta.imagenFondo);
        categoriaArticulo = respuesta.idCategoria; // Para usarlo en el siguiente ajax de las categorias

        if(respuesta.publicado == 1){
          $('#inputEditarPublicado').prop('checked', true);
        }else{
          $('#inputEditarPublicado').prop('checked', false);
        }

      } // Fin else
    }); // Fin ajax


  // Rellenamos los input de categorias con todas, y como placeholder la que tenga el post inicialmente
    $.ajax({
        method: "POST",
        url: "controladores/controladorPostAdmin.php",
        data:{
            "orden": "listarCategorias",
        },
    }).done(function(respuesta){
        if(respuesta.error){
          console.log(respuesta.error);
        }else{
          //console.log(respuesta);
          respuesta=JSON.parse(respuesta);

          $('#inputEditarCategoria').text('');
          for(let categoria of respuesta){

            if(categoriaArticulo == categoria['idCategoria']){
              let option = '<option selected value="'+categoria['idCategoria']+'">'+categoria['nombreCategoria']+'</option>';
              $('#inputEditarCategoria').append(option);
            }else{
              let option = '<option value="'+categoria['idCategoria']+'">'+categoria['nombreCategoria']+'</option>';
              $('#inputEditarCategoria').append(option);
            }
          } // Fin for
          
          // Le damos un listener al boton de confirmar
          $('#botModalEditar').click(confirmarEditarPost);

        } // Fin else
    }); // Fin ajax

} // Fin editaPost()

function confirmarEditarPost(){

  // Recogemos el contenido del editor quill y lo colocamos como value del campo formulario input
  $('#inputEditarTexto').val(quill.getSemanticHTML());
  
  let datos = $('#formEditarPost').serialize();

    $.ajax({
      method: "POST",
      url: "controladores/controladorPostAdmin.php",
      data: datos
    }).done(function(respuesta){
      if(respuesta.error){
        console.log(respuesta.error);
      }else{
        console.log(respuesta);
        respuesta=JSON.parse(respuesta);

        $('#editarModal').modal('hide');
        
        // Personalizamos el toast de información
        if(respuesta.exito){
          $('#toastTitulo').text('Correcto')
          $('#toastMensaje').text(respuesta.exito)
          $('#toastIcono').text('')
          $('#toastIcono').append('<i class="bi bi-hand-thumbs-up"></i> &nbsp;')
          $('#toastHeader').removeClass('bg-danger')
          $('#toastHeader').addClass('bg-success')
        }else{
          $('#toastTitulo').text('Error')
          $('#toastMensaje').text(respuesta.error)
          $('#toastIcono').text('')
          $('#toastIcono').append('<i class="bi bi-exclamation-triangle"></i>&nbsp; ')
          $('#toastHeader').removeClass('bg-success')
          $('#toastHeader').addClass('bg-danger')
        }
        muestraToast();
        $('#postTable').text('');
        creaTabla();

      } // Fin else
    }); // Fin ajax

} // Fin confirmarEditarPost()

function borraPost(){
  event.preventDefault();
  const id = event.target.id;

  $.ajax({
        method: "POST",
        url: "controladores/controladorPostAdmin.php",
        data:{
            "orden": "buscarPost",
            "idPost": id
        },
    }).done(function(respuesta){
        if(respuesta.error){
          console.log(respuesta.error);
        }else{
        //console.log(respuesta);
        respuesta=JSON.parse(respuesta);

        $('#modalEliminarTitulo').text(respuesta.titulo);
        $('#modalEliminarAutor').text(respuesta.nombreUsuario);
        $('#modalEliminarFecha').text(respuesta.fechaCreacion);

        // Le damos un onClick al boton de confirmar del modal
        $('#botConfirmarEliminarPost').attr('onclick', `confirmarEliminarPost(${respuesta.idPost})`);
            
        } // Fin else
    }); // Fin ajax
} // Fin borraPost()

function confirmarEliminarPost(idPost){

  $.ajax({
      method: "POST",
      url: "controladores/controladorPostAdmin.php",
      data:{
          "orden": "borrar",
          "idPost": idPost
      },
  }).done(function(respuesta){
      if(respuesta.error){
          console.log(respuesta.error);
      }else{
        respuesta=JSON.parse(respuesta)
        $('#borrarModal').modal('hide');
        
        // Personalizamos el toast de información
        if(respuesta.exito){
          $('#toastTitulo').text('Correcto')
          $('#toastMensaje').text(respuesta.exito)
          $('#toastIcono').text('')
          $('#toastIcono').append('<i class="bi bi-hand-thumbs-up"></i> &nbsp;')
          $('#toastHeader').removeClass('bg-danger')
          $('#toastHeader').addClass('bg-success')
        }else{
          $('#toastTitulo').text('Error')
          $('#toastMensaje').text(respuesta.error)
          $('#toastIcono').text('')
          $('#toastIcono').append('<i class="bi bi-exclamation-triangle"></i>&nbsp; ')
          $('#toastHeader').removeClass('bg-success')
          $('#toastHeader').addClass('bg-danger')
        }
        muestraToast();
        $('#postTable').text('');
        creaTabla();
      } // Fin else
  }); // Fin ajax
    
} // Fin confirmarEliminarPost()

function muestraToast() {
    const toastLiveExample = document.getElementById('liveToast');
    const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample);
    toastBootstrap.show();
} // Fin muestraTostada()

// Cosas para el editor de texto
//Editor Quill ---------------------------------------------------------------------
  const toolbarOptions = [
  [
    { font: [] },
    { size: ['small', false, 'large', 'huge'] }
  ],
  [
    'bold', 'italic', 'underline', 'strike',
    { script: 'sub' }, { script: 'super' },
    { color: [] },
    { background: [] }
  ],
  [
    { align: [] },
    { header: 1 },
    { header: 2 },
    { header: 3 }
  ],
  [
    'blockquote',
    'link',
    'image',
    'video'
  ],
  [
    { list: 'ordered' },
    { list: 'bullet' },
    { list: 'check' },
    { indent: '-1' },
    { indent: '+1' }
  ],
  [
    'undo',
    'redo',
    'clean'
  ]
];
//lo siguiente agrega css a la página para que el separador sea una linea gris vertical
if (!$('#quill-toolbar-style').length) {
    $('<style id="quill-toolbar-style">.ql-toolbar .ql-formats:not(:last-child){border-right:1px solid #ddd;padding-right:10px;margin-right:10px}</style>').appendTo('head');
}
//definir los iconos de deshacer/rehacer
  const icons = Quill.import('ui/icons');
  icons.undo = '<i class="bi bi-arrow-counterclockwise"></i>';
  icons.redo = '<i class="bi bi-arrow-clockwise"></i>';

  const quill = new Quill('#editor', {
    modules: {
        history: {          // Enable with custom configurations
          delay: 2500,
          userOnly: true,
          maxStack: 50
        },
        toolbar: toolbarOptions,
    },
    handlers: {
        undo() {
          this.quill.history.undo();
        },
        redo() {
          this.quill.history.redo();
        }
      },
    theme: 'snow',
  });


const html = '<p>Tu</p><p>madre</p>';
quill.clipboard.dangerouslyPasteHTML(html);
const resultadoHtml = quill.getSemanticHTML();

</script>
