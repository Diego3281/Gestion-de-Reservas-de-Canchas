<?php
session_start();
include 'conexion.php';

// Cargamos el cartero (PHPMailer) al principio del archivo
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);

    try {
        // Buscamos al cliente por su correo
        $sql = "SELECT idclientes, nombre, apellido, password FROM clientes WHERE correo = :correo";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificamos si la contraseña ingresada coincide con la encriptada en la BD
            if (password_verify($password, $cliente['password'])) {
                
                // ¡Éxito! Creamos las variables de sesión
                session_regenerate_id(true); // Buena práctica de seguridad
                $_SESSION['id_cliente'] = $cliente['idclientes']; 
                $_SESSION['cliente_nombre'] = $cliente['nombre'];
                $_SESSION['cliente_apellido'] = $cliente['apellido'];
                
                // NUEVO: Guardamos el token de notificación para mostrar el cartel en pantalla
                $_SESSION['mensaje_login'] = "Has iniciado sesión en Planeta Fútbol como Cliente";
                
                // --- INICIO DEL ENVÍO DE NOTIFICACIÓN DE SEGURIDAD ---
                $mail = new PHPMailer(true);
                
                // Esta línea arregla los acentos y las ñ:
                $mail->CharSet = 'UTF-8';
                
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    
                    // Tus credenciales
                    $mail->Username = 'santiagaguilardecano@gmail.com'; 
                    $mail->Password = 'cbvn rpkh gdnj fgpq'; // Volvé a pegar tu clave acá
                    
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('santiagaguilardecano@gmail.com', 'Planeta Fútbol / Pádel');
                    $mail->addAddress($correo, $cliente['nombre'] . ' ' . $cliente['apellido']); // Enviamos al mail con el que intentó loguearse
                    
                    $mail->isHTML(true);
                    $mail->Subject = 'Nuevo inicio de sesión detectado';

                    // Ajustamos la zona horaria de Tucumán para que el mail tenga la hora exacta
                    date_default_timezone_set('America/Argentina/Tucuman');
                    $fecha_hora = date('d/m/Y H:i:s');
                    //$dispositivo = $_SERVER['HTTP_USER_AGENT']; <li><b>Dispositivo:</b> $dispositivo</li>

                    $mail->Body = "
                        <h3>Alerta de Seguridad</h3>
                        <p>Hola <b>" . htmlspecialchars($cliente['nombre']) . "</b>,</p>
                        <p>Hemos detectado un nuevo inicio de sesión en tu cuenta de jugador.</p>
                        <ul>
                            <li><b>Fecha y hora:</b> $fecha_hora</li>
                        </ul>
                        <p>Si fuiste tú, podés ignorar este mensaje. Si no reconocés esta actividad, por favor utilizá la opción de recuperar contraseña inmediatamente para proteger tu cuenta.</p>
                        <br><p>Saludos del equipo.</p>";

                    $mail->AltBody = "Hola " . $cliente['nombre'] . ". Hemos detectado un nuevo inicio de sesión en tu cuenta el $fecha_hora.";

                    $mail->send();
                } catch (Exception $e) {
                    // Si el mail falla (por ej, sin internet), el catch vacío permite que 
                    // el cliente inicie sesión de todas formas sin ver un error en pantalla.
                    error_log("Error de correo cliente: " . $mail->ErrorInfo);
                    //die("<h3>FALLÓ EL CORREO:</h3> " . $mail->ErrorInfo);
                }
                // --- FIN DEL ENVÍO DE NOTIFICACIÓN ---

                // Le abrimos la puerta al formulario de reservas
                header("Location: ../html/cliente.php");
                exit();
                
            } else {
                header("Location: ../html/login_cliente.php?error=datos_incorrectos");
                exit();
            }
        } else { 
            header("Location: ../html/login_cliente.php?error=datos_incorrectos");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error en el login: " . $e->getMessage();
    }
}
?>