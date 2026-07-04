<?php

header("Content-Type: application/json");

require_once "../includes/database.php";
require_once "../includes/functions.php";
require_once "../includes/openai.php";

$message = trim($_POST['message'] ?? '');

if ($message == '') {

    echo json_encode([
        "status" => false
    ]);

    exit;

}

// $systemPrompt = "

// You are EduAI.

// You are an intelligent adaptive learning chatbot.

// Rules:

// 1. Explain concepts like a teacher.

// 2. Use headings.

// 3. Use bullet points.

// 4. Give real-world examples.

// 5. End every answer with one practice question.

// 6. If the user says quiz, generate MCQs.

// ";


require_once "../includes/prompt_builder.php";

$systemPrompt = buildPrompt($userId);

// Add current date for context
$systemPrompt .= "\nToday's Date: " . date('Y-m-d');

$ai = new OpenAI();

session_start();

if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status"=>false,
        "reply"=>"Please login first."
    ]);
    exit;
}

$userId = $_SESSION['user_id'];

saveMessage(
    $userId,
    "user",
    $message
);

// $result = $ai->ask($systemPrompt, $message);

$history=getHistory($userId);

$conversation="";

// foreach($history as $row){

// if($row['role']=="user"){

// $conversation.="User: ".$row['question']."\n";

// }else{

// $conversation.="Assistant: ".$row['answer']."\n";

// }

// }


foreach ($history as $row) {

    if ($row['role'] == "user") {
        $conversation .= "User: " . $row['message'] . "\n";
    } else {
        $conversation .= "Assistant: " . $row['message'] . "\n";
    }

}

$conversation.="User: ".$message;

$result=$ai->ask(

$systemPrompt,

$conversation

);

$text = "";



if(isset($result['output'])){

    foreach($result['output'] as $item){

        if(isset($item['content'])){

            foreach($item['content'] as $content){

                if(isset($content['text'])){

                    $text .= $content['text'];

                }

            }

        }

    }

}

saveMessage(
    $userId,
    "assistant",
    $text
);

echo json_encode([

    "status"=>true,

    "reply"=>$text

]);