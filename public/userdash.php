<?php 
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();    
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$complaints = [];
while($row = $result->fetch_assoc()){
    $complaints[] = $row;
}

$total = count($complaints);
$pending = 0;
$resolved = 0;

foreach ($complaints as $c) {
    if ($c['status'] === 'Pending' || $c['status'] === 'In Progress') {
        $pending++;
    }
    if ($c['status'] === 'Resolved') {
        $resolved++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>User Dashboard - Civic Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#f4f6f9;--accent:#1f3c88;--muted:#6b7280;--card:#fff}
    *{box-sizing:border-box}
    body{font-family:Poppins,system-ui,Arial;line-height:1.4;margin:0;background:var(--bg);color:#0f1724}
    .topbar{height:6px;background:linear-gradient(90deg,#ff9933,#fff,#138808)}
    header{padding:18px 28px;background:transparent}
    .header-inner{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .header-inner .left{min-width:0}
    .header-inner .right{display:flex;gap:8px;align-items:center}
    .container{max-width:1100px;margin:20px auto;padding:0 20px}
    h1{font-size:28px;margin:6px 0}
    p.lead{color:var(--muted);margin-top:6px}

    /* stats */
    .stats{display:flex;gap:18px;margin:18px 0 26px}
    .stat{flex:1;background:var(--card);padding:20px;border-radius:12px;box-shadow:0 6px 18px rgba(2,6,23,.06);display:flex;align-items:center;justify-content:space-between}
    .stat .num{font-size:22px;font-weight:700;color:var(--accent)}
    .stat .label{color:var(--muted)}

    .actions{display:flex;gap:12px;align-items:center;margin-bottom:18px}
    .btn{background:var(--accent);color:#fff;padding:12px 18px;border-radius:10px;border:none;cursor:pointer;font-weight:600}
    .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(31,60,136,.12)}

    /* complaints list */
    .panel{background:var(--card);border-radius:12px;padding:18px;box-shadow:0 6px 18px rgba(2,6,23,.04)}
    .complaint{display:flex;gap:16px;padding:16px;border-radius:10px;background:#fbfdff;border:1px solid #f0f3f7;margin-bottom:12px;align-items:flex-start}
    .icon{width:46px;height:46px;border-radius:10px;background:linear-gradient(180deg,#e6eefc,#fff);display:flex;align-items:center;justify-content:center;font-size:22px}
    .c-body{flex:1}
    .c-head{display:flex;justify-content:space-between;align-items:center}
    .c-title{font-weight:700;margin:0}
    .meta{color:var(--muted);font-size:13px;margin-top:8px}
    .c-desc{margin-top:10px;color:#374151}
    .status{padding:6px 10px;border-radius:999px;font-weight:600;font-size:13px}
    .status.pending{background:#fff7ed;color:#b45309;border:1px solid #ffedd5}
    .status.inprogress{background:#eff6ff;color:#055160;border:1px solid #dbeafe}
    .status.resolved{background:#ecfdf5;color:#166534;border:1px solid #bbf7d0}

    /* modal */
    .modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(3,7,18,.4);padding:20px}
    .modal.open{display:flex}
    .modal-card{width:100%;max-width:640px;background:var(--card);border-radius:12px;padding:20px}
    .form-row{margin-bottom:12px}
    .input,textarea,select{width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef7}
    textarea{min-height:96px;resize:vertical}
    .right{display:flex;gap:8px;justify-content:flex-end;margin-top:8px}

    @media(max-width:720px){.stats{flex-direction:column}}
  </style>
</head>
<body>
  <div class="topbar"></div>
  <header>
    <div class="container header-inner">
      <div class="left">
        <h1>Welcome, <?php echo $_SESSION['user_name']; ?>! <span style="font-size:20px">👋</span></h1>
        <p class="lead">Track your complaints and report new issues</p>
      </div>
      <div class="right">
        <button class="btn ghost" onclick="window.location.href='../actions/logout.php'">Logout</button>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="stats">
      <div class="stat"><div>
        <div class="label">Total Complaints</div>
        <div class="num"><?php echo $total; ?></div>
      </div><div>📋</div></div>

      <div class="stat"><div>
        <div class="label">Pending</div>
        <div class="num"><?php echo $pending; ?></div>
      </div><div>⏳</div></div>

      <div class="stat"><div>
        <div class="label">Resolved</div>
        <div class="num"><?php echo $resolved; ?></div>
      </div><div>✅</div></div>
    </div>

    <div class="actions">
      <button class="btn" id="btnOpen">＋  Report New Issue</button>
    </div>

    <section style="margin-top:8px">
      <h2 style="margin:0 0 12px">Your Complaints</h2>
      
      <div class="panel">
      <?php if(count($complaints) == 0): ?>
          <p>No complaints yet.</p>
      <?php else: ?>
          <?php foreach($complaints as $c): ?>
              <div class="complaint">
                  <div class="icon">📍</div>
                  <div class="c-body">
                      <div class="c-head">
                          <div>
                              <div class="c-title"><?php echo htmlspecialchars($c['title']); ?></div>
                              <div class="meta">ID: <?php echo $c['complaint_id']; ?> |
                              <?php echo $c['created_at']; ?></div>
                          </div>
                          <div>
                              <span class="status <?php echo strtolower(str_replace(' ','',$c['status'])); ?>">
                                  <?php echo $c['status']; ?>
                              </span>
                          </div>
                      </div>
                      <div class="c-desc"><?php echo htmlspecialchars($c['description']); ?></div>
                      <div class="meta">📍 <?php echo htmlspecialchars($c['location']); ?></div>
                  </div>
              </div>
          <?php endforeach; ?>
      <?php endif; ?>
      </div>
    </section>
  </main>

  <!-- Modal -->
  <div class="modal" id="modal">
    <div class="modal-card">
      <h3 style="margin-top:0">Report New Issue</h3>
      <form id="form" method="POST" action="../actions/submit_complaint.php">
        <div class="form-row">
          <label class="label">Issue Type *</label>
          <select id="type" class="input" name="department_id" required>
            <option value="">Select issue type</option>
            <option value="1">Road</option>
            <option value="2">Garbage</option>
            <option value="3">Water</option>
            <option value="4">Election</option>
          </select>
        </div>
        <div class="form-row">
          <label class="label">Issue Title *</label>
          <input class="input" id="title" name="title" placeholder="Brief title of your complaint" required />
        </div>
        <div class="form-row">
          <label class="label">Location *</label>
          <input class="input" id="location" name="location" placeholder="Enter the location of the issue" required />
        </div>
        <div class="form-row">
          <label class="label">Description *</label>
          <textarea id="desc" name="description" placeholder="Provide detailed description of the issue..." required></textarea>
        </div>
        <div class="right">
          <button type="button" class="btn ghost" id="btnClose">Cancel</button>
          <button type="submit" class="btn">Submit Complaint</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // modal & form
    const modal = document.getElementById('modal');
    document.getElementById('btnOpen').addEventListener('click', ()=> modal.classList.add('open'))
    document.getElementById('btnClose').addEventListener('click', ()=> modal.classList.remove('open'))

  </script>
</body>
</html>
