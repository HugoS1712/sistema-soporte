<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../db.php';

$input = json_decode(file_get_contents("php://input"), true);

$action = $input['action'] ?? '';

/* =========================
   LOGIN
========================= */
if ($action == "login") {

    $usuario = $input['usuario'];
    $password = $input['password'];

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        if (password_verify($password, $row['password'])) {

            echo json_encode([
                "status" => "ok",
                "usuario" => $row['usuario'],
                "rol" => $row['rol']
            ]);

        } else {
            echo json_encode(["status" => "error", "msg" => "Password incorrecta"]);
        }

    } else {
        echo json_encode(["status" => "error", "msg" => "Usuario no existe"]);
    }
}

/* =========================
   RECUPERAR
========================= */
if ($action == "recuperar") {

    $email = $input['email'];

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $token = bin2hex(random_bytes(32));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update = $conexion->prepare("
            UPDATE usuarios 
            SET token_recuperacion=?, token_expira=? 
            WHERE email=?
        ");
        $update->bind_param("sss", $token, $expira, $email);
        $update->execute();

        $link = "http://localhost/sistema-soporte/reset.php?token=" . $token;

        echo json_encode([
            "status" => "ok",
            "link" => $link
        ]);

    } else {
        echo json_encode(["status" => "error", "msg" => "Email no existe"]);
    }
}

/* =========================
   RESET
========================= */
if ($action == "reset") {

    $token = $input['token'];
    $password = password_hash($input['password'], PASSWORD_DEFAULT);

    $stmt = $conexion->prepare("
        SELECT * FROM usuarios 
        WHERE token_recuperacion=? AND token_expira > NOW()
    ");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $update = $conexion->prepare("
            UPDATE usuarios 
            SET password=?, token_recuperacion=NULL, token_expira=NULL 
            WHERE id=?
        ");
        $update->bind_param("si", $password, $row['id']);
        $update->execute();

        echo json_encode(["status" => "ok"]);

    } else {
        echo json_encode(["status" => "error", "msg" => "Token inválido"]);
    }
}
?>