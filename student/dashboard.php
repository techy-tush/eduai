<?php

require_once "../includes/auth.php";

requireLogin();

$user = currentUser();
include '../includes/header.php';
?>

<div class="sidebar">

<div class="logo">

🎓 EduAI

</div>

<a href="dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

<a href="chatbot.php">

<i class="fa-solid fa-robot"></i>

AI Tutor

</a>

<a href="quiz.php">

<i class="fa-solid fa-file-circle-question"></i>

Quiz

</a>

<a href="#">

<i class="fa-solid fa-chart-line"></i>

Progress

</a>

<a href="#">

<i class="fa-solid fa-clock-rotate-left"></i>

History

</a>

<a href="#">

<i class="fa-solid fa-user"></i>

Profile

</a>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

<div class="main">

<div class="row">

<div class="col-lg-12">

<h2>

Welcome <?= htmlspecialchars($user['name']) ?> 👋
</h2>

<p>

Your AI Learning Assistant

</p>

</div>

</div>

<div class="row mt-4">

<div class="col-md-3">

<div class="card stat-card">

<h6>

Today's Chats

</h6>

<h2>

12

</h2>

</div>

</div>

<div class="col-md-3">

<div class="card stat-card">

<h6>

Quiz Score

</h6>

<h2>

86%

</h2>

</div>

</div>

<div class="col-md-3">

<div class="card stat-card">

<h6>

Learning Level

</h6>

<h2>

Intermediate

</h2>

</div>

</div>

<div class="col-md-3">

<div class="card stat-card">

<h6>

Completed Topics

</h6>

<h2>

24

</h2>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-lg-8">

<div class="card p-4">

<h4>

Today's Recommendation

</h4>

<hr>

Study

<strong>

Functions & Recursion

</strong>

before moving to

<strong>

Dynamic Programming

</strong>

</div>

</div>

<div class="col-lg-4">

<div class="card p-4">

<canvas id="progressChart"></canvas>

</div>

</div>

</div>

</div>

<?php
include 'includes/footer.php';
?>