<?php
header("Content-Type: application/json");
require_once '../db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';

if (!$email) {
    echo json_encode(["status" => "error", "msg" => "Email requerido"]);
    exit;
}

$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "msg" => "Email no existe"]);
    exit;
}

$token = bin2hex(random_bytes(32));
$expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

$stmt = $conexion->prepare("UPDATE usuarios SET token_recuperacion=?, token_expira=? WHERE email=?");
$stmt->bind_param("sss", $token, $expira, $email);
$stmt->execute();

$link = "http://localhost:4200/reset?token=" . $token;

echo json_encode([
    "status" => "ok",
    "link" => $link
]);