document.addEventListener('DOMContentLoaded', function () {
    const formFiltros = document.getElementById('formFiltros');
    const selectRol = document.getElementById('f_rol');
    const selectEstado = document.getElementById('f_estado');

    if (formFiltros) {
        if (selectRol) {
            selectRol.addEventListener('change', function () {
                formFiltros.submit();
            });
        }

        if (selectEstado) {
            selectEstado.addEventListener('change', function () {
                formFiltros.submit();
            });
        }
    }
});