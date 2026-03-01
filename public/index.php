<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Civic Issue Portal</title>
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

/* hero */
.hero{
text-align:center;
padding:45px 20px 10px;
}
.hero h2{color:#1f3c88;font-size:34px;margin-bottom:8px;}
.hero p{color:#555;}

/* grid */
.grid{
max-width:1100px;
margin:30px auto 60px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:28px;
padding:0 20px;
}

/* cards */
.card{
background:#fff;
border-radius:14px;
padding:26px;
text-align:center;
box-shadow:0 6px 18px rgba(0,0,0,.08);
transition:.25s;
}
.card:hover{
transform:translateY(-6px);
box-shadow:0 12px 28px rgba(0,0,0,.15);
}
.card img{
width:70px;
margin-bottom:12px;
}
.emoji{font-size:54px;margin-bottom:12px;line-height:1}
.display{display:inline-block;padding:10px 18px;border-radius:6px;color:#fff;font-size:14px;font-weight:600;opacity:.65}
.card h3{
font-size:18px;
margin-bottom:8px;
color:#222;
}
.card p{
font-size:14px;
color:#666;
margin-bottom:16px;
}

/* buttons */
.btn{
display:inline-block;
padding:10px 18px;
border-radius:6px;
color:#fff;
text-decoration:none;
font-size:14px;
font-weight:600;
}
.blue{background:#1f3c88;}
.blue:hover{background:#162c63;}
.red{background:#c62828;}
.red:hover{background:#8e1b1b;}

/* auth (login) area */
.auth-grid{max-width:760px;margin:18px auto 60px;display:flex;gap:28px;justify-content:center;padding:0 20px}
.card.large{padding:36px;border-radius:16px;flex:1;max-width:340px}
.card.large .emoji{font-size:60px;margin-bottom:12px}
.card.large img{width:90px;height:auto;margin-bottom:12px}
.btn.large{padding:14px 22px;font-size:16px}

/* footer */
footer{
background:#1f3c88;
color:#fff;
text-align:center;
padding:18px;
font-size:14px;
}
</style>
</head>

<body>

<div class="topbar"></div>

<header>
<img src="https://upload.wikimedia.org/wikipedia/commons/5/55/Emblem_of_India.svg">
<h1>Civic Issue Reporting System</h1>
</header>

<section class="hero">
<h2>Public Grievance Portal</h2>
<p>Report Road, Garbage and Voter related issues</p>
</section>

<div class="grid">

<!-- ROAD -->
<div class="card">
<div class="emoji">🛣️</div>
<h3>Road Issues</h3>
<p>Potholes, highway damage, road safety problems</p>
</div>

<!-- GARBAGE -->
<div class="card">
<div class="emoji">🗑️</div>
<h3>Garbage</h3>
<p>Dustbin overflow and waste complaints</p>
</div>

<!-- WATER -->
<div class="card">
  <div class="emoji">💧</div>
  <h3>Water Supply</h3>
  <p>Water leakage, supply issues, pipeline damage complaints</p>
</div>

<!-- VOTER -->
<div class="card">
<img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png">
<h3>Voter Services</h3>
<p>ID correction, registration, status</p>
</div>

</div>

<!-- Login / Admin area placed below the main three -->
<div class="auth-grid">
	<div class="card large">
		<img src="https://cdn-icons-png.flaticon.com/512/847/847969.png">
		<h3>Citizen Login</h3>
		<p>Register and track complaints</p>
		<a href="login.php" class="btn blue large" onclick="location.href='login.php'">Login/Register</a>
	</div>

	<div class="card large">
		<img src="https://cdn-icons-png.flaticon.com/512/3064/3064197.png">
		<h3>Admin Login</h3>
		<p>Manage and resolve issues</p>
		<a href="adminlog.php" class="btn red large" onclick="location.href='adminlog.php'">Admin Panel</a>
	</div>

</div>

<footer>
© 2026 Civic Portal
</footer>

</body>
</html>
