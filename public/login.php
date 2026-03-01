<?php
if(isset($_GET['error'])){
    echo "<script>alert('Invalid mobile or password');</script>";
}

if(isset($_GET['registered'])){
    echo "<script>alert('Account created successfully! Please login.');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Citizen Login - Civic Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif;}
body{background:#f4f6f9;}

/* top tricolor strip */
.topbar{
height:6px;
background:linear-gradient(to right,#ff9933,#fff,#138808);
}

/* header */
header{
background:#1f3c88;
color:#fff;
display:flex;
align-items:center;
gap:12px;
padding:16px 40px;
}
header img{width:42px;}
header h1{font-size:22px;font-weight:600;}

.container{max-width:720px;margin:48px auto;padding:0 20px}
.card{
background:#fff;
border-radius:16px;
padding:36px 36px 28px;
text-align:center;
box-shadow:0 12px 40px rgba(17,24,39,.06);
transition:.25s;
}

.form-row{display:flex;flex-direction:column;gap:18px;max-width:460px;margin:18px auto}
.input{padding:14px 16px;border:1px solid #eef2f7;border-radius:12px;font-size:16px;background:#fbfdff}
.btn{display:inline-block;padding:12px 20px;border-radius:10px;color:#fff;text-decoration:none;font-size:15px;font-weight:600;}
.btn.full{display:block;width:100%;}
.label{display:block;text-align:left;font-size:13px;color:#445; margin-bottom:6px}
.avatar{width:72px;height:72px;border-radius:50%;background:linear-gradient(180deg,#6d3ea8,#4a2a7a);color:#fff;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;font-size:34px}
.demo-box{background:#eef6ff;border:1px solid #d7e9ff;padding:14px;border-radius:12px;text-align:left;color:#163f7a;margin:12px auto 18px;max-width:460px}
.demo-box strong{display:inline-block;margin-right:6px}
.blue{background:#1f3c88;}
.blue:hover{background:#162c63;}
.gray{background:#607087;opacity:.95}
.small{font-size:14px;color:#555;margin-top:10px}
.linkish{color:#1f3c88;text-decoration:none;font-weight:600;margin-left:6px}

.toggle{display:flex;gap:12px;justify-content:center;margin-bottom:18px}

.footer-note{font-size:13px;color:#666;margin-top:18px}

/* simple responsive */
@media (max-width:520px){.form-row{width:100%;padding:0 8px}}
</style>
</head>

<body>

<div class="topbar"></div>

<header>
<img src="https://upload.wikimedia.org/wikipedia/commons/5/55/Emblem_of_India.svg" alt="emblem">
<h1>Civic Issue Reporting System</h1>
</header>

<div class="container">
  <div style="text-align:left;max-width:720px;margin:6px auto 12px;padding:0 20px">
    <a id="returnHome" href="index.php" class="linkish">← Return to home</a>
  </div>
  <div class="card">
    <div class="avatar">👤</div>
    <h2>Citizen Login</h2>
    <p class="small">Register or login to report and track your complaints</p>


    <form id="loginForm" class="form-row" method="POST" action="../actions/login_action.php">
      <label class="label" for="loginEmail">Mobile Number</label>
      <input class="input" id="loginEmail" name="mobile" placeholder="Enter your 10-digit mobile number" />

      <label class="label" for="loginPass">Password</label>
      <input class="input" id="loginPass" name="password" type="password" placeholder="Enter your password" />

      <button type="submit" class="btn blue full" id="loginBtn">Login</button>
    </form>

    <div class="footer-note">Don't have an account? <a href="register.php" id="showRegister" class="linkish">Register</a></div>

  </div>
</div>

<script>
// Navigation handlers
const btnRegister = document.getElementById('showRegister');
const returnHome = document.getElementById('returnHome');
if(btnRegister) btnRegister.addEventListener('click', (e)=>{ e.preventDefault(); location.href='register.php'; });
if(returnHome) returnHome.addEventListener('click', (e)=>{ /* default href will handle navigation */ });

// Login form submit is handled inline (placeholder)
</script>

</body>
</html>
