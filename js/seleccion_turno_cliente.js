function seleccionarTurnoDesdeCalendario(idCancha, fecha, hora) {
    const selectCancha = document.getElementById('id_cancha');
    const inputFecha = document.getElementById('fecha_reserva');
    const selectHora = document.getElementById('hora_reserva');
    const cardFormulario = document.getElementById('seccionFormularioReserva');

    if (selectCancha) {
        selectCancha.value = idCancha;
        selectCancha.dispatchEvent(new Event('change'));
    }

    if (inputFecha) {
        inputFecha.value = fecha;
        inputFecha.dispatchEvent(new Event('change'));
    }

    setTimeout(function () {
        if (selectHora) {
            const existeOpcion = Array.from(selectHora.options).some(opt => opt.value === hora || opt.value.startsWith(hora));
            if (!existeOpcion) {
                const opt = document.createElement('option');
                opt.value = hora;
                opt.textContent = hora + ' hs';
                selectHora.appendChild(opt);
            }
            const opcionCoincidente = Array.from(selectHora.options).find(opt => opt.value === hora || opt.value.startsWith(hora));
            if (opcionCoincidente) {
                selectHora.value = opcionCoincidente.value;
                selectHora.dispatchEvent(new Event('change'));
            }
        }
    }, 250);

    if (cardFormulario) {
        cardFormulario.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}