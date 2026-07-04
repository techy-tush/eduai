<?php

require_once "../includes/auth.php";

requireLogin();

$user=currentUser();

include "../includes/header.php";

?>

<div class="sidebar">

<div class="logo">🎓 EduAI</div>

<a href="dashboard.php">Dashboard</a>

<a href="chatbot.php">AI Tutor</a>

<a class="active">Quiz</a>

<a href="profile.php">Profile</a>

</div>

<div class="main">

<div class="card p-4">

<h3>

AI Quiz Generator

</h3>

<hr>

<div class="row">

<div class="col-md-6">

<label>

Subject

</label>

<select
id="subject"
class="form-select">

<option>Python</option>

<option>Data Structures</option>

<option>DBMS</option>

<option>Java</option>

<option>Operating System</option>

</select>

</div>

<div class="col-md-6">

<label>

Topic

</label>

<input
id="topic"
class="form-control"
placeholder="Example: Functions">

</div>

</div>

<div class="row mt-3">

<div class="col-md-4">

<label>

Difficulty

</label>

<select
id="difficulty"
class="form-select">

<option>Easy</option>

<option>Medium</option>

<option>Hard</option>

</select>

</div>

<div class="col-md-4">

<label>

Questions

</label>

<select
id="total"
class="form-select">

<option>5</option>

<option>10</option>

<option>15</option>

</select>

</div>

</div>

<button
id="generateQuiz"
class="btn btn-primary mt-4">

Generate Quiz

</button>

<hr>

<div id="quizContainer">

</div>

</div>

</div>

<script>