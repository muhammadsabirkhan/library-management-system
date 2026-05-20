<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$error = '';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$book_id = $_GET['id'];

// Fetch Existing Book Data
$stmt = $pdo->prepare("SELECT * FROM book WHERE book_id = :id");
$stmt->execute(['id' => $book_id]);
$book = $stmt->fetch();

if (!$book) {
    echo "<div class='alert alert-danger'>Book not found!</div>";
    require_once dirname(__DIR__, 2) . '/includes/footer.php';
    exit();
}

// Fetch Currently Assigned Authors
$author_stmt = $pdo->prepare("SELECT author_id FROM book_author WHERE book_id = :id");
$author_stmt->execute(['id' => $book_id]);
$current_authors = $author_stmt->fetchAll(PDO::FETCH_COLUMN); // Returns array of IDs

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isbn = trim($_POST['isbn_code']);
    $title = trim($_POST['book_title']);
    $cat_id = $_POST['category_id'] ?: null;
    $pub_id = $_POST['publisher_id'] ?: null;
    $loc_id = $_POST['location_id'] ?: null;
    $year = $_POST['publication_year'] ?: null;
    $edition = trim($_POST['book_edition']);
    $new_copies_total = (int)$_POST['copies_total'];
    $author_ids = $_POST['author_ids'] ?? [];

    try {
        $pdo->beginTransaction();

        // Calculate new available copies based on total difference
        $diff = $new_copies_total - $book['copies_total'];
        $new_copies_available = $book['copies_available'] + $diff;
        if ($new_copies_available < 0) $new_copies_available = 0; // Prevent negative stock

        // 1. Update Book Table
        $update_stmt = $pdo->prepare("
            UPDATE book 
            SET isbn_code = :isbn, book_title = :title, category_id = :cat, 
                publisher_id = :pub, location_id = :loc, publication_year = :year, 
                book_edition = :edition, copies_total = :copies_total, copies_available = :copies_available
            WHERE book_id = :id
        ");
        $update_stmt->execute([
            'isbn' => $isbn, 'title' => $title, 'cat' => $cat_id, 
            'pub' => $pub_id, 'loc' => $loc_id, 'year' => $year, 
            'edition' => $edition, 'copies_total' => $new_copies_total, 
            'copies_available' => $new_copies_available, 'id' => $book_id
        ]);

        // 2. Update Book_Author Relations (Delete old, Insert new)
        $pdo->prepare("DELETE FROM book_author WHERE book_id = :id")->execute(['id' => $book_id]);
        
        if (!empty($author_ids)) {
            $insert_author = $pdo->prepare("INSERT INTO book_author (book_id, author_id) VALUES (:b_id, :a_id)");
            foreach ($author_ids as $a_id) {
                $insert_author->execute(['b_id' => $book_id, 'a_id' => $a_id]);
            }
        }

        $pdo->commit();
        echo "<script>window.location.href='index.php?msg=updated';</script>";
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() == 23000) {
            $error = "This ISBN Code already exists in the system.";
        } else {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

// Fetch dropdown data
$categories = $pdo->query("SELECT * FROM category")->fetchAll();
$publishers = $pdo->query("SELECT * FROM publisher")->fetchAll();
$locations = $pdo->query("SELECT * FROM location")->fetchAll();
$authors = $pdo->query("SELECT * FROM author")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Book Details</h2>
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
                    <label class="form-label">ISBN Code *</label>
                    <input type="text" name="isbn_code" class="form-control" required value="<?= htmlspecialchars($book['isbn_code']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Book Title *</label>
                    <input type="text" name="book_title" class="form-control" required value="<?= htmlspecialchars($book['book_title']) ?>">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category...</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['category_id'] ?>" <?= ($book['category_id'] == $c['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Publisher</label>
                    <select name="publisher_id" class="form-select">
                        <option value="">Select Publisher...</option>
                        <?php foreach($publishers as $p): ?>
                            <option value="<?= $p['publisher_id'] ?>" <?= ($book['publisher_id'] == $p['publisher_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['publisher_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Shelf Location</label>
                    <select name="location_id" class="form-select">
                        <option value="">Select Location...</option>
                        <?php foreach($locations as $l): ?>
                            <option value="<?= $l['location_id'] ?>" <?= ($book['location_id'] == $l['location_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($l['shelf_name'] . ' (' . $l['shelf_no'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Authors (Hold CTRL to select multiple)</label>
                    <select name="author_ids[]" class="form-select" multiple size="3">
                        <?php foreach($authors as $a): ?>
                            <option value="<?= $a['author_id'] ?>" <?= in_array($a['author_id'], $current_authors) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Publication Year</label>
                    <input type="number" name="publication_year" class="form-control" min="1900" max="<?= date('Y') ?>" value="<?= htmlspecialchars($book['publication_year']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Book Edition</label>
                    <input type="text" name="book_edition" class="form-control" value="<?= htmlspecialchars($book['book_edition']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Total Copies * (Currently Available: <?= $book['copies_available'] ?>)</label>
                    <input type="number" name="copies_total" class="form-control" required min="1" value="<?= htmlspecialchars($book['copies_total']) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Update Book</button>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>