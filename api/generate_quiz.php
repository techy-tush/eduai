<?php

session_start();

header("Content-Type: application/json");

require_once "../includes/openai.php";
require_once "../includes/prompt_builder.php";

if(!isset($_SESSION['user_id'])){
    exit(json_encode([
        "status"=>false,
        "message"=>"Login required."
    ]));
}

$userId=$_SESSION['user_id'];

$subject=$_POST['subject'] ?? "";
$topic=$_POST['topic'] ?? "";
$difficulty=$_POST['difficulty'] ?? "Easy";
$total=$_POST['total'] ?? 5;

$system=buildPrompt($userId);

$userPrompt="

Generate {$total} multiple choice questions.

Subject:
{$subject}

Topic:
{$topic}

Difficulty:
{$difficulty}

Return ONLY valid JSON.

Format:

[
{
\"question\":\"\",
\"options\":[
\"A\",
\"B\",
\"C\",
\"D\"
],
\"answer\":1
}
]

";

$ai=new OpenAI();

$result=$ai->ask($system,$userPrompt);

$text="";

if(isset($result['output'])){

foreach($result['output'] as $item){

foreach($item['content'] as $content){

if(isset($content['text'])){

$text.=$content['text'];

}

}

}

}

echo json_encode([
"status"=>true,
"quiz"=>$text
]);