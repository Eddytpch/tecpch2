<?php
// Habilitar visualización de errores (solo para desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuración
$destinatario = "info@tecpc.com"; // Cambiar por el email de destino
$asunto = "Nueva solicitud de servicio desde el sitio web";

// Recoger y sanitizar los datos del formulario
$servicio = htmlspecialchars($_POST['servicio']);
$nombre = htmlspecialchars($_POST['nombre']);
$email = htmlspecialchars($_POST['email']);
$telefono = htmlspecialchars($_POST['telefono']);
$descripcion = htmlspecialchars($_POST['descripcion']);

// Dependiendo del servicio, recogemos campos adicionales
$tipo_problema = isset($_POST['tipo_problema']) ? htmlspecialchars($_POST['tipo_problema']) : '';
$equipo = isset($_POST['equipo']) ? htmlspecialchars($_POST['equipo']) : '';
$tipo_instalacion = isset($_POST['tipo_instalacion']) ? htmlspecialchars($_POST['tipo_instalacion']) : '';
$ambito = isset($_POST['ambito']) ? htmlspecialchars($_POST['ambito']) : '';
$tipo_asesoria = isset($_POST['tipo_asesoria']) ? htmlspecialchars($_POST['tipo_asesoria']) : '';
$presupuesto = isset($_POST['presupuesto']) ? htmlspecialchars($_POST['presupuesto']) : '';

// Construir el cuerpo del mensaje
$cuerpo = "Nueva solicitud de servicio:\n\n";
$cuerpo .= "Servicio: " . $servicio . "\n";
$cuerpo .= "Nombre: " . $nombre . "\n";
$cuerpo .= "Email: " . $email . "\n";
$cuerpo .= "Teléfono: " . $telefono . "\n";

// Campos adicionales según el servicio
if ($servicio == 'soporte_tecnico') {
    $cuerpo .= "Tipo de problema: " . $tipo_problema . "\n";
    $cuerpo .= "Equipo: " . $equipo . "\n";
} elseif ($servicio == 'instalacion') {
    $cuerpo .= "Tipo de instalación: " . $tipo_instalacion . "\n";
    $cuerpo .= "Ámbito: " . $ambito . "\n";
} elseif ($servicio == 'asesoria') {
    $cuerpo .= "Tipo de asesoría: " . $tipo_asesoria . "\n";
    $cuerpo .= "Ámbito: " . $ambito . "\n";
    $cuerpo .= "Presupuesto: " . $presupuesto . "\n";
}

$cuerpo .= "Descripción:\n" . $descripcion . "\n";

// Cabeceras para el email
$cabeceras = "From: " . $email . "\r\n";
$cabeceras .= "Reply-To: " . $email . "\r\n";
$cabeceras .= "X-Mailer: PHP/" . phpversion();

// Enviar el correo
if (mail($destinatario, $asunto, $cuerpo, $cabeceras)) {
    // Redirigir a una página de agradecimiento
    header('Location: gracias.html');
} else {
    // Mostrar error
    echo "Error al enviar el mensaje. Por favor, inténtelo de nuevo más tarde.";
}

// También podríamos guardar en base de datos aquí si tuviéramos la conexión
// require_once 'conexion.php';
// ... código para insertar en la base de datos ...
?>