<?php
session_start();

// 1. Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION['usuario_nombre']) || !isset($_SESSION['usuario_rol'])) {
    header("Location: ../html/login.php");
    exit();
}

// 2. Verificar que tenga permisos (Administrador o Dueño)
$rol = strtolower(trim($_SESSION['usuario_rol']));
if (!in_array($rol, ['admin', 'administrador', 'duenio', 'dueño'])) {
    header("Location: ../html/canchas.php?error=sin_permisos");
    exit();
}

include 'conexion.php';

// 3. Procesar el envío del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_cancha = trim($_POST['tipo_cancha']);
    $precio_hora = trim($_POST['precio_hora']);
    $estado = 'Activa';

    if (empty($tipo_cancha) || $precio_hora === '') {
        header("Location: ../html/canchas.php?error=campos_vacios");
        exit();
    }

    try {
        $sql = "INSERT INTO cancha (tipo_cancha, precio_hora, estado) VALUES (:tipo, :precio, :estado)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':tipo'   => $tipo_cancha,
            ':precio' => $precio_hora,
            ':estado' => $estado
        ]);

        header("Location: ../html/canchas.php?mensaje=registrado");
        exit();

    } catch (PDOException $e) {
        die("Error al registrar la cancha: " . htmlspecialchars($e->getMessage()));
    }
} else {
    header("Location: ../html/canchas.php");
    exit();
}
?>
