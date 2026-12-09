function escaparHtml(texto) {
  return $("<div>")
    .text(texto ?? "")
    .html();
}

function mensajeError(xhr) {
  return xhr.responseJSON && xhr.responseJSON.error
    ? xhr.responseJSON.error
    : "No se pudo completar la operación. Inténtelo de nuevo más tarde.";
}

function mostrarAviso(tipo, mensaje) {
  const toast = $("#avisoToast");

  toast
    .removeClass("text-bg-success text-bg-danger")
    .addClass(tipo === "exito" ? "text-bg-success" : "text-bg-danger");
  $("#avisoTexto").text(mensaje);

  bootstrap.Toast.getOrCreateInstance(toast[0], { delay: 5000 }).show();
}

let tituloPortada = "";

$(function () {
  tituloPortada = $("#tituloPost").html() ?? "";
});

function restaurarTitulo() {
  $("#tituloPost").html(tituloPortada);
}

function botonVolver() {
  return $('<div class="d-flex justify-content-end mb-4">').append(
    $(
      '<button type="button" class="btn btn-primary text-uppercase volverListado">',
    ).text("← Volver al listado"),
  );
}

function vistaPreviaPost(post) {
  return (
    '<div class="post-preview"><a href="#" class="mostrarPost" data-id="' +
    parseInt(post.idPost, 10) +
    '"><h2 class="post-title">' +
    escaparHtml(post.titulo) +
    '</h2><h3 class="post-subtitle">' +
    escaparHtml(post.subtitulo) +
    '</h3></a><p class="post-meta">Creado por <i>' +
    escaparHtml(post.nombreCompleto) +
    "</i> el " +
    escaparHtml(post.fechaCreacion) +
    '</p></div><hr class="my-4" />'
  );
}

function mostrarCategoria(idCat, nombre) {
  restaurarTitulo();

  $("#listaPosts")
    .empty()
    .append($('<h2 class="mb-4">').text("Artículos de la categoría " + nombre));

  $("#listaPosts")[0].scrollIntoView({ behavior: "smooth" });

  $.ajax({
    method: "POST",
    url: "controladores/controladorPosts.php",
    data: {
      orden: "listarCategoria",
      idCategoria: idCat,
    },
  })
    .done(function (respuesta) {
      if (respuesta.length === 0) {
        $("#listaPosts").append(
          $('<p class="text-muted">').text(
            "Todavía no hay artículos en esta categoría.",
          ),
        );
      }

      for (const post of respuesta) {
        $("#listaPosts").append(vistaPreviaPost(post));
      }

      $("#listaPosts").append(botonVolver());
    })
    .fail(function (xhr) {
      mostrarAviso("error", mensajeError(xhr));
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
        const conHijos = boton.hijos;

        codigo =
          '<li class="nav-item' +
          (conHijos ? " dropdown" : "") +
          '"><a id="' +
          boton.id +
          '" class="nav-link' +
          (conHijos ? " dropdown-toggle" : "") +
          ' px-lg-3 py-3 py-lg-4" href="' +
          (conHijos ? "#" : boton.enlace) +
          '"' +
          (conHijos
            ? ' role="button" data-bs-toggle="dropdown" aria-expanded="false"'
            : "") +
          ">" +
          escaparHtml(boton.texto) +
          "</a>";

        if (conHijos) {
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
    method: "POST",
    url: "controladores/controladorUsuario.php",
    data: {
      orden: "desconectar",
    },
  }).done(function () {
    if ($("[data-requiere-sesion]").length > 0) {
      window.location.href = "index.php";
      return;
    }

    rehacerMenu();
  });
}

/*!
 * Comportamiento de la barra de navegación adaptado de Start Bootstrap - Clean Blog v6.0.9
 * (https://startbootstrap.com/theme/clean-blog)
 * Copyright 2013-2023 Start Bootstrap
 * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-clean-blog/blob/master/LICENSE)
 */
window.addEventListener("DOMContentLoaded", () => {
  const mainNav = document.getElementById("mainNav");

  if (mainNav === null) {
    return;
  }

  let scrollPos = 0;
  const headerHeight = mainNav.clientHeight;

  window.addEventListener("scroll", function () {
    const currentTop = document.body.getBoundingClientRect().top * -1;

    if (currentTop < scrollPos) {
      if (currentTop > 0 && mainNav.classList.contains("is-fixed")) {
        mainNav.classList.add("is-visible");
      } else {
        mainNav.classList.remove("is-visible", "is-fixed");
      }
    } else {
      mainNav.classList.remove("is-visible");

      if (
        currentTop > headerHeight &&
        !mainNav.classList.contains("is-fixed")
      ) {
        mainNav.classList.add("is-fixed");
      }
    }

    scrollPos = currentTop;
  });
});
