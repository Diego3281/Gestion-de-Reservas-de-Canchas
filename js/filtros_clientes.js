document.addEventListener('DOMContentLoaded', function () {
    const formFiltros = document.getElementById('formFiltros');
    const inputBuscar = document.getElementById('buscarCliente');
    const selectEstado = document.getElementById('filtro-estado-cliente');
    const tbody = document.querySelector('.tabla-moderna tbody');
    const seccionClientes = document.querySelector('.seccion-clientes');
    const btnExcel = document.getElementById('btn-excel-inicio');
    const btnPdf = document.getElementById('btn-pdf-inicio');
    const cajaBusquedaEstado = document.querySelector('.caja-busqueda-estado');

    if (!formFiltros || !inputBuscar || !selectEstado || !tbody) return;

    let timerBusqueda = null;
    let controladorActual = null;

    function actualizarBotonLimpiar(texto, estado) {
        const hayFiltro = (texto.trim() !== '') || (estado !== 'Activo');
        let btnLimpiar = document.querySelector('.btn-limpiar-caja');

        if (hayFiltro) {
            if (!btnLimpiar && cajaBusquedaEstado) {
                btnLimpiar = document.createElement('a');
                btnLimpiar.href = 'lista_clientes.php';
                btnLimpiar.className = 'btn-limpiar-caja';
                btnLimpiar.title = 'Limpiar filtros';
                btnLimpiar.innerHTML = '<i class="fas fa-times"></i> Limpiar';
                btnLimpiar.addEventListener('click', manejarLimpiar);
                cajaBusquedaEstado.appendChild(btnLimpiar);
            } else if (btnLimpiar) {
                btnLimpiar.style.display = 'inline-flex';
                btnLimpiar.onclick = manejarLimpiar;
            }
        } else if (btnLimpiar) {
            btnLimpiar.style.display = 'none';
        }
    }

    function actualizarEnlacesExportacion(texto, estado) {
        const params = new URLSearchParams();
        if (texto.trim() !== '') params.set('buscar', texto.trim());
        if (estado !== '') params.set('f_estado', estado);

        const queryString = params.toString();
        if (btnExcel) {
            btnExcel.href = '../php/exportar_excel_inicio.php' + (queryString ? '?' + queryString : '');
        }
        if (btnPdf) {
            btnPdf.href = '../php/exportar_pdf_inicio.php' + (queryString ? '?' + queryString : '');
        }
    }

    function actualizarUrlNavegador(texto, estado, pagina) {
        const url = new URL(window.location.href);
        if (texto.trim() !== '') {
            url.searchParams.set('buscar', texto.trim());
        } else {
            url.searchParams.delete('buscar');
        }

        if (estado && estado !== 'Activo') {
            url.searchParams.set('f_estado', estado);
        } else {
            url.searchParams.delete('f_estado');
        }

        if (pagina && pagina > 1) {
            url.searchParams.set('pagina', pagina);
        } else {
            url.searchParams.delete('pagina');
        }

        window.history.replaceState({}, '', url.toString());
    }

    function cargarResultados(pagina = 1) {
        const texto = inputBuscar.value;
        const estado = selectEstado.value;

        actualizarBotonLimpiar(texto, estado);
        actualizarEnlacesExportacion(texto, estado);
        actualizarUrlNavegador(texto, estado, pagina);

        const params = new URLSearchParams();
        if (texto.trim() !== '') params.set('buscar', texto.trim());
        params.set('f_estado', estado);
        if (pagina > 1) params.set('pagina', pagina);

        if (controladorActual) {
            controladorActual.abort();
        }
        controladorActual = new AbortController();

        const fetchUrl = 'lista_clientes.php?' + params.toString();

        fetch(fetchUrl, {
            method: 'GET',
            signal: controladorActual.signal,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (respuesta) {
            if (!respuesta.ok) throw new Error('Error al consultar');
            return respuesta.text();
        })
        .then(function (html) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const nuevoTbody = doc.querySelector('.tabla-moderna tbody');
            if (nuevoTbody && tbody) {
                tbody.innerHTML = nuevoTbody.innerHTML;
            }

            const paginacionActual = document.querySelector('.paginacion-wrapper');
            const nuevaPaginacion = doc.querySelector('.paginacion-wrapper');

            if (nuevaPaginacion) {
                if (paginacionActual) {
                    paginacionActual.innerHTML = nuevaPaginacion.innerHTML;
                } else if (seccionClientes) {
                    seccionClientes.appendChild(nuevaPaginacion);
                }
            } else if (paginacionActual) {
                paginacionActual.remove();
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
        inputBuscar.value = '';
        selectEstado.value = 'Activo';
        cargarResultados(1);
        inputBuscar.focus();
    }

    // Buscar al instante mientras se escribe
    inputBuscar.addEventListener('input', function () {
        clearTimeout(timerBusqueda);
        timerBusqueda = setTimeout(function () {
            cargarResultados(1);
        }, 160);
    });

    // Evitar recarga completa si presionan Enter dentro del buscador
    formFiltros.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(timerBusqueda);
        cargarResultados(1);
    });

    // Filtrar al instante al cambiar el estado
    selectEstado.addEventListener('change', function () {
        clearTimeout(timerBusqueda);
        cargarResultados(1);
    });

    // Click en botón Limpiar inicial si ya venía renderizado desde PHP
    const btnLimpiarInicial = document.querySelector('.btn-limpiar-caja');
    if (btnLimpiarInicial) {
        btnLimpiarInicial.addEventListener('click', manejarLimpiar);
    }

    // Delegación para paginación dinámica
    document.addEventListener('click', function (e) {
        const linkPag = e.target.closest('.paginacion-wrapper a.btn-pag');
        if (!linkPag) return;

        const href = linkPag.getAttribute('href');
        if (!href) return;

        e.preventDefault();
        const urlPag = new URL(href, window.location.origin);
        const pag = parseInt(urlPag.searchParams.get('pagina') || '1', 10);
        cargarResultados(pag);
    });
});