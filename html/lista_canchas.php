<?php
    session_start();
    if (!isset($_SESSION['usuario_nombre'])) {
        header('Location: login.php');
        exit();
    }
    include '../php/conexion.php';

    $rol_usuario = $_SESSION['usuario_rol'];

    // CAPTURAR FILTROS
    $f_tipo = isset($_GET['f_tipo']) ? $_GET['f_tipo'] : 'Todos';
    $f_estado = isset($_GET['f_estado']) ? $_GET['f_estado'] : 'Activa';

    // ARMAR CONDICIONES
    $where = " WHERE 1=1 ";
    $params = [];

    if ($f_tipo !== 'Todos') {
        $where .= " AND tipo_cancha LIKE :tipo ";
        $params[':tipo'] = "%$f_tipo%";
    }

    if ($f_estado === 'Activa') {
        $where .= " AND (estado = 'Activa' OR estado = 'Ocupado' OR estado IS NULL OR estado = '') ";
    } elseif ($f_estado === 'Inactiva') {
        $where .= " AND estado = 'Inactiva' ";
    }

    // CONSULTA PRINCIPAL APLICANDO FILTROS Y ORDEN POR DEPORTE + NÚMERO DE CANCHA
    $sql_orden = " ORDER BY 
                    CASE 
                        WHEN LOWER(tipo_cancha) LIKE '%futbol 5%' OR LOWER(tipo_cancha) LIKE '%fútbol 5%' THEN 1
                        WHEN LOWER(tipo_cancha) LIKE '%futbol 7%' OR LOWER(tipo_cancha) LIKE '%fútbol 7%' THEN 2
                        WHEN LOWER(tipo_cancha) LIKE '%padel%' OR LOWER(tipo_cancha) LIKE '%pádel%' THEN 3
                        ELSE 4
                    END ASC,
                    CAST(SUBSTRING_INDEX(tipo_cancha, ' ', -1) AS UNSIGNED) ASC,
                    tipo_cancha ASC";

    try {
        $sql_canchas = "SELECT * FROM cancha $where" . $sql_orden;
        $stmt_canchas = $conexion->prepare($sql_canchas);
        $stmt_canchas->execute($params);
        $resultado_canchas = $stmt_canchas->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $resultado_canchas = $conexion->query("SELECT * FROM cancha" . $sql_orden)->fetchAll(PDO::FETCH_ASSOC);
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Canchas - Planeta de Futbol</title>
    <?php include 'head_comun.php'; ?>
    <link rel="stylesheet" href="../css/estilos_canchas.css?v=9">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="navbar">
        <div class="menu-toggle" id="mobile-menu">
            <i class="fas fa-bars"></i>
        </div>

        <div class="nav-links" id="nav-links">

            <!-- COSAS QUE ***SOLO*** VE EL DUEÑO -->
            <?php if (isset($_SESSION['usuario_rol']) && in_array(strtolower($_SESSION['usuario_rol']), ['duenio', 'dueño'])): ?>
                <a href="dashboard.php">Tablero</a>
                <a href="personal.php">Personal</a>
                <a href="calendario.php">Calendario</a>
            <?php endif; ?>

            <!-- COSAS QUE VEN TODOS -->
            <a href="inicio.php">Clientes</a>
            <a href="reservas.php">Reservas</a>
            <a href="canchas.php" class="link-activo">Canchas</a>
            <a href="pagos.php">Pagos</a>

            <?php if (isset($_SESSION['usuario_nombre']) && isset($_SESSION['usuario_rol'])): ?>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <strong><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></strong>
                    <span class="user-rol">(<?= htmlspecialchars($_SESSION['usuario_rol']) ?>)</span>
                </div>
            <?php endif; ?>

            <a href="../php/cerrar_sesion.php" class="btn-salir">Cerrar Sesion</a>
        </div>
    </div>

    <div class="container">

        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'eliminado'): ?>
            <div class="alerta alerta-exito">Cancha suspendida correctamente</div>
        <?php endif; ?>
        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'reactivada'): ?>
            <div class="alerta alerta-exito">¡Cancha reactivada correctamente!</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'sin_permisos'): ?>
            <div class="alerta alerta-error">No tienes permisos para realizar esta acción</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'tiene_reservas'): ?>
            <div class="alerta alerta-error">Error: La cancha tiene reservas futuras pendientes o confirmadas. Cancelalas primero.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'fallo_db'): ?>
            <div class="alerta alerta-error">Ocurrió un error al actualizar la cancha.</div>
        <?php endif; ?>

        <div class="table-container">

            <div class="header-superior-listado">
                <a href="canchas.php" class="btn-volver-nuevo">
                    <i class="fas fa-arrow-left"></i> Volver a Nueva Cancha
                </a>
                <h2>LISTADO DE LAS CANCHAS</h2>
                <span class="espaciador-header"></span>
            </div>

            <form action="lista_canchas.php" method="GET" id="formFiltros">

                <div class="barra-filtros">

                    <div class="grupo-filtro">
                        <label for="filtro-tipo-cancha">Tipo de Cancha:</label>
                        <select name="f_tipo" id="filtro-tipo-cancha">
                            <option value="Todos" <?php echo ($f_tipo == 'Todos') ? 'selected' : ''; ?>>Todas las canchas</option>
                            <option value="Futbol 5" <?php echo ($f_tipo == 'Futbol 5') ? 'selected' : ''; ?>>Fútbol 5</option>
                            <option value="Futbol 7" <?php echo ($f_tipo == 'Futbol 7') ? 'selected' : ''; ?>>Fútbol 7</option>
                            <option value="Padel" <?php echo ($f_tipo == 'Padel') ? 'selected' : ''; ?>>Pádel</option>
                        </select>
                    </div>

                    <div class="grupo-filtro">
                        <label for="filtro-estado-cancha">Estado de la Cancha:</label>
                        <select name="f_estado" id="filtro-estado-cancha">
                            <option value="Activa" <?php echo ($f_estado == 'Activa') ? 'selected' : ''; ?>>Activas</option>
                            <option value="Inactiva" <?php echo ($f_estado == 'Inactiva') ? 'selected' : ''; ?>>Suspendidas</option>
                        </select>
                    </div>

                    <div class="grupo-botones-filtro">
                        <?php if ($f_tipo !== 'Todos' || $f_estado !== 'Activa'): ?>
                            <a href="lista_canchas.php" class="btn-limpiar"><i class="fas fa-times"></i> Limpiar</a>
                        <?php endif; ?>
                    </div>
                </div>

            </form>

            <div class="aviso-scroll-movil">
                <i class="fas fa-arrows-alt-h"></i> Deslizá la tabla para ver más columnas
            </div>

            <div class="table-responsive-wrapper">
                <table class="tabla-moderna">
                    <thead>
                        <tr>
                            <th>Tipo de CANCHA</th>
                            <th>Precio por HORA</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($resultado_canchas)): ?>
                            <tr><td colspan="4" style="text-align: center;">No se encontraron canchas para este filtro.</td></tr>
                        <?php else: ?>
                            <?php foreach ($resultado_canchas as $fila) {
                                $estado_db = isset($fila['estado']) && trim($fila['estado']) !== '' ? trim($fila['estado']) : 'Activa';
                                $es_inactiva = (strtolower($estado_db) === 'inactiva');
                                $estado_actual = (strtolower($estado_db) === 'ocupado') ? 'Activa' : $estado_db;
                                $nombre_cancha_js = htmlspecialchars($fila['tipo_cancha'], ENT_QUOTES);
                            ?>
                                <tr class="<?php echo $es_inactiva ? 'tr-inactiva' : 'tr-activa'; ?>">
                                    <td><strong><?php echo htmlspecialchars($fila['tipo_cancha']); ?></strong></td>
                                    <td>$<?php echo number_format($fila['precio_hora'], 2); ?></td>
                                    <td class="<?php echo $es_inactiva ? 'estado-inactiva' : 'estado-activa'; ?>">
                                        <?php echo strtoupper($estado_actual); ?>
                                    </td>
                                    <td>
                                        <div class="acciones-flex">
                                            <?php if (in_array(strtolower($_SESSION['usuario_rol']), ['admin', 'administrador', 'duenio', 'dueño'])): ?>
                                                <?php if (!$es_inactiva): ?>
                                                    <a href="../php/eliminar_cancha.php?id=<?php echo $fila['idcancha']; ?>"
                                                       class="btn-eliminar"
                                                       onclick="abrirModalConfirmacionCancha(event, this.href, '<?php echo $nombre_cancha_js; ?>')">
                                                       Suspender
                                                    </a>
                                                <?php else: ?>
                                                    <a href="../php/reactivar_cancha.php?id=<?php echo $fila['idcancha']; ?>"
                                                       class="btn-reactivar">
                                                       Reactivar
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="sin-permisos">Sin Permisos</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL DE CONFIRMACIÓN PERSONALIZADO -->
    <div id="modalConfirmacionCancha" class="modal-overlay">
        <div class="modal-caja">
            <div class="modal-header">
                <div class="modal-titulo">
                    <i class="fas fa-ban"></i>
                    <span>SUSPENDER CANCHA</span>
                </div>
                <button type="button" class="modal-cerrar-x" onclick="cerrarModalConfirmacionCancha()">&times;</button>
            </div>
            <div class="modal-body">
                <p id="modalMensajeCancha" class="modal-texto-principal"></p>
                <p class="modal-texto-secundario">La cancha quedará inhabilitada para nuevas reservas hasta que vuelva a activarse.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancelar" onclick="cerrarModalConfirmacionCancha()">Cancelar</button>
                <a href="#" id="btnModalConfirmarCancha" class="btn-modal-confirmar">Sí, suspender</a>
            </div>
        </div>
    </div>

    <script src="../js/menu_desplegable.js"></script>
    <script src="../js/alerta_cliente.js"></script>
    <script src="../js/confirmacion_modal_cancha.js"></script>
    <script src="../js/filtros_canchas.js"></script>

</body>
</html>