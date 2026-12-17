let urlCerrarSesionPendiente = "../php/cerrar_sesion.php";

function abrirModalSesion(event, url) {
    if (event) event.preventDefault();
    urlCerrarSesionPendiente = url || "../php/cerrar_sesion.php";

    const modal = document.getElementById("modalCerrarSesion");
    const btnConfirmar = document.getElementById("btnConfirmarCerrarSesion");

    if (btnConfirmar) {
        btnConfirmar.setAttribute("href", urlCerrarSesionPendiente);
    }
    if (modal) {
        modal.classList.add("activo");
        modal.setAttribute("aria-hidden", "false");
    }
}

function cerrarModalSesion() {
    const modal = document.getElementById("modalCerrarSesion");
    if (modal) {
        modal.classList.remove("activo");
        modal.setAttribute("aria-hidden", "true");
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const enlacesSalir = document.querySelectorAll('a[href*="cerrar_sesion.php"], a.btn-salir');
    enlacesSalir.forEach(function (enlace) {
        enlace.addEventListener("click", function (e) {
            const href = this.getAttribute("href");
            abrirModalSesion(e, href);
        });
    });

    const modal = document.getElementById("modalCerrarSesion");
    if (modal) {
        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                cerrarModalSesion();
            }
        });
    } 

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            cerrarModalSesion();
        }
    });
});