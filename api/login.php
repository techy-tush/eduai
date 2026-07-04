<?php

session_start();

require_once "../includes/database.php";

header("Content-Type: application/json");

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user){

    echo json_encode([
        "status"=>false,
        "message"=>"Email not found."
    ]);

    exit;

}

if(!password_verify($password,$user['password'])){

    echo json_encode([
        "status"=>false,
        "message"=>"Incorrect password."
    ]);

    exit;

}

$_SESSION['user_id']=$user['id'];

$pdo->prepare("UPDATE users SET last_login=NOW() WHERE id=?")
    ->execute([$user['id']]);

echo json_encode([
    "status"=>true
]);