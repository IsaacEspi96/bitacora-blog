<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Categorías</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Categorías</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Mantenimiento de categorías</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 16rem">
                            <span class="input-group-text">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input id="filtroCategorias" type="search" class="form-control" placeholder="Filtrar por nombre…" aria-label="Filtrar por nombre">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2 mb-3">
                        <button id="botNuevaCategoria" type="button" class="btn btn-primary">
                            <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>
                            Nueva categoría
                        </button>
                    </div>

                    <div id="tablaCategorias"></div>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="modalCategoria" tabindex="-1" aria-labelledby="tituloModalCategoria" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formCategoria" novalidate>
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="tituloModalCategoria">Nueva categoría</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="inputCategoriaId" value="">
                    <div class="mb-3">
                        <label for="inputCategoriaNombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="inputCategoriaNombre" maxlength="50" autocomplete="off" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBorrarCategoria" tabindex="-1" aria-labelledby="tituloModalBorrarCategoria" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tituloModalBorrarCategoria">Eliminar una categoría</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="callout callout-danger">
                    <p class="mb-0 fw-semibold">¿Está seguro de que desea eliminar esta categoría?</p>
                    <small class="text-secondary">Esto no se puede deshacer.</small>
                </div>
                <div>
                    <p class="mb-0 fw-semibold">Nombre</p>
                    <small class="text-secondary" id="borrarCategoriaNombre"></small>
                </div>
                <div id="borrarCategoriaAviso" class="alert alert-warning mt-3 mb-0 d-none" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-danger" id="botConfirmarBorrarCategoria">Confirmar eliminación</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(function() {
        const urlControlador = 'controladores/controladorCategoriaAdmin.php';
        let tabla = null;

        const modalCategoria = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCategoria'));
        const modalBorrar = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBorrarCategoria'));

        function cargarTabla() {
            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'listar'
                }
            }).done(function(respuesta) {
                if (tabla !== null) {
                    tabla.setData(respuesta);
                    return;
                }

                tabla = new Tabulator('#tablaCategorias', {
                    data: respuesta,
                    index: 'idCategoria',
                    layout: 'fitColumns',
                    pagination: true,
                    paginationSize: 10,
                    paginationSizeSelector: [10, 25, 50],
                    placeholder: 'No hay categorías todavía.',
                    columns: [{
                            field: 'idCategoria',
                            title: 'Nº',
                            hozAlign: 'center',
                            width: 80
                        },
                        {
                            field: 'nombreCategoria',
                            title: 'Nombre'
                        },
                        {
                            field: 'totalPosts',
                            title: 'Artículos',
                            hozAlign: 'center',
                            width: 130
                        },
                        {
                            field: 'acciones',
                            title: 'Acciones',
                            hozAlign: 'center',
                            headerSort: false,
                            width: 200,
                            formatter: function(celda) {
                                const id = parseInt(celda.getRow().getData().idCategoria, 10);
                                return '<button type="button" class="btn btn-primary btn-sm btn-editar" data-id="' + id + '">Editar</button> <button type="button" class="btn btn-danger btn-sm btn-borrar" data-id="' + id + '">Borrar</button>';
                            }
                        }
                    ]
                });
            });
        }

        $('#botNuevaCategoria').on('click', function() {
            $('#tituloModalCategoria').text('Nueva categoría');
            $('#inputCategoriaId').val('');
            $('#inputCategoriaNombre').val('');
            modalCategoria().show();
        });

        $('#tablaCategorias').on('click', '.btn-editar', function() {
            const datos = tabla.getRow($(this).data('id')).getData();

            $('#tituloModalCategoria').text('Editar categoría');
            $('#inputCategoriaId').val(datos.idCategoria);
            $('#inputCategoriaNombre').val(datos.nombreCategoria);
            modalCategoria().show();
        });

        document.getElementById('modalCategoria').addEventListener('shown.bs.modal', function() {
            $('#inputCategoriaNombre').trigger('focus');
        });

        $('#formCategoria').on('submit', function(evento) {
            evento.preventDefault();

            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'guardar',
                    'idCategoria': $('#inputCategoriaId').val(),
                    'nombreCategoria': $('#inputCategoriaNombre').val()
                }
            }).done(function(respuesta) {
                modalCategoria().hide();
                mostrarAviso('exito', respuesta.exito);
                cargarTabla();
            });
        });

        $('#tablaCategorias').on('click', '.btn-borrar', function() {
            const datos = tabla.getRow($(this).data('id')).getData();
            const total = parseInt(datos.totalPosts, 10);
            const tieneArticulos = total > 0;

            $('#borrarCategoriaNombre').text(datos.nombreCategoria);
            $('#borrarCategoriaAviso')
                .text(tieneArticulos ? 'No se puede eliminar: tiene ' + total + ' artículo(s). Muévelos antes a otra categoría.' : '')
                .toggleClass('d-none', !tieneArticulos);
            $('#botConfirmarBorrarCategoria').prop('disabled', tieneArticulos).data('id', datos.idCategoria);
            modalBorrar().show();
        });

        $('#botConfirmarBorrarCategoria').on('click', function() {
            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'borrar',
                    'idCategoria': $(this).data('id')
                }
            }).done(function(respuesta) {
                mostrarAviso('exito', respuesta.exito);
                cargarTabla();
            }).always(function() {
                modalBorrar().hide();
            });
        });

        $('#filtroCategorias').on('input', function() {
            if (tabla === null) {
                return;
            }

            const valor = $(this).val();

            if (valor) {
                tabla.setFilter('nombreCategoria', 'like', valor);
            } else {
                tabla.clearFilter();
            }
        });

        cargarTabla();
    });
</script>