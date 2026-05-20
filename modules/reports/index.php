<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Reports & Analytics</h2>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-danger text-white">
                <i class="fas fa-exclamation-triangle me-1"></i> Overdue Books Report
            </div>
            <div class="card-body">
                <p>View all books that have crossed their return date and are currently overdue. Includes member details and expected return dates.</p>
                <a href="overdue.php" class="btn btn-outline-danger">Generate Report</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-success text-white">
                <i class="fas fa-coins me-1"></i> Fine Collection Report
            </div>
            <div class="card-body">
                <p>Track all the fine payments received from members within a specific date range. Useful for financial audits.</p>
                <a href="collections.php" class="btn btn-outline-success">Generate Report</a>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>