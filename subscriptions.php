<?php
session_start();

// ✅ Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Subscriptions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <h3><i class="fas fa-receipt me-2"></i></h3>
                <p class="small mb-0">Subscription Tracker</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="user-dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="subscriptions.php" class="active"><i class="fas fa-stream"></i> Subscriptions</a></li>
                <li><a href="analytics.html"><i class="fas fa-chart-pie"></i> Analytics</a></li>
                <li><a href="settings.html"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main content -->
        <div class="main-content">

            <div class="page-header">
                <a href="user-dashboard.php" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2>Add New Subscription</h2>
                    <p class="text-muted">Track your subscription expenses</p>
                </div>
            </div>

            <div class="subscription-form-container">
                <div class="form-section">
                    <h3 class="form-section-title">Subscription Details</h3>

                    <!-- ✅ FORM -->
                    <form method="POST" action="db/add_subscription.php">

                        <div class="form-group">
                            <label class="form-label">Platform Name</label>
                            <input type="text" class="form-control" name="platform" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Month Duration</label>
                            <select class="form-control" name="month_duration" required>
                                <option value="">Select</option>
                                <option value="1">1 Month</option>
                                <option value="3">3 Months</option>
                                <option value="6">6 Months</option>
                                <option value="12">12 Months</option>
                                <option value="24">24 Months</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">From Date</label>
                            <input type="date" class="form-control" name="from_date" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">To Date</label>
                            <input type="date" class="form-control" name="to_date" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Renewal Date</label>
                            <input type="date" class="form-control" id="renewalDate" name="renewal_date" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Plan (Optional)</label>
                            <input type="text" class="form-control" name="plan">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Monthly Cost</label>
                            <input type="number" class="form-control" name="cost" step="0.01" min="0">
                        </div>

                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-plus me-2"></i> Add Subscription
                        </button>
                    </form>

                    <!-- ✅ SUCCESS ALERT -->
                    <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success mt-3">
                        Subscription added successfully ✅
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <!-- ✅ JS -->
    <script>
    // Minimum date today
    const input = document.getElementById("renewalDate");
    if (input) input.min = new Date().toISOString().split("T")[0];

    // Auto-hide alert
    setTimeout(() => {
        const alert = document.querySelector('.alert-success');
        if (alert) alert.style.display = 'none';
    }, 3000);
    </script>

</body>

</html>