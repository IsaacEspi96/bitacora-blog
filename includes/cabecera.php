<style>
    @media (min-width: 992px) {
        .navbar .dropdown:hover .dropdown-menu {
            display: block;
            margin-top: 0;
        }
    }
</style>

<!-- Modal de ingresar usuario-->

<div class="modal fade" id="modalLogin" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="loginModalLabel">Acceso de usuarios</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                <form id="loginForm">
                    <div class="form-floating">
                        <input class="form-control" id="username" type="text" autocomplete="username" placeholder="Ingrese su nombre de usuario..." data-sb-validations="required" />
                        <label for="username">Nombre:</label>
                        <div class="invalid-feedback" data-sb-feedback="name:required">Nombre de usuario incorrecto.</div>
                    </div>
                    <div class="form-floating">
                        <input class="form-control" id="contraseña" type="password" autocomplete="current-password" placeholder="Ingrese su contraseña..." data-sb-validations="required" />
                        <label for="contraseña">Contraseña:</label>
                        <div class="invalid-feedback" data-sb-feedback="name:required">Contraseña incorrecta.</div>
                    </div>
                    <div class="form-check mt-4">
                        <input class="form-check-input" id="recordar" name="recordar" type="checkbox" />
                        <label for="recordar">Recuérdeme durante 10 días</label>
                    </div>
                    <div class="text-end">
                        <button id="recuperacion" name="recuperacion" type="button" class="btn btn-link" data-bs-toggle="modal" data-bs-target="#modalRecuperacion">¿Olvidó su contraseña?</button>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormLoginCancelar">Cerrar</button>
                <button type="button" class="btn btn-primary" id="botFormLoginAceptar">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de recuperación de contraseña -->
<div class="modal fade" id="modalRecuperacion" tabindex="-1" aria-labelledby="recuperacionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="recuperacionModalLabel">Recuperación de Contraseña</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                <form id="recuperacionForm">
                    <div>
                        Introduzca su correo electrónico y le enviaremos un código de recuperación.
                    </div>
                    <div class="form-floating">
                        <input class="form-control" id="email" type="email" placeholder="Escriba su correo electrónico..." data-sb-validations="required" />
                        <label for="email">Correo Electrónico:</label>
                        <div class="invalid-feedback" data-sb-feedback="name:required">Es necesario un correo electrónico.</div>
                    </div>
                </form>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormRecuperacionCancelar">Cerrar</button>
                <button type="button" class="btn btn-primary" id="botFormRecuperacionAceptar">Enviar código</button>
            </div>
        </div>
    </div>
</div>

<!-- Navigation-->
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

<!-- Page Header-->
<header class="masthead" style="background-image: url('assets/img/home-bg.jpg')">
    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div id="tituloPost" class="site-heading">
                    <h1>Bitácora</h1>
                    <span class="subheading">Notas sobre desarrollo web</span>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    $(document).ready(function() {

        function mensajeError(xhr) {
            return (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'No se pudo completar la operación. Inténtelo de nuevo más tarde.';
        }

        $('#botFormLoginAceptar').click(function(event) {
            event.preventDefault();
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
                    $('#username').addClass('is-invalid');
                    $('#contraseña').addClass('is-invalid');
                } else {
                    alert(mensajeError(xhr));
                }
            });
        });

        $.ajax({
            method: "POST",
            url: "controladores/controladorUsuario.php",
            data: {
                'orden': 'revisarCookies'
            }
        }).always(function() {
            rehacerMenu();
        });

        $('#botFormRecuperacionAceptar').click(function(event) {
            event.preventDefault();

            $.ajax({
                method: "POST",
                url: "controladores/controladorUsuario.php",
                data: {
                    'email': $('#email').val(),
                    'orden': 'recuperacion'
                }
            }).done(function(respuesta) {
                alert(respuesta.exito);
                bootstrap.Modal.getInstance(document.getElementById('modalRecuperacion')).hide();
            }).fail(function(xhr) {
                alert(mensajeError(xhr));
            });
        });

    });
</script>