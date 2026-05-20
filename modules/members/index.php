<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

// Fetch members with their active status
$query = "
    SELECT 
        m.member_id, 
        m.first_name, 
        m.last_name, 
        m.mobile_no, 
        m.email_id, 
        m.city,
        ms.account_type, 
        ms.account_status, 
        ms.membership_end_date
    FROM member m
    LEFT JOIN member_status ms 
        ON m.active_status_id = ms.active_status_id
    ORDER BY m.member_id DESC
";

$stmt = $pdo->query($query);
$members = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Members Management</h2>

    <a href="add.php" class="btn btn-primary">
        <i class="fas fa-user-plus me-1"></i> Add New Member
    </a>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Member successfully registered!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>City</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Expiry Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if(empty($members)): ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                No members found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach($members as $m): ?>

                            <tr>

                                <td>
                                    #<?= $m['member_id'] ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($m['mobile_no']) ?>
                                    <br>
                                    <small>
                                        <?= htmlspecialchars($m['email_id']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= htmlspecialchars($m['city'] ?? 'N/A') ?>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($m['account_type'] ?? 'N/A') ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if(($m['account_status'] ?? '') == 'Active'): ?>

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            <?= htmlspecialchars($m['account_status'] ?? 'Inactive') ?>
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($m['membership_end_date'] ?? 'N/A') ?>
                                </td>

                                <td>
                                    <a href="edit.php?id=<?= $m['member_id'] ?>" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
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