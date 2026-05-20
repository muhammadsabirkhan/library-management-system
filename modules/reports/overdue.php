<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

// Date Filters Handling
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Base Query
$query = "
    SELECT bi.issue_id, bi.issue_date, bi.return_date, 
           b.book_title, b.isbn_code, 
           m.first_name, m.last_name, m.mobile_no
    FROM book_issue bi
    JOIN book b ON bi.book_id = b.book_id
    JOIN member m ON bi.member_id = m.member_id
    WHERE bi.issue_status = 'Issued' AND bi.return_date < CURDATE()
";

$params = [];
// Apply Filters if provided
if (!empty($start_date) && !empty($end_date)) {
    $query .= " AND bi.return_date BETWEEN :start AND :end ";
    $params['start'] = $start_date;
    $params['end'] = $end_date;
}

$query .= " ORDER BY bi.return_date ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$overdue_books = $stmt->fetchAll();
?>

<style>
    @media print {
        #sidebar-wrapper, .navbar, .btn, .filter-card { display: none !important; }
        #page-content-wrapper { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Overdue Books Report</h2>
    <div>
        <button onclick="window.print()" class="btn btn-secondary me-2"><i class="fas fa-print me-1"></i> Print / PDF</button>
        <a href="export_csv.php?type=overdue&start=<?= $start_date ?>&end=<?= $end_date ?>" class="btn btn-success"><i class="fas fa-file-excel me-1"></i> Export Excel (CSV)</a>
    </div>
</div>

<div class="card shadow mb-4 filter-card">
    <div class="card-body">
        <form method="GET" action="" class="row align-items-end">
            <div class="col-md-4">
                <label class="form-label">Due Date From</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date To</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter Data</button>
                <a href="overdue.php" class="btn btn-outline-secondary ms-2">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Issue ID</th>
                        <th>Book Details</th>
                        <th>Member Info</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Days Overdue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($overdue_books)): ?>
                        <tr><td colspan="6" class="text-center">No overdue books found for the selected criteria.</td></tr>
                    <?php else: ?>
                        <?php foreach($overdue_books as $row): 
                            $diff = strtotime(date('Y-m-d')) - strtotime($row['return_date']);
                            $days_late = floor($diff / (60 * 60 * 24));
                        ?>
                            <tr>
                                <td>#<?= $row['issue_id'] ?></td>
                                <td><strong><?= htmlspecialchars($row['book_title']) ?></strong><br><small><?= htmlspecialchars($row['isbn_code']) ?></small></td>
                                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?><br><small><?= htmlspecialchars($row['mobile_no']) ?></small></td>
                                <td><?= htmlspecialchars($row['issue_date']) ?></td>
                                <td class="text-danger font-weight-bold"><?= htmlspecialchars($row['return_date']) ?></td>
                                <td><span class="badge bg-danger"><?= $days_late ?> Days</span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>