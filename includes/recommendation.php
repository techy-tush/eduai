<?php

function generateRecommendation($score)
{

if($score>=80){

return "Start Advanced Topics";

}

if($score>=60){

return "Practice Medium Level Questions";

}

return "Revise Fundamentals Before Moving Ahead";

}