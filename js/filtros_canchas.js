document.addEventListener('DOMContentLoaded', function () {
    const formFiltros = document.getElementById('formFiltros');
    const selectTipo = document.getElementById('filtro-tipo-cancha');
    const selectEstado = document.getElementById('filtro-estado-cancha');
    const tbody = document.querySelector('.tabla-moderna tbody');
    const grupoBotones = document.querySelector('.grupo-botones-filtro');

    if (!formFiltros || !selectTipo || !selectEstado || !tbody) return;

    let controladorActual = null;

    function actualizarBotonLimpiar(tipo, estado) {
        const hayFiltro = (tipo !== 'Todos') || (estado !== 'Activa');
        let btnLimpiar = document.querySelector('.btn-limpiar');

        if (hayFiltro) {
            if (!btnLimpiar && grupoBotones) {
                btnLimpiar = document.createElement('a');
                btnLimpiar.href = 'lista_canchas.php';
                btnLimpiar.className = 'btn-limpiar';
                btnLimpiar.innerHTML = '<i class="fas fa-times"></i> Limpiar';
                btnLimpiar.addEventListener('click', manejarLimpiar);
                grupoBotones.appendChild(btnLimpiar);
            } else if (btnLimpiar) {
                btnLimpiar.style.display = 'inline-flex';
                btnLimpiar.onclick = manejarLimpiar;
            }
        } else if (btnLimpiar) {
            btnLimpiar.style.display = 'none';
        }
    }

    function actualizarUrlNavegador(tipo, estado) {
        const url = new URL(window.location.href);
        if (tipo && tipo !== 'Todos') {
            url.searchParams.set('f_tipo', tipo);
        } else {
            url.searchParams.delete('f_tipo');
        }

        if (estado && estado !== 'Activa') {
            url.searchParams.set('f_estado', estado);
        } else {
            url.searchParams.delete('f_estado');
        }

        window.history.replaceState({}, '', url.toString());
    }

    function cargarCanchas() {
        const tipo = selectTipo.value;
        const estado = selectEstado.value;

        actualizarBotonLimpiar(tipo, estado);
        actualizarUrlNavegador(tipo, estado);

        const params = new URLSearchParams();
        params.set('f_tipo', tipo);
        params.set('f_estado', estado);

        if (controladorActual) {
            controladorActual.abort();
        }
        controladorActual = new AbortController();

        fetch('lista_canchas.php?' + params.toString(), {
            method: 'GET',
            signal: controladorActual.signal,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (respuesta) {
            if (!respuesta.ok) throw new Error('Error al consultar canchas');
            return respuesta.text();
        })
        .then(function (html) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const nuevoTbody = doc.querySelector('.tabla-moderna tbody');
            if (nuevoTbody && tbody) {
                tbody.innerHTML = nuevoTbody.innerHTML;
            }
        })
        .catch(function (error) {
            if (error.name !== 'AbortError') {
                formFiltros.submit();
            }
        });
    }

    function manejarLimpiar(e) {
        e.preventDefault();
        selectTipo.value = 'Todos';
        selectEstado.value = 'Activa';
        cargarCanchas();
    }

    selectTipo.addEventListener('change', cargarCanchas);
    selectEstado.addEventListener('change', cargarCanchas);

    formFiltros.addEventListener('submit', function (e) {
        e.preventDefault();
        cargarCanchas();
    });

    const btnLimpiarInicial = document.querySelector('.btn-limpiar');
    if (btnLimpiarInicial) {
        btnLimpiarInicial.addEventListener('click', manejarLimpiar);
    }
});