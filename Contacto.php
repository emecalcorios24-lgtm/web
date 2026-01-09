<?php
// Datos de conexión
$servidor = "localhost";
$usuario = "root";        // Cambia si usas otro usuario
$password = "";           // Cambia si tienes contraseña
$bd = "contacto_db";

// Conexión
$conexion = new mysqli($servidor, $usuario, $password, $bd);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir datos del formulario
$nombre = $_POST['name'];
$email = $_POST['email'];
$telefono = $_POST['phone'];
$mensaje = $_POST['message'];

// Insertar datos
$sql = "INSERT INTO mensajes (nombre, email, telefono, mensaje)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);

if ($stmt->execute()) {
    echo "<script>
        alert('¡Mensaje enviado correctamente!');
        window.location.href = 'index.html';
    </script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
