function escaparHtml(texto) {
  return $("<div>")
    .text(texto ?? "")
    .html();
}

function vistaPreviaPost(post) {
  return (
    '<div class="post-preview"><div data-id="' +
    parseInt(post.idPost, 10) +
    '" class="mostrarPost"><h2 class="post-title">' +
    escaparHtml(post.titulo) +
    '</h2><h3 class="post-subtitle">' +
    escaparHtml(post.subtitulo) +
    '</h3></div><p class="post-meta">Creado por <i>' +
    escaparHtml(post.nombreCompleto) +
    "</i> el " +
    escaparHtml(post.fechaCreacion) +
    '</p></div><hr class="my-4" />'
  );
}

function mostrarCategoria(idCat, nombre) {
  $("#listaPosts")
    .empty()
    .append($('<h1 class="mb-5">').text("Artículos de la categoría " + nombre));

  $.ajax({
    method: "POST",
    url: "controladores/controladorPosts.php",
    data: {
      orden: "listarCategoria",
      idCategoria: idCat,
    },
  }).done(function (respuesta) {
    if (respuesta.length === 0) {
      $("#listaPosts").append(
        $("<p>").text("No hay posts de la categoría " + nombre),
      );
    }

    for (const post of respuesta) {
      $("#listaPosts").append(vistaPreviaPost(post));
    }

    $("#listaPosts").append(
      '<div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Posts antiguos →</a></div>',
    );
  });
}

function rehacerMenu() {
  $.ajax({
    method: "POST",
    url: "controladores/controladorMenu.php",
    data: {
      orden: "generaMenu",
    },
  }).done(function (respuesta) {
    $("#menuSuperior").empty();

    for (const boton of respuesta) {
      if (boton.madre) {
        continue;
      }

      let codigo = "";

      if (boton.id === "botIngresar") {
        codigo =
          '<li id="botIngresar" class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="' +
          boton.enlace +
          '" data-bs-toggle="modal" data-bs-target="#modalLogin">' +
          escaparHtml(boton.texto) +
          "</a></li>";
      } else {
        codigo =
          '<li class="nav-item' +
          (boton.hijos ? " dropdown" : "") +
          '"><a id="' +
          boton.id +
          '" class="nav-link' +
          (boton.hijos ? " dropdown-toggle" : "") +
          ' px-lg-3 py-3 py-lg-4" href="' +
          boton.enlace +
          '">' +
          escaparHtml(boton.texto) +
          "</a>";

        if (boton.hijos) {
          codigo +=
            '<ul id="subMenu' + boton.id + '" class="dropdown-menu"></ul>';
        }

        codigo += "</li>";
      }

      $("#menuSuperior").append(codigo);
    }

    for (const boton of respuesta) {
      if (!boton.madre) {
        continue;
      }

      const idCat = boton.idCat
        ? ' data-idcat="' + parseInt(boton.idCat, 10) + '"'
        : "";

      $("#subMenu" + boton.madre).append(
        '<li><a class="dropdown-item"' +
          idCat +
          ' href="' +
          boton.enlace +
          '">' +
          escaparHtml(boton.texto) +
          "</a></li>",
      );
    }

    $("#botCerrarSesion").click(function (evento) {
      evento.preventDefault();
      desconectarUsuario();
    });

    $("[data-idcat]").click(function (evento) {
      evento.preventDefault();
      mostrarCategoria($(this).data("idcat"), $(this).text());
    });
  });
}

function desconectarUsuario() {
  $.ajax({
    //Pedimos al controlador que desconecte al usuario
    method: "POST",
    url: "controladores/controladorUsuario.php",
    data: {
      orden: "desconectar",
    },
  }).done(function (resp) {
    rehacerMenu();
  });
} // Fin desconectarUsuario()
