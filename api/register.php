<?php

session_start();

require_once "../includes/database.php";

header("Content-Type: application/json");

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];

if (!$name || !$email || !$password) {

    echo json_encode([
        "status" => false,
        "message" => "All fields required."
    ]);

    exit;
}

$check = $pdo->prepare("SELECT id FROM users WHERE email=?");
$check->execute([$email]);

if ($check->rowCount()) {

    echo json_encode([
        "status" => false,
        "message" => "Email already exists."
    ]);

    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
INSERT INTO users
(name,email,password)
VALUES(?,?,?)
");

$stmt->execute([
    $name,
    $email,
    $hash
]);

echo json_encode([
    "status" => true
]);