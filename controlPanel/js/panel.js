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
