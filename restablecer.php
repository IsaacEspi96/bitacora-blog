<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Modulo2/blog/clases/claseCodigoRecuperacion.php';

// Buscamos el código recibido

// Obtenemos el idUsuario correspondiente

// Presentamos el formulario

// Cambiamos la password

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecimiento de Contraseña</title>
    <script src="js/jquery-4.0.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <div id="contenedor" class="d-flex justify-content-center align-items-center min-vh-100">
        <form id="cambioPassword" class="border rounded p-5 shadow" style="width: 500px;">
            <h3 class="text-center mb-4" id="titulo"></h3>
            <div id="mensaje" class="text-danger mb-3"></div>
            <label for="password1" class="form-label">Introduzca su nueva contraseña</label>
            <input type="password" name="password1" id="password1" class="mb-3 form-control"/>
            <label for="password2" class="form-label">Repita su nueva contraseña</label>
            <input type="password" name="password2" id="password2" class="mb-3 form-control"/>
            <input type="hidden" name="idUsuario" id="idUsuario" />
            <input type="hidden" name="orden" value="editarPassword"/>
            <button type="button" id="botonAceptar" class="btn btn-primary w-50 mx-auto d-block" disabled>Cambiar contraseña</button>
        </form>
    </div>

</body>

<script>
    let idCodigo = '';

    // 1. Cogemos el código que ha llegado por el método GET en la url, con los métodos de JavaScript.
    const parametros = new URLSearchParams(window.location.search);
    const codigo = parametros.get('codigo');

    // 2. Comprobamos que el código sea válido.
    // Si lo es, devolvemos su idUsuario.
    $.ajax({
        method: "POST",
        url: "controladores/controladorUsuario.php",
        data: {
            'codigo': codigo,
            'orden': 'comprobarCodigo'
        }
    }).done(function(respuesta){
        respuesta = JSON.parse(respuesta);
        if(respuesta.error){
            $('#cambioPassword').html(respuesta.error);
        }else if(respuesta.fracaso){
            $('#cambioPassword').html(respuesta.fracaso);
        }else{
            $('#titulo').html('Esciba una nueva contraseña para el usuario '+respuesta[0]['username'])
            $('#idUsuario').val(respuesta[0]['idUsuario']);
            idCodigo = respuesta[0]['idCodigo'];
        }
    }); // Fin función ajax

    // 3. Comprobamos que la contraseña sea válida.
    $('#password1').on('input', function(){
        const password = $(this).val();
        const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{4,}$/;

        if(regex.test(password)){
            $('#mensaje').html('');
            $('button').prop('disabled', false);
        }else{
            $('#mensaje').html('La contraseña debe tener minúsculas y mayúsculas, al menos cuatro caracteres, contener al menos un número y un caracter especial y no tener espacios');
        }
    });

    // 4. Comprobamos que la segunda contraseña sea igual que la primera.
    $('#password2').on('input', function(){

        if($('#password1').val() !== $('#password2').val()){
            $('#mensaje').html('Las contraseñas no coinciden.');
        }else{
            $('#mensaje').html('');
            $('button').prop('disabled', false);
        }
    });

    // 5. Cambiamos la contraseña del usuario, si ambas comprobaciones no dan error
    $('#botonAceptar').on('click', function(event){
        event.preventDefault();

        $.ajax({
            method: "POST",
            url: "controladores/controladorUsuario.php",
            data: $('#cambioPassword').serialize(),
        }).done(function(respuesta){
            respuesta = JSON.parse(respuesta);
            if(respuesta.error){ 
                console.log(respuesta.error);
            }else{

                // Eliminamos el código
                $.ajax({
                    method: "POST",
                    url: "controladores/controladorUsuario.php",
                    data: {
                        'idCodigo' : idCodigo,
                        'orden': 'eliminarCodigo'
                    },
                }).done(function(respuesta){
                    respuesta = JSON.parse(respuesta);
                    if(respuesta.error){ 
                        console.log(respuesta.error);
                    }
                }) // Fin función ajax

                // Redirigimos al usuario al blog
                window.location.href = '/Modulo2/blog/index.php';
            }
        }) // Fin función ajax
    });
    
</script>

</html>