<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];
    $issue_date = date('Y-m-d'); // Current Date
    $return_date = $_POST['return_date']; // Due Date selected by staff
    $staff_id = $_SESSION['staff_id']; // Logged in Admin ID

    try {
        $pdo->beginTransaction();

        // 1. Check if book has available copies
        $check_stmt = $pdo->prepare("SELECT copies_available, book_title FROM book WHERE book_id = :id FOR UPDATE");
        $check_stmt->execute(['id' => $book_id]);
        $book = $check_stmt->fetch();

        if ($book['copies_available'] <= 0) {
            throw new Exception("Error: '" . $book['book_title'] . "' is currently out of stock!");
        }

        // 2. Insert into book_issue table
        $issue_stmt = $pdo->prepare("
            INSERT INTO book_issue (book_id, member_id, issue_date, return_date, issue_status, issued_by_id)
            VALUES (:b_id, :m_id, :i_date, :r_date, 'Issued', :staff)
        ");
        $issue_stmt->execute([
            'b_id' => $book_id, 'm_id' => $member_id, 
            'i_date' => $issue_date, 'r_date' => $return_date, 'staff' => $staff_id
        ]);

        // 3. Update book stock (Minus 1)
        $update_stock = $pdo->prepare("UPDATE book SET copies_available = copies_available - 1 WHERE book_id = :id");
        $update_stock->execute(['id' => $book_id]);

        $pdo->commit();
        $success = "Book successfully issued to member!";

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

// Fetch active members and available books for dropdowns
$members = $pdo->query("SELECT member_id, first_name, last_name, mobile_no FROM member ORDER BY first_name")->fetchAll();
$books = $pdo->query("SELECT book_id, isbn_code, book_title, copies_available FROM book WHERE copies_available > 0 ORDER BY book_title")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Issue a Book</h2>
</div>

<?php if($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Book (Available only) *</label>
                    <select name="book_id" class="form-select" required>
                        <option value="">-- Choose Book --</option>
                        <?php foreach($books as $b): ?>
                            <option value="<?= $b['book_id'] ?>">
                                <?= htmlspecialchars($b['book_title']) ?> (ISBN: <?= htmlspecialchars($b['isbn_code']) ?>) - Stock: <?= $b['copies_available'] ?>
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

                <div class="col-md-6 mb-3">
                    <label class="form-label">Issue Date</label>
                    <input type="text" class="form-control" value="<?= date('d M, Y') ?>" readonly disabled>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Expected Return Date *</label>
                    <input type="date" name="return_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 mt-3"><i class="fas fa-check-circle me-1"></i> Issue Book Now</button>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>