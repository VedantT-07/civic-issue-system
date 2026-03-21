<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlog.php");
    exit();
}

if ($_SESSION['role'] !== "admin") {
    die("Access Denied");
}

require_once("../config/db.php");

$department_id = $_SESSION['department_id'];

$stmt = $conn->prepare("SELECT * FROM complaints WHERE department_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $department_id);
$stmt->execute();
$result = $stmt->get_result();

$complaints = [];
while($row = $result->fetch_assoc()){
    $complaints[] = $row;
}

$total      = count($complaints);
$pending    = 0;
$inprogress = 0;
$resolved   = 0;

foreach($complaints as $c){
    if($c['status'] === 'Pending')     $pending++;
    if($c['status'] === 'In Progress') $inprogress++;
    if($c['status'] === 'Resolved')    $resolved++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard - Civic Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#f6f7f9;--accent:#d9302a;--muted:#6b7280;--card:#fff}
    *{box-sizing:border-box}
    body{font-family:Poppins,system-ui,Arial;line-height:1.4;margin:0;background:var(--bg);color:#0f1724}
    .topbar{height:6px;background:linear-gradient(90deg,#ff9933,#fff,#138808)}
    .navbar{height:58px;background:var(--accent);color:#fff;display:flex;align-items:center;padding:0 20px}
    .navbar .brand{font-weight:700;font-size:20px}
    .navbar .actions{margin-left:auto}
    .navbar .btn{background:#fff;color:#111;border-radius:10px;padding:8px 14px;border:none;cursor:pointer;font-weight:600}
    .container{max-width:1100px;margin:20px auto;padding:0 20px}
    h1{font-size:26px;margin:6px 0}
    p.lead{color:var(--muted);margin-top:4px;font-size:14px}
    .cards{display:flex;gap:16px;margin:18px 0}
    .card{flex:1;background:var(--card);padding:18px;border-radius:12px;box-shadow:0 6px 18px rgba(2,6,23,.04);display:flex;justify-content:space-between;align-items:center}
    .card .label{color:var(--muted);font-size:13px}
    .card .num{font-size:24px;font-weight:800}
    .panel{background:var(--card);border-radius:12px;padding:18px;box-shadow:0 6px 18px rgba(2,6,23,.04);margin-top:18px}
    .filters{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}
    .input{padding:8px 12px;border-radius:8px;border:1px solid #e6eef7;font-family:Poppins,sans-serif;font-size:14px}
    .complaint{display:flex;gap:12px;padding:14px;border-radius:10px;border:1px solid #f1f3f5;margin-bottom:12px;align-items:flex-start}
    .complaint-icon{width:46px;height:46px;border-radius:10px;background:#eef3fb;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
    .c-body{flex:1}
    .c-head{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;flex-wrap:wrap}
    .c-title{font-weight:700;margin:0}
    .meta{color:var(--muted);font-size:13px;margin-top:6px}
    .c-desc{margin-top:8px;color:#374151;font-size:14px}
    .controls{display:flex;gap:8px;align-items:center;flex-shrink:0}
    .update-btn{background:var(--accent);color:#fff;border:none;padding:8px 14px;border-radius:8px;cursor:pointer;font-weight:600;font-size:13px}
    .complaint-img{max-width:220px;border-radius:8px;border:1px solid #e6eef7;margin-top:10px;display:block}
    .status{padding:5px 10px;border-radius:999px;font-weight:600;font-size:12px}
    .status.pending{background:#fff7ed;color:#b45309;border:1px solid #ffedd5}
    .status.inprogress{background:#eff6ff;color:#055160;border:1px solid #dbeafe}
    .status.resolved{background:#ecfdf5;color:#166534;border:1px solid #bbf7d0}
    @media(max-width:900px){.cards{flex-direction:column}}
  </style>
</head>
<body>
  <div class="topbar"></div>
  <div class="navbar">
    <div class="brand">🏛️ Admin Panel</div>
    <div class="actions">
      <button class="btn" onclick="window.location.href='../actions/logout.php'">Logout</button>
    </div>
  </div>

  <main class="container">
    <h1>Admin Dashboard</h1>
    <p class="lead">
      Department: <strong><?php echo htmlspecialchars($_SESSION['department_name']); ?></strong>
      &nbsp;|&nbsp; Admin: <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong>
    </p>

    <!-- Stats -->
    <div class="cards">
      <div class="card">
        <div><div class="label">Total</div><div class="num"><?php echo $total; ?></div></div>
        <div>📋</div>
      </div>
      <div class="card">
        <div><div class="label">Pending</div><div class="num"><?php echo $pending; ?></div></div>
        <div>⏳</div>
      </div>
      <div class="card">
        <div><div class="label">In Progress</div><div class="num"><?php echo $inprogress; ?></div></div>
        <div>🔄</div>
      </div>
      <div class="card">
        <div><div class="label">Resolved</div><div class="num"><?php echo $resolved; ?></div></div>
        <div>✅</div>
      </div>
    </div>

    <!-- Complaints Panel -->
    <section class="panel">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px">
        <h2 style="margin:0">All Complaints</h2>
        <div class="filters">
          <select id="filterStatus" class="input" onchange="applyFilters()">
            <option value="all">All Status</option>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Resolved">Resolved</option>
          </select>

          <select id="filterCity" class="input" onchange="applyFilters()">
            <option value="all">All Cities</option>
            <?php
              $cities = $conn->query("SELECT * FROM cities ORDER BY city_name");
              while($city = $cities->fetch_assoc()):
            ?>
              <option value="<?php echo htmlspecialchars($city['city_name']); ?>">
                <?php echo htmlspecialchars($city['city_name']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div id="complaintsList">
        <?php if(count($complaints) == 0): ?>
          <p>No complaints found for your department.</p>
        <?php else: ?>
          <?php foreach($complaints as $c): ?>
            <div class="complaint"
                 data-status="<?php echo htmlspecialchars($c['status']); ?>"
                 data-city="<?php echo htmlspecialchars($c['city']); ?>">

              <div class="complaint-icon">📍</div>
              <div class="c-body">
                <div class="c-head">
                  <div>
                    <div class="c-title"><?php echo htmlspecialchars($c['title']); ?></div>
                    <div class="meta">
                      ID: <?php echo $c['complaint_id']; ?> | <?php echo $c['created_at']; ?>
                    </div>
                  </div>
                  <span class="status <?php echo strtolower(str_replace(' ','',$c['status'])); ?>">
                    <?php echo $c['status']; ?>
                  </span>
                </div>

                <div class="meta">
                  📍 <?php echo htmlspecialchars($c['location']); ?>
                  &nbsp;|&nbsp;
                  🏙️ <?php echo !empty($c['city']) ? htmlspecialchars($c['city']) : 'N/A'; ?>
                </div>

                <div class="c-desc"><?php echo htmlspecialchars($c['description']); ?></div>

                <?php if(!empty($c['image_path'])): ?>
                  <img src="<?php echo htmlspecialchars($c['image_path']); ?>"
                       class="complaint-img" />
                <?php endif; ?>

                <!-- Update Status Form -->
                <form method="POST" action="../actions/update_status.php"
                      style="margin-top:12px;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                  <input type="hidden" name="complaint_id" value="<?php echo $c['complaint_id']; ?>">
                  <select name="status" class="input">
                    <option <?php if($c['status']==="Pending")    echo "selected"; ?>>Pending</option>
                    <option <?php if($c['status']==="In Progress") echo "selected"; ?>>In Progress</option>
                    <option <?php if($c['status']==="Resolved")   echo "selected"; ?>>Resolved</option>
                  </select>
                  <input class="input" name="remarks" placeholder="Remarks (optional)" style="flex:1;min-width:160px" />
                  <button type="submit" class="update-btn">Update</button>
                </form>

              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <script>
    function applyFilters() {
      const statusVal = document.getElementById('filterStatus').value;
      const cityVal   = document.getElementById('filterCity').value;

      document.querySelectorAll('.complaint').forEach(card => {
        const statusOk = statusVal === 'all' || card.dataset.status === statusVal;
        const cityOk   = cityVal === 'all'   || card.dataset.city === cityVal;
        card.style.display = (statusOk && cityOk) ? 'flex' : 'none';
      });
    }
  </script>
</body>
</html>