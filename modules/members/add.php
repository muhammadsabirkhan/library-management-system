<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email_id']);
    $mobile = trim($_POST['mobile_no']);
    $city = trim($_POST['city']);
    $dob = $_POST['date_of_birth'] ?: null;
    $status_id = $_POST['active_status_id'] ?: null;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO member (first_name, last_name, email_id, mobile_no, city, date_of_birth, active_status_id)
            VALUES (:fname, :lname, :email, :mobile, :city, :dob, :status)
        ");
        $stmt->execute([
            'fname' => $first_name, 'lname' => $last_name, 'email' => $email,
            'mobile' => $mobile, 'city' => $city, 'dob' => $dob, 'status' => $status_id
        ]);
        
        echo "<script>window.location.href='index.php?msg=added';</script>";
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "This Email ID is already registered.";
        } else {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

$statuses = $pdo->query("SELECT * FROM member_status WHERE account_status = 'Active'")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Register New Member</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to List</a>
</div>

<?php if($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email ID *</label>
                    <input type="email" name="email_id" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="mobile_no" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Account Type *</label>
                    <select name="active_status_id" class="form-select" required>
                        <option value="">Select Type...</option>
                        <?php foreach($statuses as $s): ?>
                            <option value="<?= $s['active_status_id'] ?>"><?= htmlspecialchars($s['account_type']) ?> (Valid till <?= $s['membership_end_date'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Register Member</button>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>