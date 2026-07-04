<?php
session_start();

if(isset($_SESSION['user_id']))
{
    header("Location: student/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>EduAI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>

body{

background:#EEF5FF;

font-family:Inter;

}

.hero{

padding:120px 0;

}

.card{

border:none;

border-radius:18px;

}

</style>

</head>

<body>

<div class="container hero">

<div class="row align-items-center">

<div class="col-lg-6">

<h1 class="display-4 fw-bold">

Learn Smarter with AI

</h1>

<p class="lead">

Your Intelligent Adaptive Learning Assistant

</p>

<a href="login.php"
class="btn btn-primary btn-lg">

Login

</a>

<a href="register.php"
class="btn btn-outline-primary btn-lg">

Register

</a>

</div>

<div class="col-lg-6 text-center">

<img
src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900"
class="img-fluid rounded">

</div>

</div>

</div>

</body>

</html>