function escaparHtml(texto) {
  return String(texto ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function mensajeError(xhr) {
  return xhr.responseJSON && xhr.responseJSON.error
    ? xhr.responseJSON.error
    : "No se pudo completar la operación. Inténtelo de nuevo más tarde.";
}

function muestraToast() {
  bootstrap.Toast.getOrCreateInstance(
    document.getElementById("liveToast"),
  ).show();
}

function mostrarAviso(tipo, mensaje) {
  const correcto = tipo === "exito";

  $("#toastTitulo").text(correcto ? "Correcto" : "Error");
  $("#toastMensaje").text(mensaje);
  $("#toastIcono").html(
    correcto
      ? '<i class="bi bi-hand-thumbs-up"></i>&nbsp; '
      : '<i class="bi bi-exclamation-triangle"></i>&nbsp; ',
  );
  $("#toastHeader")
    .toggleClass("bg-success", correcto)
    .toggleClass("bg-danger", !correcto);

  muestraToast();
}

$(document).ajaxError(function (evento, xhr) {
  if (xhr.status === 401) {
    window.location.href = "../index.php";
    return;
  }

  mostrarAviso("error", mensajeError(xhr));
});

$(document).on("click", "#botDesconectar", function () {
  $.ajax({
    method: "POST",
    url: "../controladores/controladorUsuario.php",
    data: {
      orden: "desconectar",
    },
  }).always(function () {
    window.location.href = "../index.php";
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const cuerpo = document.body;
  let puntoCorte = 992;
  let temporizador;

  function calcularPuntoCorte() {
    const marca = document.querySelector('[class*="sidebar-expand"]');

    if (!marca) {
      return;
    }

    const valor = Number(
      getComputedStyle(marca, "::before")
        .getPropertyValue("content")
        .replace(/[^\d.-]/g, ""),
    );

    if (valor > 0) {
      puntoCorte = valor;
    }
  }

  function esMovil() {
    return window.innerWidth <= puntoCorte;
  }

  function estaColapsada() {
    return cuerpo.classList.contains("sidebar-collapse");
  }

  function abrirBarra() {
    cuerpo.classList.remove("sidebar-collapse");

    if (esMovil()) {
      cuerpo.classList.add("sidebar-open");
    }
  }

  function cerrarBarra() {
    cuerpo.classList.remove("sidebar-open");
    cuerpo.classList.add("sidebar-collapse");
  }

  function ajustarBarraAlTamano() {
    if (esMovil()) {
      if (!cuerpo.classList.contains("sidebar-open")) {
        cerrarBarra();
      }
    } else if (
      !(cuerpo.classList.contains("sidebar-mini") && estaColapsada())
    ) {
      abrirBarra();
    }
  }

  if (document.querySelector(".app-sidebar")) {
    calcularPuntoCorte();
    ajustarBarraAlTamano();

    const fondo = document.createElement("div");
    fondo.className = "sidebar-overlay";
    document.querySelector(".app-wrapper")?.append(fondo);

    fondo.addEventListener("click", function (evento) {
      evento.preventDefault();
      cerrarBarra();
    });

    document
      .querySelectorAll('[data-lte-toggle="sidebar"]')
      .forEach(function (boton) {
        boton.addEventListener("click", function (evento) {
          evento.preventDefault();

          if (estaColapsada()) {
            abrirBarra();
          } else {
            cerrarBarra();
          }
        });
      });
  }

  window.addEventListener("resize", function () {
    clearTimeout(temporizador);
    cuerpo.classList.add("hold-transition");
    temporizador = setTimeout(function () {
      cuerpo.classList.remove("hold-transition");
    }, 200);

    if (document.querySelector(".app-sidebar")) {
      calcularPuntoCorte();
      ajustarBarraAlTamano();
    }
  });

  setTimeout(function () {
    cuerpo.classList.add("app-loaded");
  }, 400);

  document
    .querySelectorAll('[data-lte-toggle="fullscreen"]')
    .forEach(function (boton) {
      boton.addEventListener("click", function (evento) {
        evento.preventDefault();

        if (!document.fullscreenEnabled) {
          return;
        }

        if (document.fullscreenElement) {
          document.exitFullscreen().catch(function () {});
        } else {
          document.documentElement.requestFullscreen().catch(function () {});
        }
      });
    });

  document.addEventListener("fullscreenchange", function () {
    const pantallaCompleta = Boolean(document.fullscreenElement);

    document
      .querySelector('[data-lte-icon="maximize"]')
      ?.classList.toggle("d-none", pantallaCompleta);
    document
      .querySelector('[data-lte-icon="minimize"]')
      ?.classList.toggle("d-none", !pantallaCompleta);
  });
});
