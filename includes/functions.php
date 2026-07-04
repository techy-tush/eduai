<?php

require_once "database.php";

// function saveMessage($userId,$role,$message,$subject="General"){

// global $pdo;

// $stmt=$pdo->prepare("

// INSERT INTO chat_history

// (user_id,role,subject,question)

// VALUES(?,?,?,?)

// ");

// $stmt->execute([

// $userId,

// $role,

// $subject,

// $message

// ]);

// }

function saveMessage($userId, $role, $message, $subject = "General")
{
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO chat_history
        (user_id, role, subject, message)
        VALUES (?, ?, ?, ?)
    ");

    return $stmt->execute([
        $userId,
        $role,
        $subject,
        $message
    ]);
}


// function saveReply($userId,$reply,$subject="General"){

// global $pdo;

// $stmt=$pdo->prepare("

// INSERT INTO chat_history

// (user_id,role,subject,answer)

// VALUES(?,?,?,?)

// ");

// $stmt->execute([

// $userId,

// 'assistant',

// $subject,

// $reply

// ]);

// }

// function getHistory($userId,$limit=10){

// global $pdo;

// $stmt=$pdo->prepare("

// SELECT *

// FROM chat_history

// WHERE user_id=?

// ORDER BY id DESC

// LIMIT $limit

// ");

// $stmt->execute([$userId]);

// return array_reverse($stmt->fetchAll());

// }


function getHistory($userId, $limit = 20)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT role, message
        FROM chat_history
        WHERE user_id = ?
        ORDER BY id DESC
        LIMIT $limit
    ");

    $stmt->execute([$userId]);

    return array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));
}