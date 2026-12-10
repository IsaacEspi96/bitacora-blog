<style>
    .articulo img,
    .articulo iframe {
        max-width: 100%;
        height: auto;
    }

    .articulo .ql-align-center {
        text-align: center;
    }

    .articulo .ql-align-right {
        text-align: right;
    }

    .articulo .ql-align-justify {
        text-align: justify;
    }

    .articulo .ql-size-small {
        font-size: 0.75em;
    }

    .articulo .ql-size-large {
        font-size: 1.5em;
    }

    .articulo .ql-size-huge {
        font-size: 2.5em;
    }
</style>

<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div id="listaPosts" class="col-md-10 col-lg-8 col-xl-7" aria-live="polite">
        </div>
    </div>
</div>

<script>
    $(function() {
        const tamanoBloque = 5;
        let bloqueActual = 1;

        function elementoPagina(bloque, texto, etiqueta, activo, desactivado) {
            const boton = $('<button type="button" class="page-link">')
                .text(texto)
                .attr({
                    'aria-label': etiqueta,
                    'data-bloque': bloque
                })
                .prop('disabled', desactivado);

            const item = $('<li class="page-item">').append(boton);

            if (activo) {
                item.addClass('active').attr('aria-current', 'page');
            }

            if (desactivado) {
                item.addClass('disabled');
            }

            return item;
        }

        function paginadorPosts(actual, total) {
            if (total <= 1) {
                return $();
            }

            const hasta = Math.min(total, Math.max(1, actual - 2) + 4);
            const desde = Math.max(1, hasta - 4);
            const lista = $('<ul class="pagination justify-content-end mb-0">');

            lista.append(elementoPagina(1, '«', 'Primera página', false, actual === 1));

            for (let n = desde; n <= hasta; n++) {
                lista.append(elementoPagina(n, n, 'Página ' + n, n === actual, false));
            }

            lista.append(elementoPagina(total, '»', 'Última página', false, actual === total));

            return $('<nav class="mb-4" aria-label="Paginación de artículos">').append(lista);
        }

        function repaginar(numeroBloque, desplazar) {
            $.ajax({
                method: "POST",
                url: "controladores/controladorPosts.php",
                data: {
                    'orden': 'listarBloque',
                    'numeroBloque': numeroBloque,
                    'tamanoBloque': tamanoBloque
                }
            }).done(function(respuesta) {
                bloqueActual = parseInt(respuesta.numeroBloque, 10) || 1;
                const totalBloques = parseInt(respuesta.totalBloques, 10) || 1;
                const lista = $('#listaPosts').empty();

                restaurarTitulo();

                if (respuesta.posts.length === 0) {
                    lista.append($('<p class="text-muted">').text('Todavía no hay artículos publicados.'));
                    return;
                }

                for (const post of respuesta.posts) {
                    lista.append(vistaPreviaPost(post));
                }

                lista.append(paginadorPosts(bloqueActual, totalBloques));

                if (desplazar) {
                    lista[0].scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }).fail(function(xhr) {
                mostrarAviso('error', mensajeError(xhr));
            });
        }

        function mostrarPost(idPost) {
            $.ajax({
                method: "POST",
                url: "controladores/controladorPosts.php",
                data: {
                    'orden': 'buscarPost',
                    'idPost': idPost
                }
            }).done(function(post) {
                const cabecera = $('<div class="post-heading">');
                cabecera.append($('<h1>').text(post.titulo));
                cabecera.append($('<h2 class="subheading">').text(post.subtitulo));
                cabecera.append(
                    $('<span class="meta">')
                    .append($('<img class="avatar-autor" alt="" width="32" height="32">').attr('src', post.avatarUrl))
                    .append(document.createTextNode(' Creado por ' + post.nombreCompleto + ' el ' + post.fechaCreacion))
                );
                $('#tituloPost').empty().append(cabecera);

                $('#listaPosts').empty()
                    .append($('<article class="articulo mb-5">').html(DOMPurify.sanitize(post.texto)))
                    .append(botonVolver());

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }).fail(function(xhr) {
                mostrarAviso('error', mensajeError(xhr));
            });
        }

        $('#listaPosts').on('click', '.mostrarPost', function(evento) {
            evento.preventDefault();
            mostrarPost($(this).data('id'));
        });

        $('#listaPosts').on('click', '[data-bloque]', function() {
            repaginar(parseInt($(this).attr('data-bloque'), 10), true);
        });

        $('#listaPosts').on('click', '.volverListado', function() {
            repaginar(bloqueActual, true);
        });

        repaginar(1, false);
    });
</script>