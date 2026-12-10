<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Usuarios</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Usuarios</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Mantenimiento de usuarios</h3>
          <div class="card-tools">
            <div class="input-group input-group-sm" style="width: 16rem">
              <span class="input-group-text">
                <i class="bi bi-search" aria-hidden="true"></i>
              </span>
              <input id="filtroUsuarios" type="search" class="form-control" placeholder="Filtrar por usuario…" aria-label="Filtrar por usuario">
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="d-flex gap-2 mb-3">
            <button id="botNuevoUsuario" type="button" class="btn btn-primary">
              <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i>
              Nuevo usuario
            </button>
          </div>

          <div id="tablaUsuarios"></div>
        </div>
      </div>
    </div>
  </div>
</main>

<div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="tituloModalUsuario" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formUsuario" novalidate>
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="tituloModalUsuario">Nuevo usuario</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-3 d-none" id="bloqueAvatarUsuario">
            <img id="imgAvatarUsuario" src="" alt="" class="rounded-circle border" width="96" height="96" style="object-fit: cover;">
            <div>
              <button type="button" class="btn btn-outline-danger btn-sm mt-2 d-none" id="botQuitarAvatarUsuario">Quitar foto</button>
            </div>
          </div>
          <input type="hidden" id="inputUsuarioId" value="">

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="inputUsuarioUsername" class="form-label">Usuario</label>
              <input type="text" class="form-control" id="inputUsuarioUsername" maxlength="30" autocomplete="off" required>
              <div class="form-text" id="ayudaUsername">Entre 3 y 30 caracteres: letras, números, punto, guion o guion bajo. No se podrá cambiar después.</div>
            </div>
            <div class="col-md-6 mb-3">
              <label for="inputUsuarioRol" class="form-label">Rol</label>
              <select class="form-select" id="inputUsuarioRol">
                <option value="1">Administrador</option>
                <option value="2">Editor</option>
                <option value="3">Lector</option>
              </select>
              <div class="form-text d-none" id="ayudaRol">No puedes cambiar tu propio rol.</div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="inputUsuarioNombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="inputUsuarioNombre" maxlength="50" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="inputUsuarioApellido1" class="form-label">Primer apellido</label>
              <input type="text" class="form-control" id="inputUsuarioApellido1" maxlength="50">
            </div>
            <div class="col-md-4 mb-3">
              <label for="inputUsuarioApellido2" class="form-label">Segundo apellido</label>
              <input type="text" class="form-control" id="inputUsuarioApellido2" maxlength="50">
            </div>
          </div>

          <div class="mb-3">
            <label for="inputUsuarioEmail" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="inputUsuarioEmail" maxlength="100" autocomplete="off" required>
          </div>

          <div class="mb-3">
            <label for="inputUsuarioPassword" class="form-label" id="etiquetaPassword">Contraseña</label>
            <input type="password" class="form-control" id="inputUsuarioPassword" autocomplete="new-password">
            <div class="form-text" id="ayudaPassword">Al menos 8 caracteres, con mayúsculas, minúsculas, un número y un carácter especial, sin espacios.</div>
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

<div class="modal fade" id="modalBorrarUsuario" tabindex="-1" aria-labelledby="tituloModalBorrarUsuario" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="tituloModalBorrarUsuario">Eliminar un usuario</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="callout callout-danger">
          <p class="mb-0 fw-semibold">¿Está seguro de que desea eliminar este usuario?</p>
          <small class="text-secondary">Esto no se puede deshacer.</small>
        </div>
        <div>
          <p class="mb-0 fw-semibold">Usuario</p>
          <small class="text-secondary" id="borrarUsuarioNombre"></small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-danger" id="botConfirmarBorrarUsuario">Confirmar eliminación</button>
      </div>
    </div>
  </div>
</div>

