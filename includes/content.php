<style>
.mostrarPost {
    cursor: pointer;
}
.mostrarPost:hover {
    color:blue;
    text-decoration: underline;
}
</style>

<!-- Main Content-->
<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div id="listaPosts" class="col-md-10 col-lg-8 col-xl-7">
        </div>
    </div>
</div>

<script>

$(document).ready(function(){

    // 1. Llamamos a repaginar para colocar los primeros cinco posts
    repaginar(1,5);

    // 2. Funcionalidad del click en cada post, para mostrar cada uno
    $('#listaPosts').on('click', '.mostrarPost', function(){

        let id = $(this).data('id');

        $.ajax({
            method: "POST",
            url: "controladores/controladorPosts.php",
            data: {
                'orden': 'buscarPost',
                'idPost': id
            }
        }).done(function(respuesta){
            respuesta=JSON.parse(respuesta);
            $('#listaPosts').text('');

            let codigo = '<div class="post-heading">';
            codigo += '<h1>'+respuesta.titulo+'</h1>';
            codigo += '<h2 class="sub-heading">'+respuesta.subtitulo+'</h2>';
            codigo += '<p>'+respuesta.texto+'</p>';
            codigo += '<p class="meta"> Creado por <b>'+post.nombreCompleto+'</b> el '+post.fechaCreacion+' </p>';
            codigo += '</div>';

            $('#tituloPost').html(codigo);
            
            let boton = '<div onClick= "repaginar(1,5)" class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Otros Posts →</a></div>';

            $('#listaPosts').append(boton);
            
        }); // Fin ajax

    }); // Fin click mostrarPost

}); // Fin document.ready

    // Función para rehacer los posts en cada paginación
    function repaginar(numeroBloque, tamanoBloque){

        $('#listaPosts').empty();

        $.ajax({
            method: "POST",
            url: "controladores/controladorPosts.php",
            data: {
                'orden': 'listarBloque',
                'numeroBloque': numeroBloque,
                'tamanoBloque': tamanoBloque
            }
        }).done(function(respuesta){
            respuesta=JSON.parse(respuesta);
            const parametros = respuesta.pop(); // Devuelve y elimina del array el último elemento (los parámetros auxiliares)
            parametros.numeroBloque = parseInt(parametros.numeroBloque); // Lo transforma a numero entero

            for(post of respuesta){
                    let codigo = '<div class="post-preview"> <div data-id="'+post.idPost+'" class="mostrarPost"> <h2 class="post-title">'+post.titulo+'</h2> <h3 class="post-subtitle">'+post.subtitulo+'</h3> </div> <p class="post-meta"> Creado por <i>'+post.nombreCompleto+'</i> el '+post.fechaCreacion+' </p> </div> <hr class="my-4" />';

                    $('#listaPosts').append(codigo);
                }

                // Creamos el paginador.
                // Si tenemos 7 o menos bloques, los creamos sin más. Si tenemos más bloques, tenemos que reducir el paginador para que se muestren menos.
                if(parametros.numeroBloque <= 4){
                    let paginador = '<div class="d-flex justify-content-end mb-4">';

                    for(let n=1; n <= 5; n++){

                        if(n==parametros.numeroBloque){
                            paginador += '<span class="btn btn-secondary text-uppercase mx-1">'+n+'</span>';
                        }else{
                            paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+n+', '+ parametros.tamanoBloque +')">'+n+'</span>';
                        }

                    }
                    if(parametros.totalBloques >= 5){
                        paginador += '<span class="btn btn-primary mx-1" onClick="repaginar('+ parametros.totalBloques+', '+ parametros.tamanoBloque +')">&#9655</span>';
                    }
                    paginador += '</div>';

                    $('#listaPosts').append(paginador);
                }else{
                    let paginador = '<div class="d-flex justify-content-end mb-4">';
                    paginador += '<span class="btn btn-primary mx-1" onClick="repaginar(1, '+ parametros.tamanoBloque +')">&#9665;</span>';
                    paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+(parametros.numeroBloque-3)+', '+ parametros.tamanoBloque +')">'+(parametros.numeroBloque-3)+'</span>';
                    paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+(parametros.numeroBloque-2)+', '+ parametros.tamanoBloque +')">'+(parametros.numeroBloque-2)+'</span>';
                    paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+(parametros.numeroBloque-1)+', '+ parametros.tamanoBloque +')">'+(parametros.numeroBloque-1)+'</span>';
                    paginador += '<span class="paginador btn btn-secondary text-uppercase mx-1">'+(parametros.numeroBloque)+'</span>';
                    if((parametros.numeroBloque+1) <= parametros.totalBloques){
                        paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+(parametros.numeroBloque+1)+', '+ parametros.tamanoBloque +')">'+(parametros.numeroBloque+1)+'</span>';
                    }
                    if((parametros.numeroBloque+2) <= parametros.totalBloques){
                        paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+(parametros.numeroBloque+2)+', '+ parametros.tamanoBloque +')">'+(parametros.numeroBloque+2)+'</span>';
                    }       
                    if((parametros.numeroBloque+3) <= parametros.totalBloques){
                        paginador += '<span class="paginador btn btn-primary text-uppercase mx-1" onClick="repaginar('+(parametros.numeroBloque+3)+', '+ parametros.tamanoBloque +')">'+(parametros.numeroBloque+3)+'</span>';
                    }
                    paginador += '</div>';

                    $('#listaPosts').append(paginador);
                }

        }); // Fin ajax

    } // Fin repaginar()
    

// Esto está ya anticuado, al haber creado la paginación de posts
// Listamos los 10 ultimos posts, los mas nuevos, que son los que iran en el cuerpo
function listar10Posts(){

    $('#listaPosts').text('');
    $('#tituloPost').html('<h1>Pedazo Blog</h1>')

    $.ajax({
            method: "POST",
            url: "controladores/controladorPosts.php",
            data: {
                'orden': 'listar10Ultimos'
            }
        }).done(function(respuesta){
            respuesta=JSON.parse(respuesta);
            for(post of respuesta){
                
                let codigo = '<div class="post-preview"> <div data-id="'+post.idPost+'" class="mostrarPost"> <h2 class="post-title">'+post.titulo+'</h2> <h3 class="post-subtitle">'+post.subtitulo+'</h3> </div> <p class="post-meta"> Creado por <a href="#!">'+post.nombreCompleto+'</a> el '+post.fechaCreacion+' </p> </div> <hr class="my-4" />';

                $('#listaPosts').append(codigo);
            }
            let codigoBoton = '<div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Posts antiguos →</a></div>';

            $('#listaPosts').append(codigoBoton);

        }); // Fin ajax
} // Fin listar10Posts()

</script>