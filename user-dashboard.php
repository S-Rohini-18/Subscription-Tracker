<?php
session_start();

/* ---------- AUTH ---------- */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$displayName = $_SESSION['username'];
$user_id     = $_SESSION['user_id'];

/* ---------- DB ---------- */
include "db/database.php";

/* ---------- STATS ---------- */
$totalSubs = 0;
$monthlyCost = 0;

$sql = "SELECT COUNT(*), COALESCE(SUM(cost),0)
        FROM subscriptions WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $totalSubs, $monthlyCost);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$renewalsThisWeek = 0;
$sql2 = "SELECT COUNT(*) FROM subscriptions
         WHERE user_id = ?
         AND renewal_date BETWEEN CURDATE()
         AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
$stmt2 = mysqli_prepare($conn, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $user_id);
mysqli_stmt_execute($stmt2);
mysqli_stmt_bind_result($stmt2, $renewalsThisWeek);
mysqli_stmt_fetch($stmt2);
mysqli_stmt_close($stmt2);

$annualCost = $monthlyCost * 12;

/* ---------- SUBSCRIPTIONS ---------- */
$subscriptions = [];
$sql3 = "SELECT platform, plan, cost, from_date, to_date, renewal_date
         FROM subscriptions
         WHERE user_id = ?
         ORDER BY renewal_date ASC";
$stmt3 = mysqli_prepare($conn, $sql3);
mysqli_stmt_bind_param($stmt3, "i", $user_id);
mysqli_stmt_execute($stmt3);
$res = mysqli_stmt_get_result($stmt3);

while ($row = mysqli_fetch_assoc($res)) {
    $subscriptions[] = $row;
}
mysqli_stmt_close($stmt3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
/* ===== DATATABLE VISIBILITY ===== */
#subscriptionsTable {
    background:#fff;
    border-radius:12px;
    overflow:hidden;
}
#subscriptionsTable thead th {
    background:#f4f6fb;
    color:#212529;
    font-weight:600;
}
#subscriptionsTable tbody td {
    color:#212529;
    background:#fff;
}
#subscriptionsTable tbody tr:hover {
    background:#f1f4ff;
}
.dataTables_filter input {
    background:#fff!important;
    border:1px solid #ced4da!important;
    border-radius:6px;
    padding:6px 10px;
}
.dataTables_info {
    color:#212529;
}

/* ===== YEAR FILTER ===== */
.year-filter-container {
    background:#fff;
    padding:10px 12px;
    border-radius:12px;
    display:inline-flex;
    gap:6px;
    margin-bottom:12px;
}
.year-filter {
    background:#fff!important;
    color:#212529!important;
    border:1px solid #dee2e6!important;
}
.year-filter.btn-primary {
    background:#4f46e5!important;
    color:#fff!important;
}
</style>
</head>

<body>
<div class="dashboard-container">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h3><i class="fas fa-receipt me-2"></i></h3>
        <p class="small mb-0">Subscription Tracker</p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="user-dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="subscriptions.php"><i class="fas fa-stream"></i> Subscriptions</a></li>
        <li><a href="analytics.html"><i class="fas fa-chart-pie"></i> Analytics</a></li>
        <li><a href="settings.html"><i class="fas fa-cog"></i> Settings</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main-content">

<div class="header">
    <div>
        <h2>Dashboard</h2>
        <p class="text-muted">
            Welcome back, <strong><?php echo htmlspecialchars($displayName); ?></strong>
        </p>
    </div>
    <div class="user-profile">
        <div class="user-avatar"><?php echo strtoupper($displayName[0]); ?></div>
        <div>
            <div class="fw-bold" color="black"><?php echo htmlspecialchars($displayName); ?></div>

        </div>
    </div>
</div>

<!-- STATS -->
<div class="stats-cards">
    <div class="stat-card primary">
        <div class="stat-label">Active Subscriptions</div>
        <div class="stat-value"><?php echo $totalSubs; ?></div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">Monthly Cost</div>
        <div class="stat-value"><?php echo number_format($monthlyCost,2); ?></div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">Renewals This Week</div>
        <div class="stat-value"><?php echo $renewalsThisWeek; ?></div>
    </div>
    <div class="stat-card success">
        <div class="stat-label">Estimated Annual Cost</div>
        <div class="stat-value"><?php echo number_format($annualCost,2); ?></div>
    </div>
</div>

<h4 class="mb-3">Active Subscriptions</h4>

<!-- YEAR FILTER -->
<div class="year-filter-container">
<button class="btn btn-outline-primary btn-sm year-filter" data-year="all">All</button>
<?php
$years=[];
foreach($subscriptions as $s){
    $y=date('Y',strtotime($s['renewal_date']));
    $years[$y]=true;
}
foreach(array_keys($years) as $y){
    echo "<button class='btn btn-outline-primary btn-sm year-filter' data-year='$y'>$y</button>";
}
?>
</div>

<table id="subscriptionsTable" class="display table table-striped">
<thead>
<tr>
    <th>Platform</th>
    <th>Plan</th>
    <th>From Date</th>
    <th>To Date</th>
    <th>Monthly Cost</th>
    <th>Renewal Date</th>
    <th>Year</th>
</tr>
</thead>
<tbody>
<?php foreach($subscriptions as $s): ?>
<tr>
    <td style="font-weight:600;"><?php echo htmlspecialchars($s['platform']); ?></td>
    <td class="text-muted"><?php echo htmlspecialchars($s['plan'] ?: '—'); ?></td>
    <td><?php echo date('d M Y',strtotime($s['from_date'])); ?></td>
    <td><?php echo date('d M Y',strtotime($s['to_date'])); ?></td>
    <td><?php echo number_format($s['cost'],2); ?></td>
    <td><?php echo date('d M Y',strtotime($s['renewal_date'])); ?></td>
    <td><?php echo date('Y',strtotime($s['renewal_date'])); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<a href="subscriptions.php" class="btn-add"><i class="fas fa-plus"></i></a>

</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
    const table = $('#subscriptionsTable').DataTable({
        paging:true,
        searching:true,
        lengthChange:false
    });

    $('.year-filter').click(function(){
        $('.year-filter').removeClass('btn-primary');
        $(this).addClass('btn-primary');

        const year = $(this).data('year');
        if(year === 'all'){
            table.column(6).search('').draw();
        } else {
            table.column(6).search(year).draw();
        }
    });
});
</script>

</body>
</html>