<script>
  $(function() {
    const urlControlador = 'controladores/controladorUserAdmin.php';
    const miId = <?= (int) idUsuarioActual() ?>;
    let tabla = null;

    const modalUsuario = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUsuario'));
    const modalBorrar = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBorrarUsuario'));

    function formatearFecha(valor) {
      if (!valor) {
        return '—';
      }

      const fecha = new Date(String(valor).substring(0, 10) + 'T00:00:00');

      return isNaN(fecha) ? '—' : fecha.toLocaleDateString('es-ES');
    }

    function prepararDatos(lista) {
      return lista.map(function(usuario) {
        return Object.assign({}, usuario, {
          apellidos: [usuario.apellido1, usuario.apellido2].filter(Boolean).join(' '),
          ultimoAccesoTexto: formatearFecha(usuario.ultimoAcceso)
        });
      });
    }

    function cargarTabla() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'listarUsuarios'
        }
      }).done(function(respuesta) {
        const datos = prepararDatos(respuesta);

        if (tabla !== null) {
          tabla.setData(datos);
          return;
        }

        tabla = new Tabulator('#tablaUsuarios', {
          data: datos,
          index: 'idUsuario',
          layout: 'fitColumns',
          pagination: true,
          paginationSize: 10,
          paginationSizeSelector: [10, 25, 50],
          placeholder: 'No hay usuarios.',
          columns: [{
              field: 'idUsuario',
              title: 'Nº',
              hozAlign: 'center',
              width: 70
            },
            {
              field: 'username',
              title: 'Usuario',
              formatter: function(celda) {
                const datos = celda.getRow().getData();

                return $('<div class="d-flex align-items-center">')
                  .append($('<img class="rounded-circle me-2" width="32" height="32" alt="" style="object-fit: cover;">').attr('src', datos.avatarUrl))
                  .append($('<span>').text(datos.username))
                  .prop('outerHTML');
              }
            },
            {
              field: 'nombreUsuario',
              title: 'Nombre'
            },
            {
              field: 'apellidos',
              title: 'Apellidos'
            },
            {
              field: 'email',
              title: 'Correo electrónico'
            },
            {
              field: 'nombreRol',
              title: 'Rol',
              width: 140
            },
            {
              field: 'ultimoAccesoTexto',
              title: 'Último acceso',
              width: 140
            },
            {
              field: 'acciones',
              title: 'Acciones',
              hozAlign: 'center',
              headerSort: false,
              width: 190,
              formatter: function(celda) {
                const id = parseInt(celda.getRow().getData().idUsuario, 10);
                const desactivado = id === miId ? ' disabled' : '';

                return '<button type="button" class="btn btn-primary btn-sm btn-editar" data-id="' + id + '">Editar</button> <button type="button" class="btn btn-danger btn-sm btn-borrar" data-id="' + id + '"' + desactivado + '>Borrar</button>';
              }
            }
          ]
        });
      });
    }

    $('#botNuevoUsuario').on('click', function() {
      $('#bloqueAvatarUsuario').addClass('d-none');
      $('#tituloModalUsuario').text('Nuevo usuario');
      $('#inputUsuarioId').val('');
      $('#inputUsuarioUsername').val('').prop('readonly', false);
      $('#ayudaUsername').removeClass('d-none');
      $('#inputUsuarioNombre').val('');
      $('#inputUsuarioApellido1').val('');
      $('#inputUsuarioApellido2').val('');
      $('#inputUsuarioEmail').val('');
      $('#inputUsuarioRol').val('3').prop('disabled', false);
      $('#ayudaRol').addClass('d-none');
      $('#etiquetaPassword').text('Contraseña');
      $('#inputUsuarioPassword').val('');
      modalUsuario().show();
    });

    $('#tablaUsuarios').on('click', '.btn-editar', function() {
      const datos = tabla.getRow($(this).data('id')).getData();
      const esPropio = parseInt(datos.idUsuario, 10) === miId;

      $('#imgAvatarUsuario').attr('src', datos.avatarUrl);
      $('#bloqueAvatarUsuario').removeClass('d-none');
      $('#botQuitarAvatarUsuario').toggleClass('d-none', !datos.tieneAvatar);
      $('#tituloModalUsuario').text('Editar usuario');
      $('#inputUsuarioId').val(datos.idUsuario);
      $('#inputUsuarioUsername').val(datos.username).prop('readonly', true);
      $('#ayudaUsername').addClass('d-none');
      $('#inputUsuarioNombre').val(datos.nombreUsuario);
      $('#inputUsuarioApellido1').val(datos.apellido1);
      $('#inputUsuarioApellido2').val(datos.apellido2);
      $('#inputUsuarioEmail').val(datos.email);
      $('#inputUsuarioRol').val(String(datos.idRol)).prop('disabled', esPropio);
      $('#ayudaRol').toggleClass('d-none', !esPropio);
      $('#etiquetaPassword').text('Nueva contraseña (opcional)');
      $('#inputUsuarioPassword').val('');
      modalUsuario().show();
    });

    document.getElementById('modalUsuario').addEventListener('shown.bs.modal', function() {
      $($('#inputUsuarioId').val() === '' ? '#inputUsuarioUsername' : '#inputUsuarioNombre').trigger('focus');
    });

    $('#formUsuario').on('submit', function(evento) {
      evento.preventDefault();

      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'guardarUsuario',
          'idUsuario': $('#inputUsuarioId').val(),
          'username': $('#inputUsuarioUsername').val(),
          'nombreUsuario': $('#inputUsuarioNombre').val(),
          'apellido1': $('#inputUsuarioApellido1').val(),
          'apellido2': $('#inputUsuarioApellido2').val(),
          'email': $('#inputUsuarioEmail').val(),
          'idRol': $('#inputUsuarioRol').val(),
          'password': $('#inputUsuarioPassword').val()
        }
      }).done(function(respuesta) {
        modalUsuario().hide();
        mostrarAviso('exito', respuesta.exito);
        cargarTabla();
      });
    });

    $('#tablaUsuarios').on('click', '.btn-borrar', function() {
      const datos = tabla.getRow($(this).data('id')).getData();

      $('#borrarUsuarioNombre').text(datos.username);
      $('#botConfirmarBorrarUsuario').data('id', datos.idUsuario);
      modalBorrar().show();
    });

    $('#botConfirmarBorrarUsuario').on('click', function() {
      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'borrar',
          'idUsuario': $(this).data('id')
        }
      }).done(function(respuesta) {
        mostrarAviso('exito', respuesta.exito);
        cargarTabla();
      }).always(function() {
        modalBorrar().hide();
      });
    });

    $('#filtroUsuarios').on('input', function() {
      if (tabla === null) {
        return;
      }

      const valor = $(this).val();

      if (valor) {
        tabla.setFilter('username', 'like', valor);
      } else {
        tabla.clearFilter();
      }
    });

    $('#botQuitarAvatarUsuario').on('click', function() {
      const boton = $(this).prop('disabled', true);
      const idUsuario = $('#inputUsuarioId').val();

      $.ajax({
        method: "POST",
        url: urlControlador,
        data: {
          'orden': 'quitarAvatar',
          'idUsuario': idUsuario
        }
      }).done(function(respuesta) {
        $('#imgAvatarUsuario').attr('src', respuesta.avatarUrl);
        boton.addClass('d-none');

        if (parseInt(idUsuario, 10) === miId) {
          $('.avatar-cabecera').attr('src', respuesta.avatarUrl);
        }

        mostrarAviso('exito', respuesta.exito);
        cargarTabla();
      }).always(function() {
        boton.prop('disabled', false);
      });
    });

    cargarTabla();
  });
</script>