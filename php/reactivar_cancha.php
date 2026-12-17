<?php
session_start();

if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: ../html/login.php");
    exit();
}

include 'conexion.php';

$rol_actual = isset($_SESSION['usuario_rol']) ? strtolower(trim($_SESSION['usuario_rol'])) : '';
if (!in_array($rol_actual, ['duenio', 'dueño', 'admin', 'administrador'])) {
    header("Location: ../html/lista_canchas.php?error=sin_permisos");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($id <= 0) {
        header("Location: ../html/lista_canchas.php?error=fallo_db");
        exit();
    }

    try {
        $stmt = $conexion->prepare("UPDATE cancha SET estado = 'Activa' WHERE idcancha = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: ../html/lista_canchas.php?mensaje=reactivada");
        exit();
    } catch (PDOException $e) {
        header("Location: ../html/lista_canchas.php?error=fallo_db");
        exit();
    }
} else {
    header("Location: ../html/lista_canchas.php");
    exit();
}
?>