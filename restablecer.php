<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecimiento de contraseña - Bitácora</title>
    <link rel="icon" type="image/png" href="assets/favicon.png">
    <script src="js/jquery-4.0.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div id="contenedor" class="d-flex justify-content-center align-items-center min-vh-100">
        <form id="cambioPassword" class="border rounded p-5 shadow" style="width: 500px;">
            <h3 class="text-center mb-4" id="titulo"></h3>
            <div id="mensaje" class="text-danger mb-3"></div>
            <label for="password1" class="form-label">Introduzca su nueva contraseña</label>
            <input type="password" id="password1" class="mb-3 form-control" autocomplete="new-password" />
            <label for="password2" class="form-label">Repita su nueva contraseña</label>
            <input type="password" id="password2" class="mb-3 form-control" autocomplete="new-password" />
            <button type="button" id="botonAceptar" class="btn btn-primary w-50 mx-auto d-block" disabled>Cambiar contraseña</button>
        </form>
    </div>

    <script>
        const codigo = new URLSearchParams(window.location.search).get('codigo');
        const patronPassword = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,}$/;

        function mensajeError(xhr) {
            return (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'No se pudo completar la operación. Inténtelo de nuevo más tarde.';
        }

        $.ajax({
            method: "POST",
            url: "controladores/controladorUsuario.php",
            data: {
                'orden': 'comprobarCodigo',
                'codigo': codigo
            }
        }).done(function(respuesta) {
            $('#titulo').text('Escriba una nueva contraseña para el usuario ' + respuesta.username);
        }).fail(function(xhr) {
            $('#cambioPassword').text(mensajeError(xhr) + ' Por favor, solicite un nuevo código.');
        });

        function validarFormulario() {
            const password1 = $('#password1').val();
            const password2 = $('#password2').val();
            let mensaje = '';

            if (!patronPassword.test(password1)) {
                mensaje = 'La contraseña debe tener al menos ocho caracteres, con mayúsculas, minúsculas, un número y un carácter especial, y sin espacios.';
            } else if (password1 !== password2) {
                mensaje = 'Las contraseñas no coinciden.';
            }

            $('#mensaje').text(mensaje);
            $('#botonAceptar').prop('disabled', mensaje !== '');
        }

        $('#password1, #password2').on('input', validarFormulario);

        $('#botonAceptar').on('click', function(event) {
            event.preventDefault();

            $.ajax({
                method: "POST",
                url: "controladores/controladorUsuario.php",
                data: {
                    'orden': 'editarPassword',
                    'codigo': codigo,
                    'password1': $('#password1').val(),
                    'password2': $('#password2').val()
                }
            }).done(function() {
                window.location.href = 'index.php';
            }).fail(function(xhr) {
                $('#mensaje').text(mensajeError(xhr));
            });
        });
    </script>

</body>

</html>