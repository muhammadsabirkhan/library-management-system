<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];
    $request_date = date('Y-m-d');

    try {
        $pdo->beginTransaction();

        // 1. Calculate Nearest Available Date from book_issue table
        $date_stmt = $pdo->prepare("SELECT MIN(return_date) as next_date FROM book_issue WHERE book_id = :b_id AND issue_status = 'Issued'");
        $date_stmt->execute(['b_id' => $book_id]);
        $next_date_row = $date_stmt->fetch();
        $nearest_date = $next_date_row['next_date'] ?: null; // If no one has it, it might be lost, so null

        // 2. Insert into book_request_status (ERD strict mapping)
        $status_stmt = $pdo->prepare("INSERT INTO book_request_status (available_status, nearest_available_date) VALUES ('Pending', :n_date)");
        $status_stmt->execute(['n_date' => $nearest_date]);
        $status_id = $pdo->lastInsertId();

        // 3. Insert into book_request
        $req_stmt = $pdo->prepare("INSERT INTO book_request (book_id, member_id, request_date, available_status_id) VALUES (:b_id, :m_id, :r_date, :s_id)");
        $req_stmt->execute([
            'b_id' => $book_id, 'm_id' => $member_id, 
            'r_date' => $request_date, 's_id' => $status_id
        ]);

        $pdo->commit();
        echo "<script>window.location.href='index.php?msg=requested';</script>";
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Database Error: " . $e->getMessage();
    }
}

// Fetch Out of Stock Books
$books = $pdo->query("SELECT book_id, isbn_code, book_title FROM book WHERE copies_available = 0 ORDER BY book_title")->fetchAll();
// Fetch Active Members
$members = $pdo->query("SELECT member_id, first_name, last_name, mobile_no FROM member ORDER BY first_name")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Make a Book Request</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Requests</a>
</div>

<?php if($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <?php if(empty($books)): ?>
            <div class="alert alert-success">All books are currently in stock! No requests needed.</div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Out of Stock Book *</label>
                        <select name="book_id" class="form-select" required>
                            <option value="">-- Choose Book --</option>
                            <?php foreach($books as $b): ?>
                                <option value="<?= $b['book_id'] ?>">
                                    <?= htmlspecialchars($b['book_title']) ?> (ISBN: <?= htmlspecialchars($b['isbn_code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Member *</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">-- Choose Member --</option>
                            <?php foreach($members as $m): ?>
                                <option value="<?= $m['member_id'] ?>">
                                    <?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?> (<?= htmlspecialchars($m['mobile_no']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Submit Request</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>