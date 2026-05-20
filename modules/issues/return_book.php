<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$success = '';
$error = '';
$daily_fine_rate = 50.00; // Rs. 50 per day for overdue

// Handle Book Return Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['issue_id'])) {
    $issue_id = (int)$_POST['issue_id'];
    $return_action_date = date('Y-m-d');

    try {
        $pdo->beginTransaction();

        // 1. Fetch issue details
        $stmt = $pdo->prepare("SELECT book_id, member_id, return_date FROM book_issue WHERE issue_id = :id AND issue_status = 'Issued' FOR UPDATE");
        $stmt->execute(['id' => $issue_id]);
        $issue = $stmt->fetch();

        if ($issue) {
            // 2. Calculate Overdue Fine (if any)
            $overdue_days = 0;
            $fine_amount = 0;
            
            if (strtotime($return_action_date) > strtotime($issue['return_date'])) {
                $diff = strtotime($return_action_date) - strtotime($issue['return_date']);
                $overdue_days = floor($diff / (60 * 60 * 24));
                $fine_amount = $overdue_days * $daily_fine_rate;
            }

            // 3. Update Book Issue Status
            $update_issue = $pdo->prepare("UPDATE book_issue SET issue_status = 'Returned' WHERE issue_id = :id");
            $update_issue->execute(['id' => $issue_id]);

            // 4. Increment Book Copies (+1)
            $update_stock = $pdo->prepare("UPDATE book SET copies_available = copies_available + 1 WHERE book_id = :b_id");
            $update_stock->execute(['b_id' => $issue['book_id']]);

            // 5. Insert Fine Due (if applicable)
            if ($fine_amount > 0) {
                $insert_fine = $pdo->prepare("
                    INSERT INTO fine_due (member_id, issue_id, fine_date, fine_total) 
                    VALUES (:m_id, :i_id, :f_date, :f_total)
                ");
                $insert_fine->execute([
                    'm_id' => $issue['member_id'], 'i_id' => $issue_id, 
                    'f_date' => $return_action_date, 'f_total' => $fine_amount
                ]);
                $success = "Book returned successfully! An overdue fine of Rs. {$fine_amount} has been added to the member's account.";
            } else {
                $success = "Book returned successfully on time. No fine applied.";
            }

            $pdo->commit();
        } else {
            throw new Exception("Invalid Issue ID or Book is already returned.");
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "System Error: " . $e->getMessage();
    }
}

// Fetch Currently Issued Books
$query = "
    SELECT bi.issue_id, bi.issue_date, bi.return_date, 
           b.book_title, b.isbn_code, 
           m.first_name, m.last_name, m.mobile_no
    FROM book_issue bi
    JOIN book b ON bi.book_id = b.book_id
    JOIN member m ON bi.member_id = m.member_id
    WHERE bi.issue_status = 'Issued'
    ORDER BY bi.return_date ASC
";
$issued_books = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Return Issued Books</h2>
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
                        <th>Book Title (ISBN)</th>
                        <th>Member Name</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($issued_books)): ?>
                        <tr><td colspan="6" class="text-center">No books are currently issued.</td></tr>
                    <?php else: ?>
                        <?php foreach($issued_books as $row): 
                            $is_overdue = strtotime(date('Y-m-d')) > strtotime($row['return_date']);
                        ?>
                            <tr class="<?= $is_overdue ? 'table-warning' : '' ?>">
                                <td><strong><?= htmlspecialchars($row['book_title']) ?></strong> <br><small><?= htmlspecialchars($row['isbn_code']) ?></small></td>
                                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?> <br><small><?= htmlspecialchars($row['mobile_no']) ?></small></td>
                                <td><?= htmlspecialchars($row['issue_date']) ?></td>
                                <td>
                                    <?= htmlspecialchars($row['return_date']) ?>
                                    <?php if($is_overdue): ?>
                                        <br><span class="badge bg-danger">Overdue</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-info text-dark">Issued</span></td>
                                <td>
                                    <form method="POST" action="" onsubmit="return confirm('Confirm book return?');">
                                        <input type="hidden" name="issue_id" value="<?= $row['issue_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Process Return</button>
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