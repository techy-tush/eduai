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

<title>Register | EduAI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#eef3ff;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

}

.card{

width:500px;

border:none;

border-radius:20px;

box-shadow:0 10px 40px rgba(0,0,0,.08);

}

</style>

</head>

<body>

<div class="card">

<div class="card-body p-5">

<h2 class="text-center">

Create Account

</h2>

<div class="mb-3">

<input
id="name"
placeholder="Full Name"
class="form-control">

</div>

<div class="mb-3">

<input
id="email"
placeholder="Email"
class="form-control">

</div>

<div class="mb-3">

<input
id="password"
type="password"
placeholder="Password"
class="form-control">

</div>

<button
id="registerBtn"
class="btn btn-primary w-100">

Register

</button>

</div>

</div>

<script>

document.getElementById("registerBtn").onclick=async()=>{

const form=new FormData();

form.append("name",name.value);

form.append("email",email.value);

form.append("password",password.value);

const res=await fetch("api/register.php",{

method:"POST",

body:form

});

const data=await res.json();

if(data.status){

location.href="login.php";

}else{

alert(data.message);

}

}

</script>

</body>

</html>