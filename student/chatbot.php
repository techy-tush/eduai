<?php

require_once "../includes/auth.php";

requireLogin();

$user = currentUser();


include '../includes/header.php';
?>

<div class="sidebar">

<div class="logo">🎓 EduAI</div>

<a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
<a class="active" href="chatbot.php"><i class="fa-solid fa-robot"></i> AI Tutor</a>
<a href="quiz.php"><i class="fa-solid fa-file-circle-question"></i> Quiz</a>
<a href="#"><i class="fa-solid fa-chart-line"></i> Progress</a>
<a href="#"><i class="fa-solid fa-clock-rotate-left"></i> History</a>
<a href="#"><i class="fa-solid fa-user"></i> Profile</a>

</div>

<div class="main">

<div class="card">

<div class="card-header bg-white">

<h4 class="mb-0">

🤖 EduAI Tutor

</h4>

</div>

<div class="card-body">

<div id="chatBox" class="chat-box">

<div class="message bot">

👋 Hello Tushar!

Ask me anything about programming, mathematics, DBMS, aptitude, networking or any academic topic.

</div>

</div>

<div class="mt-4">

<div class="input-group">

<input
id="userMessage"
type="text"
class="form-control form-control-lg"
placeholder="Ask your question...">

<button
id="sendBtn"
class="btn btn-primary">

<i class="fa-solid fa-paper-plane"></i>

</button>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/chat.js"></script>