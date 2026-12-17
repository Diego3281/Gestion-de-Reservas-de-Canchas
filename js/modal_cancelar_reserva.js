function abrirModalCancelarReserva(event, url, cliente, fecha, hora) {
    event.preventDefault();
    document.getElementById('btnModalConfirmarCancelacion').href = url;
    document.getElementById('modalReservaMensaje').innerHTML = `¿Deseas cancelar la reserva de <strong>${cliente}</strong> del día <strong>${fecha}</strong> a las <strong>${hora} hs</strong>?`;
    document.getElementById('modalCancelarReserva').classList.add('activo');
}

function cerrarModalCancelarReserva() {
    document.getElementById('modalCancelarReserva').classList.remove('activo');
}

window.addEventListener('click', function(e) {
    const modal = document.getElementById('modalCancelarReserva');
    if (e.target === modal) cerrarModalCancelarReserva();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarModalCancelarReserva();
});