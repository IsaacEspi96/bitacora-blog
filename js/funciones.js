function mostrarCategoria(idCat, nombre){
    // Vaciamos todos los posts del contenido que ya hubiera
        $('#listaPosts').text('');
        let encabezado = '<h1 class="mb-5">Artículos de la categoría '+nombre+'</h1>';
        $('#listaPosts').html(encabezado);

    //Solicitamos al controlador los posts de una categoría
        $.ajax({
            method: "POST",
            url: "controladores/controladorPosts.php",
            data: {
                'orden': 'listarCategoria',
                'idCategoria': idCat
            }
        }).done(function(respuesta){
            console.log(respuesta);
            respuesta=JSON.parse(respuesta);

            if(respuesta.length==0){
                $('#listaPosts').append('<p>No hay posts de la categoría '+nombre+'</p>');
            }

            for(post of respuesta){
                
                let codigo = '<div class="post-preview"> <div data-id="'+post.idPost+'" class="mostrarPost"> <h2 class="post-title">'+post.titulo+'</h2> <h3 class="post-subtitle">'+post.subtitulo+'</h3> </div> <p class="post-meta"> Creado por <a href="#!">'+post.nombreCompleto+'</a> el '+post.fechaCreacion+' </p> </div> <hr class="my-4" />';

                $('#listaPosts').append(codigo);
            }
            
            let codigoBoton = '<div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Posts antiguos →</a></div>';

            $('#listaPosts').append(codigoBoton);


        }); // Fin ajax

} // Fin mostrarCategoria()

function rehacerMenu(){
    $.ajax({
            method: "POST",
            url: "controladores/controladorMenu.php",
            data: {
                'orden': 'generaMenu'
            }
        }).done(function(respuesta){
            //console.log(respuesta);
            respuesta = JSON.parse(respuesta);

            $('#menuSuperior').text('');
            // Añadimos todos los botones al menu superior

            // Recorremos todos los botones para crearlos
            for(let boton of respuesta){
                
                // Si son botones de un submenú, nos lo saltamos
                if(boton.madre){
                    continue;
                }

                // Construimos el código html de cada botón. Vamos insertando los estilos que sólo llevan aquellos que tiene submenús
                let codigo = '<li class="nav-item';
                if(boton.hijos){ codigo+=' dropdown'};
                codigo +='"><a id="'+boton.id+'" class="nav-link ';
                if(boton.hijos){ codigo+=' dropdown-toggle '};
                codigo+='px-lg-3 py-3 py-lg-4" href="'+boton.enlace+'">'+boton.texto+'</a>';
                if(boton.hijos){codigo += '<ul id="subMenu'+boton.id+'" class="dropdown-menu"></ul>'};
                codigo+='</li>';

                if(boton.id == 'botIngresar'){
                    codigo = '<li id="'+boton.id+'" class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="'+boton.enlace+'" data-bs-toggle="modal" data-bs-target="#modalLogin">'+boton.texto+'</a></li>';
                } // Fin if

                $('#menuSuperior').append(codigo);

                $('#botCerrarSesion').click(function()
                {//Añadimos listener para cerrar sesion
                    event.preventDefault()
                    desconectarUsuario()
                }) // Fin click boton cerrar sesion

            } //fin for que recorre json
            
            // Creamos los submenus
            for(let boton of respuesta){
                if(!(boton.madre)){
                    continue;
                }

                let codigo = '';
                if(boton.idCat){
                    // Si el boton tiene la propiedad idCat, osea si es submenú del menú Categorías
                    codigo = '<li><a class="dropdown-item" idCat="'+boton.idCat+'"href="'+boton.enlace+'">'+boton.texto+'</a></li>';
                }else{
                    codigo = '<li><a class="dropdown-item" href="'+boton.enlace+'">'+boton.texto+'</a></li>';
                }
                
                $('#subMenu'+boton.madre).append(codigo);

            } // Fin for

            // Le damos funcionalidad a los submenus de Categorías. En jQuery el QuerySelectAll es así:
            $('[idCat]').click(function(event){
                event.preventDefault();
                let idCat = $(this).attr('idCat');
                let nombreCat = event.target.innerHTML;
                mostrarCategoria(idCat, nombreCat);        // Función js de content
            }); // Fin click submenús de Categorías

        }); // Fin done
} // Fin rehacerMenu()

function desconectarUsuario(){
    $.ajax({//Pedimos al controlador que desconecte al usuario
        method: "POST",
        url: "controladores/controladorUsuario.php",
        data: {
            'orden': 'desconectar'
        }
    }).done(function(resp){
    rehacerMenu();
    })
} // Fin desconectarUsuario()