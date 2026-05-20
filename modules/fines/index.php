<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$success = '';
$error = '';

// Handle Fine Payment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['member_id']) && isset($_POST['payment_amount'])) {
    $member_id = (int)$_POST['member_id'];
    $payment_amount = (float)$_POST['payment_amount'];
    $payment_date = date('Y-m-d');

    try {
        $stmt = $pdo->prepare("
            INSERT INTO fine_payment (member_id, payment_date, payment_amount) 
            VALUES (:m_id, :p_date, :p_amount)
        ");
        $stmt->execute(['m_id' => $member_id, 'p_date' => $payment_date, 'p_amount' => $payment_amount]);
        $success = "Payment of Rs. {$payment_amount} recorded successfully!";
    } catch (PDOException $e) {
        $error = "Error recording payment: " . $e->getMessage();
    }
}

// Fetch members who have pending fines (Total Due > Total Paid)
$query = "
    SELECT m.member_id, m.first_name, m.last_name, m.mobile_no,
           COALESCE((SELECT SUM(fine_total) FROM fine_due WHERE member_id = m.member_id), 0) as total_incurred,
           COALESCE((SELECT SUM(payment_amount) FROM fine_payment WHERE member_id = m.member_id), 0) as total_paid
    FROM member m
    HAVING (total_incurred - total_paid) > 0
";
$pending_fines = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Fine & Payments Management</h2>
</div>

<?php if($error): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($error) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if($success): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($success) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Member ID</th>
                        <th>Member Name</th>
                        <th>Contact</th>
                        <th>Total Fine Incurred</th>
                        <th>Total Paid</th>
                        <th>Balance Pending</th>
                        <th>Action (Receive Payment)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($pending_fines)): ?>
                        <tr><td colspan="7" class="text-center text-success"><strong>Great! No pending fines in the system.</strong></td></tr>
                    <?php else: ?>
                        <?php foreach($pending_fines as $row): 
                            $balance = $row['total_incurred'] - $row['total_paid'];
                        ?>
                            <tr>
                                <td>#<?= $row['member_id'] ?></td>
                                <td><strong><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></strong></td>
                                <td><?= htmlspecialchars($row['mobile_no']) ?></td>
                                <td>Rs. <?= number_format($row['total_incurred'], 2) ?></td>
                                <td class="text-success">Rs. <?= number_format($row['total_paid'], 2) ?></td>
                                <td class="text-danger font-weight-bold">Rs. <?= number_format($balance, 2) ?></td>
                                <td>
                                    <form method="POST" action="" class="d-flex" onsubmit="return confirm('Record payment for this member?');">
                                        <input type="hidden" name="member_id" value="<?= $row['member_id'] ?>">
                                        <input type="number" name="payment_amount" class="form-control form-control-sm me-2" max="<?= $balance ?>" value="<?= $balance ?>" step="0.01" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Pay</button>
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