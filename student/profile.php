<?php

require_once "../includes/auth.php";
requireLogin();

$user = currentUser();

require_once "../includes/database.php";

$stmt = $pdo->prepare("
SELECT *
FROM learning_profile
WHERE user_id=?
");

$stmt->execute([$user['id']]);

$profile = $stmt->fetch(PDO::FETCH_ASSOC);

include "../includes/header.php";
?>

<div class="sidebar">

<div class="logo">🎓 EduAI</div>

<a href="dashboard.php">Dashboard</a>
<a href="chatbot.php">AI Tutor</a>
<a href="quiz.php">Quiz</a>
<a class="active" href="profile.php">Learning Profile</a>

</div>

<div class="main">

<div class="card p-4">

<h3>Learning Profile</h3>

<hr>

<div class="mb-3">

<label>Current Subject</label>

<select id="subject" class="form-select">

<option <?=($user['current_subject']=="Data Structures")?"selected":""?>>
Data Structures
</option>

<option <?=($user['current_subject']=="Python")?"selected":""?>>
Python
</option>

<option <?=($user['current_subject']=="Java")?"selected":""?>>
Java
</option>

<option <?=($user['current_subject']=="DBMS")?"selected":""?>>
DBMS
</option>

<option <?=($user['current_subject']=="Operating System")?"selected":""?>>
Operating System
</option>

<option <?=($user['current_subject']=="Computer Networks")?"selected":""?>>
Computer Networks
</option>

</select>

</div>

<div class="mb-3">

<label>Preferred Language</label>

<select id="language" class="form-select">

<option <?=($profile['preferred_language']??'')=="English"?"selected":""?>>
English
</option>

<option <?=($profile['preferred_language']??'')=="Hindi"?"selected":""?>>
Hindi
</option>

<option <?=($profile['preferred_language']??'')=="Hinglish"?"selected":""?>>
Hinglish
</option>

</select>

</div>

<div class="mb-4">

<label>Difficulty</label>

<select id="difficulty" class="form-select">

<option <?=($profile['difficulty']??'')=="Easy"?"selected":""?>>
Easy
</option>

<option <?=($profile['difficulty']??'')=="Medium"?"selected":""?>>
Medium
</option>

<option <?=($profile['difficulty']??'')=="Hard"?"selected":""?>>
Hard
</option>

</select>

</div>

<button
id="saveProfile"
class="btn btn-primary">

Save Changes

</button>

</div>

</div>

<script>

document.getElementById("saveProfile").onclick=async()=>{

const form=new FormData();

form.append("current_subject",subject.value);

form.append("language",language.value);

form.append("difficulty",difficulty.value);

const res=await fetch("../api/update_profile.php",{

method:"POST",

body:form

});

const data=await res.json();

alert(data.message);

}

</script>

<?php include "../includes/footer.php"; ?>