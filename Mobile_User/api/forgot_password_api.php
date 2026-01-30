<?php
header('Content-Type: application/json');
include '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data['email'] ?? '');

if (!$email) {
    echo json_encode([
        "success" => false,
        "message" => "Email is required"
    ]);
    exit;
}

/* =========================
   CHECK USER EMAIL
========================= */
$stmt = $conn->prepare("SELECT id, first_name FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode([
        "success" => false,
        "message" => "Email not found"
    ]);
    exit;
}

/* =========================
   GENERATE RESET TOKEN
========================= */
$token = bin2hex(random_bytes(32));
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

/* =========================
   SAVE TOKEN
========================= */
$stmt = $conn->prepare("
    UPDATE users 
    SET reset_token=?, reset_expires=? 
    WHERE id=?
");
$stmt->execute([$token, $expires, $user['id']]);

/* =========================
   SEND EMAIL (MailHog)
========================= */
$reset_link = "http://localhost/Mobile_User/public/reset_password.php?token=$token";

$subject = "Password Reset Request";
$message = "Hi {$user['first_name']},

You requested to reset your password.

Click the link below:
$reset_link

This link expires in 1 hour.

Mobile User Team";

$headers = "From: Mobile User <no-reply@mobileuser.test>";

mail($email, $subject, $message, $headers);

/* =========================
   RESPONSE
========================= */
echo json_encode([
    "success" => true,
    "message" => "Password reset email sent"
]);
