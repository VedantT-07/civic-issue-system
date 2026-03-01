<?php
session_start();
// If already logged in as admin, go to dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admindash.php");
    exit();
}
if(isset($_GET['error'])){
    echo "<script>alert('Invalid admin credentials');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - Civic Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif}
body{background:#f4f6f9}
.topbar{height:6px;background:linear-gradient(to right,#ff9933,#fff,#138808)}
header{background:#1f3c88;color:#fff;display:flex;align-items:center;gap:12px;padding:16px 40px}
header img{width:42px}header h1{font-size:22px;font-weight:600}
.container{max-width:720px;margin:48px auto;padding:0 20px}
.card{background:#fff;border-radius:16px;padding:36px 36px 28px;text-align:center;box-shadow:0 12px 40px rgba(17,24,39,.06);transition:.25s}
.form-row{display:flex;flex-direction:column;gap:18px;max-width:460px;margin:18px auto}
.input{padding:14px 16px;border:1px solid #eef2f7;border-radius:12px;font-size:16px;background:#fbfdff}
.btn{display:inline-block;padding:12px 20px;border-radius:10px;color:#fff;text-decoration:none;font-size:15px;font-weight:600}
.btn.full{display:block;width:100%}
.label{display:block;text-align:left;font-size:13px;color:#445;margin-bottom:6px}
.avatar{width:72px;height:72px;border-radius:50%;background:linear-gradient(180deg,#f6b3a3,#ee5f4d);color:#fff;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;font-size:34px}
.demo-box{background:#fff1f1;border:1px solid #f5d0d0;padding:14px;border-radius:12px;text-align:left;color:#8a1f1f;margin:12px auto 18px;max-width:460px}
.demo-box strong{display:inline-block;margin-right:6px}
.red{background:#c62828}
.red:hover{background:#a21f1f}
.small{font-size:14px;color:#555;margin-top:10px}
.linkish{color:#1f3c88;text-decoration:none;font-weight:600;margin-left:6px}
.footer-note{font-size:13px;color:#666;margin-top:18px}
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
    <div class="avatar">👔</div>
    <h2>Admin Login</h2>
    <p class="small">Access the admin panel to manage and resolve citizen issues</p>

    <!-- demo credentials removed -->

    <form class="form-row" method="POST" action="../actions/admin_login_action.php">
      <label class="label" for="adminId">Email ID</label>
      <input class="input" id="adminId" name="email" placeholder="Enter your Email ID" />

      <label class="label" for="adminPass">Password</label>
      <input class="input" id="adminPass" name="password" type="password" placeholder="Enter your password" />

      <button type="submit" class="btn red full" id="adminBtn">Access Admin Panel</button>
    </form>

    <div class="footer-note">Not an admin? <a href="index.php" class="linkish">Return to home</a></div>
  </div>
</div>

</body>
</html>
