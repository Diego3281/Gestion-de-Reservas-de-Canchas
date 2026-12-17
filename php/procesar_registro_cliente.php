<?php
// 1. Requerimos las clases de PHPMailer al inicio del archivo
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 2. Cargamos el Autoloader de Composer (saliendo de la carpeta php/ hacia vendor/)
require '../vendor/autoload.php';

include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- EFECTO DE CARGA ---
    sleep(4);
    // -----------------------

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // Encriptamos la contraseña
    $password_hasheada = password_hash($password, PASSWORD_DEFAULT);

    try {
        $check = $conexion->prepare("SELECT idclientes FROM clientes WHERE dni = :dni OR correo = :correo");
        $check->execute([':dni' => $dni, ':correo' => $correo]);

        if ($check->rowCount() > 0) {
            header("Location: ../html/registro_cliente.php?error=existe");
            exit();
        }

        // Insertamos el cliente (dejándolo Activo por defecto y sin el token)
        $sql = "INSERT INTO clientes (nombre, apellido, dni, telefono, correo, password, estado) VALUES (:nombre, :apellido, :dni, :telefono, :correo, :password, 'Activo')";
        $stmt = $conexion->prepare($sql);

        if ($stmt->execute([
            ':nombre' => $nombre,
            ':apellido' => $apellido,
            ':dni' => $dni,
            ':telefono' => $telefono,
            ':correo' => $correo,
            ':password' => $password_hasheada
        ])) {
            
            // --- INICIO: ENVÍO DE CORREO BÁSICO DE PRUEBA ---
            $mail = new PHPMailer(true);

            try {
                // Configuración del servidor SMTP de Gmail
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com'; 
                $mail->SMTPAuth   = true;
                $mail->Username   = 'santiagaguilardecano@gmail.com'; // REEMPLAZAR ACÁ
                $mail->Password = 'cbvnrpkhgdnjfgpq';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Remitente y destinatario
                $mail->setFrom('TU_CORREO_DEL_PROYECTO@gmail.com', 'Planeta Futbol / Padel');
                $mail->addAddress($correo, $nombre . ' ' . $apellido);

                // Contenido del correo (HTML Básico, sin CSS)
                $mail->isHTML(true);
                $mail->Subject = 'Bienvenido a Planeta Futbol / Padel';
                
                $plantilla_basica = '
                    <h2>Bienvenido a Planeta Fútbol / Pádel</h2>
                    <p>¡Hola, <strong>' . htmlspecialchars($nombre) . '</strong>!</p>
                    <p>Tu cuenta ha sido creada exitosamente en nuestro sistema.</p>
                    <p>Ya podés iniciar sesión desde este enlace: <br>
                    <a href="http://localhost/Gestion%20de%20Reservas%20de%20Canchas/html/login_cliente.php">Ir al Login</a></p>
                ';

                $mail->Body    = $plantilla_basica;
                $mail->AltBody = '¡Hola ' . $nombre . '! Tu cuenta en Planeta Fútbol fue creada exitosamente.';

                $mail->send();
            } catch (Exception $e) {
                // Registra el error en silencio si falla la conexión
                //error_log("Error de Mailer: {$mail->ErrorInfo}");
                die("ERROR EN REGISTRO: " . $mail->ErrorInfo);
            }
            // --- FIN: ENVÍO DE CORREO AUTOMÁTICO ---

            // Si se guarda correctamente, lo mandamos al login
            header("Location: ../html/login_cliente.php?mensaje=registrado");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error al registrar: " . $e->getMessage();
    }
}
?>