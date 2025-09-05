<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $asunto = $conexion->real_escape_string($_POST['asunto']);
    $mensaje = $conexion->real_escape_string($_POST['mensaje']);
    
    $sql = "INSERT INTO contactos (nombre, email, asunto, mensaje) 
            VALUES ('$nombre', '$email', '$asunto', '$mensaje')";
    
    if ($conexion->query($sql) === TRUE) {
        echo "<script>
                alert('Mensaje enviado con éxito. Nos pondremos en contacto contigo pronto.');
                window.location.href = 'contacto.html';
              </script>";
    } else {
        echo "<script>
                alert('Error al enviar el mensaje: " . $conexion->error . "');
                window.location.href = 'contacto.html';
              </script>";
    }
    
    $conexion->close();
}
?>