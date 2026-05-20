<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$success = '';
$error = '';

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['status_id'])) {
    $status_id = $_POST['status_id'];
    $new_status = $_POST['available_status'];

    try {
        $stmt = $pdo->prepare("UPDATE book_request_status SET available_status = :status WHERE available_status_id = :id");
        $stmt->execute(['status' => $new_status, 'id' => $status_id]);
        $success = "Request status updated successfully!";
    } catch (PDOException $e) {
        $error = "Error updating status: " . $e->getMessage();
    }
}

// Fetch all requests with related data
$query = "
    SELECT r.request_id, r.request_date, 
           b.book_title, b.isbn_code, 
           m.first_name, m.last_name, m.mobile_no,
           s.available_status_id, s.available_status, s.nearest_available_date
    FROM book_request r
    JOIN book b ON r.book_id = b.book_id
    JOIN member m ON r.member_id = m.member_id
    JOIN book_request_status s ON r.available_status_id = s.available_status_id
    ORDER BY r.request_date DESC
";
$requests = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Book Requests Queue</h2>
    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> New Request</a>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'requested'): ?>
    <div class="alert alert-success alert-dismissible fade show">Book requested successfully! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if($success): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($success) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($error) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Req ID</th>
                        <th>Book Title</th>
                        <th>Member Name</th>
                        <th>Request Date</th>
                        <th>Expected Date</th>
                        <th>Current Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($requests)): ?>
                        <tr><td colspan="7" class="text-center">No pending book requests.</td></tr>
                    <?php else: ?>
                        <?php foreach($requests as $row): ?>
                            <tr>
                                <td>#<?= $row['request_id'] ?></td>
                                <td><strong><?= htmlspecialchars($row['book_title']) ?></strong> <br><small><?= htmlspecialchars($row['isbn_code']) ?></small></td>
                                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?> <br><small><?= htmlspecialchars($row['mobile_no']) ?></small></td>
                                <td><?= htmlspecialchars($row['request_date']) ?></td>
                                <td>
                                    <?php if($row['nearest_available_date']): ?>
                                        <span class="badge bg-info text-dark"><?= htmlspecialchars($row['nearest_available_date']) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Unknown</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $badge = 'bg-warning text-dark';
                                        if($row['available_status'] == 'Available') $badge = 'bg-success';
                                        if($row['available_status'] == 'Cancelled') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= htmlspecialchars($row['available_status']) ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="" class="d-flex">
                                        <input type="hidden" name="status_id" value="<?= $row['available_status_id'] ?>">
                                        <select name="available_status" class="form-select form-select-sm me-2" required>
                                            <option value="Pending" <?= $row['available_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="Available" <?= $row['available_status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                                            <option value="Cancelled" <?= $row['available_status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>