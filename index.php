<?php
// __DIR__ use karne se path humesha absolute aur accurate rehta hai
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

// Fetching Dashboard Analytics using accurate SQL counts based on ERD
$stats = [
    'total_books' => 0,
    'total_members' => 0,
    'issued_books' => 0,
    'pending_fines' => 0
];

try {
    // 1. Total Books Count
    $stmt = $pdo->query("SELECT SUM(copies_total) as total FROM book");
    $stats['total_books'] = $stmt->fetch()['total'] ?? 0;

    // 2. Total Members
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM member");
    $stats['total_members'] = $stmt->fetch()['total'] ?? 0;

    // 3. Active Issued Books
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM book_issue WHERE issue_status = 'Issued'");
    $stats['issued_books'] = $stmt->fetch()['total'] ?? 0;

    // 4. Pending Fines Total
    $stmt = $pdo->query("
        SELECT 
            (SELECT IFNULL(SUM(fine_total), 0) FROM fine_due) - 
            (SELECT IFNULL(SUM(payment_amount), 0) FROM fine_payment) AS pending
    ");
    $stats['pending_fines'] = $stmt->fetch()['pending'] ?? 0;

} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error loading analytics: " . $e->getMessage() . "</div>";
}
?>

<h2 class="mb-4">Dashboard Overview</h2>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 text-white" style="background: linear-gradient(135deg, #4F46E5 0%, #3730A3 100%);">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase mb-1 fw-bold" style="letter-spacing: 1px; font-size: 0.85rem; opacity: 0.8;">Total Books</div>
                        <div class="h3 mb-0 fw-bold"><?= number_format($stats['total_books']) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 text-white" style="background: linear-gradient(135deg, #10B981 0%, #047857 100%);">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase mb-1 fw-bold" style="letter-spacing: 1px; font-size: 0.85rem; opacity: 0.8;">Registered Members</div>
                        <div class="h3 mb-0 fw-bold"><?= number_format($stats['total_members']) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 text-white" style="background: linear-gradient(135deg, #0EA5E9 0%, #0369A1 100%);">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase mb-1 fw-bold" style="letter-spacing: 1px; font-size: 0.85rem; opacity: 0.8;">Currently Issued</div>
                        <div class="h3 mb-0 fw-bold"><?= number_format($stats['issued_books']) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 text-white" style="background: linear-gradient(135deg, #F59E0B 0%, #B45309 100%);">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-uppercase mb-1 fw-bold" style="letter-spacing: 1px; font-size: 0.85rem; opacity: 0.8;">Pending Fines</div>
                        <div class="h3 mb-0 fw-bold">Rs. <?= number_format($stats['pending_fines'], 2) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-rupee-sign fa-3x" style="opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>