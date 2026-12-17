<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Captura los datos del formulario
    $nombre   = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $dni      = trim($_POST['dni']);
    $telefono = trim($_POST['telefono']);
    $correo   = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $estado   = 'Activo';

    // Validación de campos obligatorios (ahora incluyo password y correo)
    if (empty($nombre) || empty($dni) || empty($telefono) || empty($correo) || empty($password)) {
        header("Location: ../html/inicio.php?error=vacio");
        exit();
    }

    // Validación mínima de seguridad para la contraseña
    if (strlen($password) < 6) {
        header("Location: ../html/inicio.php?error=password_corta");
        exit();
    }

    try {
        // Verificar si el DNI ya existe
        $checkDni = $conexion->prepare("SELECT idclientes FROM clientes WHERE dni = :dni");
        $checkDni->bindParam(':dni', $dni);
        $checkDni->execute();
        if ($checkDni->rowCount() > 0) {
            header("Location: ../html/inicio.php?error=duplicado");
            exit();
        }

        // Verificar si el correo ya existe (IMPORTANTE: es UNIQUE en la BD)
        $checkCorreo = $conexion->prepare("SELECT idclientes FROM clientes WHERE correo = :correo");
        $checkCorreo->bindParam(':correo', $correo);
        $checkCorreo->execute();
        if ($checkCorreo->rowCount() > 0) {
            header("Location: ../html/inicio.php?error=correo_duplicado");
            exit();
        }

        // ✅ Hashear la contraseña antes de guardarla
        $password_hasheada = password_hash($password, PASSWORD_DEFAULT);


        $sql = "INSERT INTO clientes (nombre, apellido, dni, telefono, correo, password, estado)
                VALUES (:nom, :ape, :dni, :tel, :cor, :pass, :est)";
        $stmt = $conexion->prepare($sql);

        $exito = $stmt->execute([
            ':nom'   => $nombre,
            ':ape'   => $apellido,
            ':dni'   => $dni,
            ':tel'   => $telefono,
            ':cor'   => $correo,
            ':pass'  => $password_hasheada,
            ':est'   => $estado
        ]);

        if ($exito) {
            header("Location: ../html/inicio.php?mensaje=registrado");
            exit();
        } else {
            header("Location: ../html/inicio.php?error=registro_fallido");
            exit();
        }
    } catch (PDOException $e) {
        die("Error al guardar datos del cliente: " . htmlspecialchars($e->getMessage()));
    }
} else {
    header("Location: ../html/inicio.php");
    exit();
}
?>