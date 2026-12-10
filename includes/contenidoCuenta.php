<main class="container px-4 px-lg-5 mb-5" data-requiere-sesion>
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-7">

            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5 mb-0">Foto de perfil</h2>
                </div>
                <form id="formAvatar" novalidate>
                    <div class="card-body d-flex align-items-center flex-wrap gap-4">
                        <img id="imgAvatar" src="assets/avatar.png" alt="Foto de perfil" class="rounded-circle border" width="128" height="128" style="object-fit: cover;">
                        <div class="flex-grow-1">
                            <input type="file" class="form-control" id="inputAvatar" accept="image/jpeg,image/png,image/gif,image/webp">
                            <div class="form-text">JPG, PNG, GIF o WebP, de hasta 5 MB. Se recorta a cuadrado.</div>
                        </div>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <button type="submit" class="btn btn-primary text-uppercase">Subir foto</button>
                        <button type="button" class="btn btn-outline-secondary text-uppercase" id="botQuitarAvatar">Quitar foto</button>
                    </div>
                </form>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5 mb-0">Datos personales</h2>
                </div>
                <form id="formPerfil" novalidate>
                    <div class="card-body">
                        <dl class="row mb-4">
                            <dt class="col-sm-4">Usuario</dt>
                            <dd class="col-sm-8" id="perfilUsername">—</dd>
                            <dt class="col-sm-4">Rol</dt>
                            <dd class="col-sm-8" id="perfilRol">—</dd>
                            <dt class="col-sm-4">Miembro desde</dt>
                            <dd class="col-sm-8" id="perfilRegistro">—</dd>
                            <dt class="col-sm-4">Último acceso</dt>
                            <dd class="col-sm-8" id="perfilAcceso">—</dd>
                        </dl>

                        <div class="mb-3">
                            <label for="inputPerfilNombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="inputPerfilNombre" maxlength="50" autocomplete="given-name" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="inputPerfilApellido1" class="form-label">Primer apellido</label>
                                <input type="text" class="form-control" id="inputPerfilApellido1" maxlength="50" autocomplete="family-name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="inputPerfilApellido2" class="form-label">Segundo apellido</label>
                                <input type="text" class="form-control" id="inputPerfilApellido2" maxlength="50">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="inputPerfilEmail" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="inputPerfilEmail" maxlength="100" autocomplete="email" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary text-uppercase">Guardar datos</button>
                    </div>
                </form>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5 mb-0">Cambiar contraseña</h2>
                </div>
                <form id="formPassword" novalidate>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="inputPasswordActual" class="form-label">Contraseña actual</label>
                            <input type="password" class="form-control" id="inputPasswordActual" autocomplete="current-password" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword1" class="form-label">Contraseña nueva</label>
                            <input type="password" class="form-control" id="inputPassword1" autocomplete="new-password" required>
                            <div class="form-text">Al menos 8 caracteres, con mayúsculas, minúsculas, un número y un carácter especial, sin espacios.</div>
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword2" class="form-label">Repita la contraseña nueva</label>
                            <input type="password" class="form-control" id="inputPassword2" autocomplete="new-password" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary text-uppercase">Cambiar contraseña</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>

