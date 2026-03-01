<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SESSION['role'] !== "admin") {
    die("Access Denied");
}

require_once("../config/db.php");

$department_id = $_SESSION['department_id'];

$stmt = $conn->prepare("SELECT * FROM complaints WHERE department_id = ?");
$stmt->bind_param("i", $department_id);
$stmt->execute();
$result = $stmt->get_result();

$complaints = [];
while($row = $result->fetch_assoc()){
    $complaints[] = $row;
}

$total = count($complaints);
$pending = 0;
$inprogress = 0;
$resolved = 0;

foreach($complaints as $c){
    if($c['status'] === 'Pending') $pending++;
    if($c['status'] === 'In Progress') $inprogress++;
    if($c['status'] === 'Resolved') $resolved++;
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
    .topbar{height:64px;background:var(--accent);color:#fff;display:flex;align-items:center;padding:0 20px}
    .topbar .brand{display:flex;align-items:center;gap:12px;font-weight:700;font-size:20px}
    .topbar .actions{margin-left:auto}
    .topbar .btn{background:#fff;color:#111;border-radius:10px;padding:8px 12px;border:none;cursor:pointer}
    .container{max-width:1100px;margin:20px auto;padding:0 20px}
    h1{font-size:28px;margin:8px 0}
    p.lead{color:var(--muted);margin-top:6px}

    .cards{display:flex;gap:16px;margin:18px 0}
    .card{flex:1;background:var(--card);padding:18px;border-radius:12px;box-shadow:0 6px 18px rgba(2,6,23,.04);display:flex;justify-content:space-between;align-items:center}
    .card .label{color:var(--muted)}
    .card .num{font-size:24px;font-weight:800}

    .panel{background:var(--card);border-radius:12px;padding:18px;box-shadow:0 6px 18px rgba(2,6,23,.04);margin-top:18px}
    .complaint{display:flex;gap:12px;padding:14px;border-radius:10px;border:1px solid #f1f3f5;margin-bottom:12px;align-items:flex-start}
    .icon{width:56px;height:56px;border-radius:10px;background:#eef3fb;display:flex;align-items:center;justify-content:center;font-size:24px}
    .c-body{flex:1}
    .c-head{display:flex;justify-content:space-between;align-items:center}
    .c-title{font-weight:700;margin:0}
    .meta{color:var(--muted);font-size:13px;margin-top:8px}
    .c-desc{margin-top:10px;color:#374151}
    .controls{display:flex;gap:8px;align-items:center}
    select.input{padding:8px;border-radius:8px;border:1px solid #e6eef7}
    .view-btn{background:transparent;border:1px solid #e6eef7;padding:8px 12px;border-radius:8px;cursor:pointer}

    @media(max-width:900px){.cards{flex-direction:column}}
  </style>
</head>
<body>
  <div class="topbar">
    <div class="brand">🏛️ Admin Panel</div>
    <div class="actions">
      <button class="btn ghost" onclick="window.location.href='../actions/logout.php'">Logout</button>
    </div>
  </div>

  <main class="container">
        <h1>Admin Dashboard</h1>
        <p class="lead">Manage and resolve citizen complaints | Department: <?php echo htmlspecialchars($_SESSION['department_name']); ?> |
Admin: <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>

        <div class="cards">
          <div class="card"><div>
            <div class="label">Total</div>
            <div class="num"><?php echo $total; ?></div>
          </div><div>📋</div></div>

          <div class="card"><div>
            <div class="label">Pending</div>
            <div class="num"><?php echo $pending; ?></div>
          </div><div>⏳</div></div>

          <div class="card"><div>
            <div class="label">In Progress</div>
            <div class="num"><?php echo $inprogress; ?></div>
          </div><div>🔄</div></div>

          <div class="card"><div>
            <div class="label">Resolved</div>
            <div class="num"><?php echo $resolved; ?></div>
          </div><div>✅</div></div>
        </div>

        <section class="panel">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h2 style="margin:0">All Complaints</h2>
            <div>
              <select id="filterStatus" class="input">
                <option value="all">All Status</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Resolved">Resolved</option>
              </select>
            </div>
          </div>

          <div>
            <?php if(count($complaints) == 0): ?>
                <p>No complaints found.</p>
            <?php else: ?>
                <?php foreach($complaints as $c): ?>
                    <div class="complaint">
                        <div class="icon">📍</div>
                        <div class="c-body">
                            <div class="c-head">
                                <div>
                                    <div class="c-title">
                                        <?php echo htmlspecialchars($c['title']); ?>
                                    </div>
                                    <div class="meta">
                                        ID: <?php echo $c['complaint_id']; ?> |
                                        <?php echo $c['created_at']; ?>
                                    </div>
                                </div>

                                <div class="controls">
                                    <form method="POST" action="../actions/update_status.php">
                                        <input type="hidden" name="complaint_id"
                                              value="<?php echo $c['complaint_id']; ?>">

                                        <select name="status" class="input">
                                            <option <?php if($c['status']=="Pending") echo "selected"; ?>>
                                                Pending
                                            </option>
                                            <option <?php if($c['status']=="In Progress") echo "selected"; ?>>
                                                In Progress
                                            </option>
                                            <option <?php if($c['status']=="Resolved") echo "selected"; ?>>
                                                Resolved
                                            </option>
                                        </select>

                                        <button type="submit" class="view-btn">
                                            Update
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="meta">📍 <?php echo htmlspecialchars($c['location']); ?></div>
                            <div class="c-desc"><?php echo htmlspecialchars($c['description']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            </div>
        </section>
      </main>

      <!-- detail modal -->
      <div id="modal" style="display:none;position:fixed;inset:0;background:rgba(3,7,18,.4);align-items:center;justify-content:center;padding:20px">
        <div style="background:#fff;padding:18px;border-radius:10px;max-width:680px;width:100%" id="modalCard">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <h3 style="margin:0">Complaint Details</h3>
            <button id="closeModal" class="view-btn">Close</button>
          </div>
          <div id="modalBody" style="margin-top:12px"></div>
        </div>
      </div>

      <script>
        // event wiring
        document.addEventListener('DOMContentLoaded', ()=>{
          document.getElementById('filterStatus').addEventListener('change',()=> render());
          document.getElementById('closeModal').addEventListener('click',()=>{ document.getElementById('modal').style.display='none'; });

        });
      </script>
    </body>
    </html>