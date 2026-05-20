<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

// Date Filters Handling
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Base Query
$query = "
    SELECT fp.fine_payment_id, fp.payment_date, fp.payment_amount, 
           m.member_id, m.first_name, m.last_name, m.mobile_no
    FROM fine_payment fp
    JOIN member m ON fp.member_id = m.member_id
    WHERE 1=1
";

$params = [];
// Apply Filters if provided
if (!empty($start_date) && !empty($end_date)) {
    $query .= " AND fp.payment_date BETWEEN :start AND :end ";
    $params['start'] = $start_date;
    $params['end'] = $end_date;
}

$query .= " ORDER BY fp.payment_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$collections = $stmt->fetchAll();

// Calculate Total
$total_collection = 0;
foreach($collections as $c) {
    $total_collection += $c['payment_amount'];
}
?>

<style>
    @media print {
        #sidebar-wrapper, .navbar, .btn, .filter-card { display: none !important; }
        #page-content-wrapper { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; }
        body { background-color: #fff !important; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Fine Collection Report</h2>
    <div>
        <button onclick="window.print()" class="btn btn-secondary me-2"><i class="fas fa-print me-1"></i> Print / PDF</button>
        <a href="export_csv.php?type=collections&start=<?= $start_date ?>&end=<?= $end_date ?>" class="btn btn-success"><i class="fas fa-file-excel me-1"></i> Export Excel</a>
    </div>
</div>

<div class="card shadow mb-4 filter-card">
    <div class="card-body">
        <form method="GET" action="" class="row align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Payment Date From</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Payment Date To</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter Data</button>
                <a href="collections.php" class="btn btn-outline-secondary ms-2">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Receipt ID</th>
                        <th>Payment Date</th>
                        <th>Member Details</th>
                        <th>Amount Paid</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($collections)): ?>
                        <tr><td colspan="4" class="text-center py-4">No fine collections found for the selected dates.</td></tr>
                    <?php else: ?>
                        <?php foreach($collections as $row): ?>
                            <tr>
                                <td>#<?= $row['fine_payment_id'] ?></td>
                                <td><?= htmlspecialchars($row['payment_date']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></strong> 
                                    (ID: #<?= $row['member_id'] ?>)<br>
                                    <small class="text-muted"><i class="fas fa-phone-alt fa-xs me-1"></i><?= htmlspecialchars($row['mobile_no']) ?></small>
                                </td>
                                <td class="text-success fw-bold">Rs. <?= number_format($row['payment_amount'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light">
                            <td colspan="3" class="text-end fw-bold fs-5">Total Collection:</td>
                            <td class="text-success fw-bold fs-5">Rs. <?= number_format($total_collection, 2) ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>