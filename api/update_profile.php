<?php

session_start();

header("Content-Type: application/json");

require_once "../includes/database.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status"=>false,
        "message"=>"Please login."
    ]);
    exit;
}

$userId = $_SESSION['user_id'];

$currentSubject = $_POST['current_subject'] ?? '';
$language = $_POST['language'] ?? 'English';
$difficulty = $_POST['difficulty'] ?? 'Easy';

$pdo->prepare("
UPDATE users
SET current_subject=?
WHERE id=?
")->execute([
    $currentSubject,
    $userId
]);

$check = $pdo->prepare("
SELECT id
FROM learning_profile
WHERE user_id=?
");

$check->execute([$userId]);

if($check->rowCount()){

    $pdo->prepare("
    UPDATE learning_profile
    SET
    preferred_language=?,
    difficulty=?
    WHERE user_id=?
    ")->execute([
        $language,
        $difficulty,
        $userId
    ]);

}else{

    $pdo->prepare("
    INSERT INTO learning_profile
    (
        user_id,
        preferred_language,
        difficulty
    )
    VALUES
    (
        ?,
        ?,
        ?
    )
    ")->execute([
        $userId,
        $language,
        $difficulty
    ]);

}

echo json_encode([
    "status"=>true,
    "message"=>"Profile updated successfully."
]);