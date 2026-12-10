<style>
    @media (min-width: 992px) {
        .navbar .dropdown:hover .dropdown-menu {
            display: block;
            margin-top: 0;
        }
    }
</style>

<div class="modal fade" id="modalLogin" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="loginModalLabel">Acceso de usuarios</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="loginForm" novalidate>
                    <div class="form-floating">
                        <input class="form-control" id="username" type="text" autocomplete="username" placeholder="Usuario" />
                        <label for="username">Usuario:</label>
                    </div>
                    <div class="form-floating">
                        <input class="form-control" id="contraseña" type="password" autocomplete="current-password" placeholder="Contraseña" />
                        <label for="contraseña">Contraseña:</label>
                        <div class="invalid-feedback">Usuario o contraseña incorrectos.</div>
                    </div>
                    <div class="form-check mt-4">
                        <input class="form-check-input" id="recordar" name="recordar" type="checkbox" />
                        <label class="form-check-label" for="recordar">Recuérdeme durante 10 días</label>
                    </div>
                    <div class="text-end">
                        <button id="recuperacion" name="recuperacion" type="button" class="btn btn-link" data-bs-toggle="modal" data-bs-target="#modalRecuperacion">¿Olvidó su contraseña?</button>
                    </div>
                </form>
                <p class="text-center mb-0 mt-3">¿No tiene cuenta?
                    <button type="button" class="btn btn-link p-0 align-baseline" data-bs-toggle="modal" data-bs-target="#modalRegistro">Regístrese</button>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormLoginCancelar">Cerrar</button>
                <button type="submit" form="loginForm" class="btn btn-primary" id="botFormLoginAceptar">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRecuperacion" tabindex="-1" aria-labelledby="recuperacionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="recuperacionModalLabel">Recuperación de contraseña</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="recuperacionForm" novalidate>
                    <p>Introduzca su correo electrónico y le enviaremos un código de recuperación.</p>
                    <div class="form-floating">
                        <input class="form-control" id="email" type="email" autocomplete="email" placeholder="Correo electrónico" />
                        <label for="email">Correo electrónico:</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormRecuperacionCancelar">Cerrar</button>
                <button type="submit" form="recuperacionForm" class="btn btn-primary" id="botFormRecuperacionAceptar">Enviar código</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="registroModalLabel">Crear una cuenta</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="registroForm" novalidate>
                    <div class="form-floating mb-2">
                        <input class="form-control" id="regNombre" type="text" maxlength="20" autocomplete="given-name" placeholder="Nombre" />
                        <label for="regNombre">Nombre:</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" id="regApellido1" type="text" maxlength="20" autocomplete="family-name" placeholder="Primer apellido" />
                        <label for="regApellido1">Primer apellido (opcional):</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" id="regApellido2" type="text" maxlength="20" autocomplete="off" placeholder="Segundo apellido" />
                        <label for="regApellido2">Segundo apellido (opcional):</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" id="regUsername" type="text" maxlength="20" autocomplete="username" placeholder="Usuario" />
                        <label for="regUsername">Usuario:</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" id="regEmail" type="email" maxlength="100" autocomplete="email" placeholder="Correo electrónico" />
                        <label for="regEmail">Correo electrónico:</label>
                    </div>
                    <div class="form-floating mb-2">
                        <input class="form-control" id="regPassword1" type="password" autocomplete="new-password" placeholder="Contraseña" />
                        <label for="regPassword1">Contraseña:</label>
                    </div>
                    <div class="form-floating">
                        <input class="form-control" id="regPassword2" type="password" autocomplete="new-password" placeholder="Repita la contraseña" />
                        <label for="regPassword2">Repita la contraseña:</label>
                    </div>
                    <div class="form-text">Al menos ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.</div>
                    <div class="visually-hidden" aria-hidden="true">
                        <input id="campoTrampa" type="text" tabindex="-1" autocomplete="off" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormRegistroCancelar">Cerrar</button>
                <button type="submit" form="registroForm" class="btn btn-primary" id="botFormRegistroAceptar">Crear cuenta</button>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="index.php">Bitácora</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Mostrar u ocultar el menú">
            Menú
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul id="menuSuperior" class="navbar-nav ms-auto py-4 py-lg-0">
            </ul>
        </div>
    </div>
</nav>

