<?php
require_once 'db.php';

$usuario = 'admin';
$password = password_hash('123456', PASSWORD_DEFAULT);
$email = 'admin@test.com';

$stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, usuario, password, rol, email, creado_el) VALUES ('Juan Perez', ?, ?, 'admin', ?, NOW())");

$stmt->bind_param("sss", $usuario, $password, $email);

if ($stmt->execute()) {
    echo "Usuario creado correctamente";
} else {
    echo "Error";
}
?>