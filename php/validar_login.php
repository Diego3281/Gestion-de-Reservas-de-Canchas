<?php
// 1. Requerimos las clases de PHPMailer al inicio
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 2. Cargamos el Autoloader de Composer
require '../vendor/autoload.php';

include 'conexion.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST['user']);
    $password = trim($_POST['pass']);

    try {
        // MODIFICACIÓN CLAVE: Agregamos "correo" al SELECT para poder mandarle el mail
        $sql = "SELECT idusuario, nombre, password, rol, correo FROM usuario WHERE nombre = :u";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':u', $usuario);
        $stmt->execute();

        $datos = $stmt->fetch(PDO::FETCH_ASSOC);

        // Usamos password_verify en lugar de ===
        if ($datos && password_verify($password, $datos['password'])) {
            
            session_regenerate_id(true);

            $_SESSION['id_usuario'] = $datos['idusuario'];
            $_SESSION['usuario_nombre'] = $datos['nombre'];
            $_SESSION['usuario_rol'] = $datos['rol'];
            
            // NUEVO: Mensaje de sesión para usar en tu alerta emergente en pantalla
            $_SESSION['mensaje_login'] = "¡Has iniciado sesión exitosamente con el rol de " . $datos['rol'] . "!";

            // --- INICIO: ENVÍO DE CORREO AUTOMÁTICO DE SEGURIDAD (BÁSICO) ---
            // Configuramos la zona horaria para que salga la hora real de Argentina
            date_default_timezone_set('America/Argentina/Tucuman');
            $fecha_hora = date('d/m/Y H:i:s');
            //$dispositivo = $_SERVER['HTTP_USER_AGENT']; <li><strong>Dispositivo:</strong> " . htmlspecialchars($dispositivo) . "</li> // Captura de dónde se conecta (Chrome, Windows, celular, etc)

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'santiagaguilardecano@gmail.com'; // REEMPLAZAR ACÁ
                $mail->Password   = 'cbvn rpkh gdnj fgpq';      // REEMPLAZAR ACÁ
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('TU_CORREO_DEL_PROYECTO@gmail.com', 'Seguridad - Planeta Futbol');
                // Usamos el correo que trajimos de la BD
                $mail->addAddress($datos['correo'], $datos['nombre']);

                $mail->isHTML(true);
                $mail->Subject = 'Alerta de Inicio de Sesion';

                // Plantilla HTML súper básica sin estilos
                $plantilla_basica = "
                    <h2>Alerta de Inicio de Sesión</h2>
                    <p>Hola, <strong>" . htmlspecialchars($datos['nombre']) . "</strong>.</p>
                    <p>Se ha detectado un nuevo ingreso a tu cuenta del sistema de Planeta Fútbol / Pádel.</p>
                    <ul>
                        <li><strong>Rol utilizado:</strong> " . htmlspecialchars($datos['rol']) . "</li>
                        <li><strong>Fecha y hora:</strong> " . $fecha_hora . "</li>
                    </ul>
                    <p>Si fuiste vos, podés ignorar este mensaje. Si no lo fuiste, comunicate con soporte inmediatamente.</p>
                ";

                $mail->Body    = $plantilla_basica;
                $mail->AltBody = "Nuevo inicio de sesión de " . $datos['nombre'] . " el día " . $fecha_hora;

                $mail->send();
            } catch (Exception $e) {
                // Si el correo no sale, el usuario ingresa igual
                error_log("Error Mailer Login: {$mail->ErrorInfo}");
            }
            // --- FIN: ENVÍO DE CORREO AUTOMÁTICO ---

            // --- REDIRECCIÓN INTELIGENTE ---
            $rol_actual = strtolower($datos['rol']);

            if ($rol_actual === 'duenio' || $rol_actual === 'dueño') {
                header("Location: ../html/dashboard.php");
            } else {
                header("Location: ../html/inicio.php");
            }
            exit(); 
            
        } else {
            // Guardamos el error en la sesión en vez de pasarlo por la URL
            $_SESSION['error_login'] = "Usuario o contraseña incorrectos";
            header("Location: ../html/login.php");
            exit();
        }
    } 
    catch (PDOException $e) {
        die("ERROR EN EL PROCESO: " . $e->getMessage());
    }
} else {
    header("Location: ../html/login.php");
    exit();
}
?>