<header class="masthead" style="background-image: url('assets/img/fondo.jpg')">
    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div id="tituloPost" class="site-heading">
                    <h1><?= htmlspecialchars($tituloCabecera ?? 'Bitácora', ENT_QUOTES, 'UTF-8') ?></h1>
                    <span class="subheading"><?= htmlspecialchars($subtituloCabecera ?? 'Cuaderno de a bordo para curiosos.', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    $(function() {
        const modalLogin = document.getElementById('modalLogin');
        const modalRecuperacion = document.getElementById('modalRecuperacion');

        $('#loginForm').on('submit', function(evento) {
            evento.preventDefault();

            const boton = $('#botFormLoginAceptar').prop('disabled', true);
            $('#username, #contraseña').removeClass('is-invalid');

            $.ajax({
                method: "POST",
                url: "controladores/controladorUsuario.php",
                data: {
                    'username': $('#username').val(),
                    'contraseña': $('#contraseña').val(),
                    'recordar': $('#recordar').is(':checked'),
                    'orden': 'validar'
                }
            }).done(function(respuesta) {
                window.location.href = respuesta.destinoSalto;
            }).fail(function(xhr) {
                if (xhr.status === 401) {
                    $('#username, #contraseña').addClass('is-invalid');
                } else {
                    mostrarAviso('error', mensajeError(xhr));
                }
                boton.prop('disabled', false);
            });
        });

        $('#recuperacionForm').on('submit', function(evento) {
            evento.preventDefault();

            const boton = $('#botFormRecuperacionAceptar').prop('disabled', true);

            $.ajax({
                method: "POST",
                url: "controladores/controladorUsuario.php",
                data: {
                    'email': $('#email').val(),
                    'orden': 'recuperacion'
                }
            }).done(function(respuesta) {
                mostrarAviso('exito', respuesta.exito);
                bootstrap.Modal.getInstance(modalRecuperacion).hide();
            }).fail(function(xhr) {
                mostrarAviso('error', mensajeError(xhr));
            }).always(function() {
                boton.prop('disabled', false);
            });
        });

        modalLogin.addEventListener('shown.bs.modal', function() {
            $('#username').trigger('focus');
        });

        modalLogin.addEventListener('hidden.bs.modal', function() {
            $('#contraseña').val('');
            $('#username, #contraseña').removeClass('is-invalid');
            $('#botFormLoginAceptar').prop('disabled', false);
        });

        modalRecuperacion.addEventListener('shown.bs.modal', function() {
            $('#email').trigger('focus');
        });

        modalRecuperacion.addEventListener('hidden.bs.modal', function() {
            $('#email').val('');
        });

        const modalRegistro = document.getElementById('modalRegistro');

        if (modalRegistro !== null) {
            $('#registroForm').on('submit', function(evento) {
                evento.preventDefault();

                if ($('#regPassword1').val() !== $('#regPassword2').val()) {
                    mostrarAviso('error', 'Las contraseñas no coinciden.');
                    return;
                }

                const boton = $('#botFormRegistroAceptar').prop('disabled', true);

                $.ajax({
                    method: "POST",
                    url: "controladores/controladorUsuario.php",
                    data: {
                        'orden': 'registrar',
                        'username': $('#regUsername').val(),
                        'nombreUsuario': $('#regNombre').val(),
                        'apellido1': $('#regApellido1').val(),
                        'apellido2': $('#regApellido2').val(),
                        'email': $('#regEmail').val(),
                        'password1': $('#regPassword1').val(),
                        'password2': $('#regPassword2').val(),
                        'campoTrampa': $('#campoTrampa').val()
                    }
                }).done(function(respuesta) {
                    window.location.href = respuesta.destinoSalto;
                }).fail(function(xhr) {
                    mostrarAviso('error', mensajeError(xhr));
                    boton.prop('disabled', false);
                });
            });

            modalRegistro.addEventListener('shown.bs.modal', function() {
                $('#regNombre').trigger('focus');
            });

            modalRegistro.addEventListener('hidden.bs.modal', function() {
                $('#regPassword1, #regPassword2').val('');
                $('#botFormRegistroAceptar').prop('disabled', false);
            });
        }

        $.ajax({
            method: "POST",
            url: "controladores/controladorUsuario.php",
            data: {
                'orden': 'revisarCookies'
            }
        }).always(function() {
            rehacerMenu();
            $(document).trigger('sesionRevisada');
        });
    });
</script>