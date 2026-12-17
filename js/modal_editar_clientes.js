document.addEventListener('DOMContentLoaded', function () {
    const modalEditar = document.getElementById('modalEditarCliente');
    const btnCerrarX = document.getElementById('btnCerrarModalEditarX');
    const btnCancelar = document.getElementById('btnCancelarModalEditar');
    const formEditar = document.getElementById('formEditarClienteModal');

    const inputId = document.getElementById('editClienteId');
    const inputNombre = document.getElementById('editClienteNombre');
    const inputApellido = document.getElementById('editClienteApellido');
    const inputDni = document.getElementById('editClienteDni');
    const inputTelefono = document.getElementById('editClienteTelefono');
    const inputCorreo = document.getElementById('editClienteCorreo');

    if (!modalEditar || !formEditar) return;

    function abrirModalEdicion(boton) {
        inputId.value = boton.dataset.id || '';
        inputNombre.value = boton.dataset.nombre || '';
        inputApellido.value = boton.dataset.apellido || '';
        inputDni.value = boton.dataset.dni || '';
        inputTelefono.value = boton.dataset.telefono || '';
        inputCorreo.value = boton.dataset.correo || '';

        modalEditar.classList.add('activo');
        modalEditar.setAttribute('aria-hidden', 'false');

        setTimeout(function () {
            inputNombre.focus();
        }, 50);
    }

    function cerrarModalEdicion() {
        modalEditar.classList.remove('activo');
        modalEditar.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.btn-abrir-editar-cliente').forEach(function (boton) {
        boton.addEventListener('click', function () {
            abrirModalEdicion(this);
        });
    });

    if (btnCerrarX) {
        btnCerrarX.addEventListener('click', cerrarModalEdicion);
    }

    if (btnCancelar) {
        btnCancelar.addEventListener('click', cerrarModalEdicion);
    }

    modalEditar.addEventListener('click', function (e) {
        if (e.target === modalEditar) {
            cerrarModalEdicion();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modalEditar.classList.contains('activo')) {
            cerrarModalEdicion();
        }
    });
});