<script>
    $(function() {
        const urlControlador = 'controladores/controladorPerfil.php';
        const patronPassword = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,}$/;

        function formatearFecha(valor) {
            if (!valor) {
                return '—';
            }

            const fecha = new Date(String(valor).substring(0, 10) + 'T00:00:00');

            return isNaN(fecha) ? '—' : fecha.toLocaleDateString('es-ES');
        }

        function fallo(xhr) {
            if (xhr.status === 401) {
                window.location.href = 'index.php';
                return;
            }

            mostrarAviso('error', mensajeError(xhr));
        }

        function cargarPerfil() {
            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'buscar'
                }
            }).done(function(respuesta) {
                $('#imgAvatar').attr('src', respuesta.avatarUrl);
                $('#perfilUsername').text(respuesta.username);
                $('#perfilRol').text(respuesta.nombreRol);
                $('#perfilRegistro').text(formatearFecha(respuesta.fechaRegistro));
                $('#perfilAcceso').text(formatearFecha(respuesta.ultimoAcceso));

                $('#inputPerfilNombre').val(respuesta.nombreUsuario);
                $('#inputPerfilApellido1').val(respuesta.apellido1);
                $('#inputPerfilApellido2').val(respuesta.apellido2);
                $('#inputPerfilEmail').val(respuesta.email);
            }).fail(fallo);
        }

        $('#formPerfil').on('submit', function(evento) {
            evento.preventDefault();

            const boton = $(this).find('[type="submit"]').prop('disabled', true);

            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'guardarDatos',
                    'nombreUsuario': $('#inputPerfilNombre').val(),
                    'apellido1': $('#inputPerfilApellido1').val(),
                    'apellido2': $('#inputPerfilApellido2').val(),
                    'email': $('#inputPerfilEmail').val()
                }
            }).done(function(respuesta) {
                mostrarAviso('exito', respuesta.exito);
                cargarPerfil();
            }).fail(fallo).always(function() {
                boton.prop('disabled', false);
            });
        });

        $('#formPassword').on('submit', function(evento) {
            evento.preventDefault();

            const password1 = $('#inputPassword1').val();
            const password2 = $('#inputPassword2').val();

            if (!patronPassword.test(password1)) {
                mostrarAviso('error', 'La contraseña debe tener al menos ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.');
                return;
            }

            if (password1 !== password2) {
                mostrarAviso('error', 'Las contraseñas nuevas no coinciden.');
                return;
            }

            const boton = $(this).find('[type="submit"]').prop('disabled', true);

            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'cambiarPassword',
                    'passwordActual': $('#inputPasswordActual').val(),
                    'password1': password1,
                    'password2': password2
                }
            }).done(function(respuesta) {
                $('#formPassword')[0].reset();
                mostrarAviso('exito', respuesta.exito);
            }).fail(fallo).always(function() {
                boton.prop('disabled', false);
            });
        });

        const bytesMaximos = 5 * 1024 * 1024;

        $('#inputAvatar').on('change', function() {
            const archivo = this.files[0];

            if (archivo) {
                $('#imgAvatar').attr('src', URL.createObjectURL(archivo));
            } else {
                cargarPerfil();
            }
        });

        $('#formAvatar').on('submit', function(evento) {
            evento.preventDefault();

            const archivo = $('#inputAvatar')[0].files[0];

            if (!archivo) {
                mostrarAviso('error', 'Seleccione una imagen.');
                return;
            }

            if (archivo.size > bytesMaximos) {
                mostrarAviso('error', 'La imagen supera el máximo de 5 MB.');
                return;
            }

            const datos = new FormData();
            datos.append('orden', 'cambiarAvatar');
            datos.append('avatar', archivo);

            const boton = $(this).find('[type="submit"]').prop('disabled', true);

            $.ajax({
                method: "POST",
                url: urlControlador,
                data: datos,
                processData: false,
                contentType: false
            }).done(function(respuesta) {
                $('#formAvatar')[0].reset();
                mostrarAviso('exito', respuesta.exito);
                cargarPerfil();
            }).fail(fallo).always(function() {
                boton.prop('disabled', false);
            });
        });

        $('#botQuitarAvatar').on('click', function() {
            const boton = $(this).prop('disabled', true);

            $.ajax({
                method: "POST",
                url: urlControlador,
                data: {
                    'orden': 'quitarAvatar'
                }
            }).done(function(respuesta) {
                $('#formAvatar')[0].reset();
                mostrarAviso('exito', respuesta.exito);
                cargarPerfil();
            }).fail(fallo).always(function() {
                boton.prop('disabled', false);
            });
        });

        $(document).on('sesionRevisada', cargarPerfil);
    });
</script>