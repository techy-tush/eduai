<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: student/dashboard.php");
    exit;
}
?>

<!doctype html>
<html>

<head>

<meta charset="utf-8">

<title>Login | EduAI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>

body{

background:#eef3ff;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

}

.login-card{

width:430px;

border:none;

border-radius:20px;

box-shadow:0 10px 40px rgba(0,0,0,.08);

}

</style>

</head>

<body>

<div class="card login-card">

<div class="card-body p-5">

<h2 class="fw-bold text-center">

🎓 EduAI

</h2>

<p class="text-center text-muted">

Welcome Back

</p>

<div class="mb-3">

<label>Email</label>

<input
id="email"
type="email"
class="form-control">

</div>

<div class="mb-4">

<label>Password</label>

<input
id="password"
type="password"
class="form-control">

</div>

<button
id="loginBtn"
class="btn btn-primary w-100">

Login

</button>

<div class="text-center mt-4">

<a href="register.php">

Create Account

</a>

</div>

</div>

</div>

<script>

document.getElementById("loginBtn").onclick=async()=>{

const form=new FormData();

form.append("email",email.value);

form.append("password",password.value);

const res=await fetch("api/login.php",{

method:"POST",

body:form

});

const data=await res.json();

if(data.status){

location.href="student/dashboard.php";

}else{

alert(data.message);

}

}

</script>

</body>

</html>