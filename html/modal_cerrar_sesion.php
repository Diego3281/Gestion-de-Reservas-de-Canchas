<link rel="stylesheet" href="../css/modal_cerrar_sesion.css?v=1">

<!-- Modal Confirmación Cerrar Sesión -->
<div id="modalCerrarSesion" class="modal-sesion-overlay" aria-hidden="true">
    <div class="modal-sesion-caja">
        <div class="modal-sesion-header">
            <div class="modal-sesion-titulo">
                <i class="fas fa-sign-out-alt"></i>
                <span>CERRAR SESIÓN</span>
            </div>
            <button type="button" class="modal-sesion-cerrar" onclick="cerrarModalSesion()">&times;</button>
        </div>
        <div class="modal-sesion-body">
            <p class="modal-sesion-texto">¿Deseás cerrar sesión y salir del sistema?</p>
            <p class="modal-sesion-subtexto">Se cerrará tu sesión actual y volverás a la pantalla de acceso.</p>
        </div>
        <div class="modal-sesion-footer">
            <button type="button" class="btn-sesion-cancelar" onclick="cerrarModalSesion()">Cancelar</button>
            <a href="#" id="btnConfirmarCerrarSesion" class="btn-sesion-confirmar">Sí, cerrar sesión</a>
        </div>
    </div>
</div>

<script src="../js/confirmar_cerrar_sesion.js"></script>