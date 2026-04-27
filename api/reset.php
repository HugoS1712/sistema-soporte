<?php
header("Content-Type: application/json");
require_once '../db.php';

$data = json_decode(file_get_contents("php://input"), true);

$token = $data['token'] ?? '';
$password = $data['password'] ?? '';

if (!$token || !$password) {
    echo json_encode(["status" => "error", "msg" => "Datos incompletos"]);
    exit;
}

$stmt = $conexion->prepare("
    SELECT id FROM usuarios 
    WHERE token_recuperacion = ? 
    AND token_expira > NOW()
");
$stmt->bind_param("s", $token);
$stmt->execute();

$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conexion->prepare("
        UPDATE usuarios 
        SET password=?, token_recuperacion=NULL, token_expira=NULL 
        WHERE id=?
    ");
    $stmt->bind_param("si", $hash, $row['id']);
    $stmt->execute();

    echo json_encode(["status" => "ok"]);

} else {
    echo json_encode(["status" => "error", "msg" => "Token inválido o expirado"]);
}