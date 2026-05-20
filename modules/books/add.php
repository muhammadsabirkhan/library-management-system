<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

$error = '';

// Form submit logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isbn = trim($_POST['isbn_code']);
    $title = trim($_POST['book_title']);
    $cat_id = $_POST['category_id'] ?: null;
    $pub_id = $_POST['publisher_id'] ?: null;
    $loc_id = $_POST['location_id'] ?: null;
    $year = $_POST['publication_year'] ?: null;
    $edition = trim($_POST['book_edition']);
    $copies = (int)$_POST['copies_total'];
    $author_ids = $_POST['author_ids'] ?? []; // Array of selected authors

    try {
        // Begin Transaction for exact ERD relation mapping
        $pdo->beginTransaction();

        // 1. Insert into Book Table (Fixed parameter naming)
        $stmt = $pdo->prepare("
            INSERT INTO book (isbn_code, book_title, category_id, publisher_id, location_id, publication_year, book_edition, copies_total, copies_available)
            VALUES (:isbn, :title, :cat, :pub, :loc, :year, :edition, :copies_total, :copies_available)
        ");
        
        $stmt->execute([
            'isbn' => $isbn, 
            'title' => $title, 
            'cat' => $cat_id, 
            'pub' => $pub_id, 
            'loc' => $loc_id, 
            'year' => $year, 
            'edition' => $edition, 
            'copies_total' => $copies, 
            'copies_available' => $copies // Added separate parameter
        ]);
        
        $new_book_id = $pdo->lastInsertId();

        // 2. Insert into Book_Author Table (Many-to-Many)
        if (!empty($author_ids)) {
            $author_stmt = $pdo->prepare("INSERT INTO book_author (book_id, author_id) VALUES (:b_id, :a_id)");
            foreach ($author_ids as $a_id) {
                $author_stmt->execute(['b_id' => $new_book_id, 'a_id' => $a_id]);
            }
        }

        // Commit Transaction
        $pdo->commit();
        echo "<script>window.location.href='index.php?msg=added';</script>";
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() == 23000) { // Unique constraint violation (Duplicate ISBN)
            $error = "This ISBN Code already exists in the system.";
        } else {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

// Fetch reference data for dropdowns
$categories = $pdo->query("SELECT * FROM category")->fetchAll();
$publishers = $pdo->query("SELECT * FROM publisher")->fetchAll();
$locations = $pdo->query("SELECT * FROM location")->fetchAll();
$authors = $pdo->query("SELECT * FROM author")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Add New Book</h2>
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
                    <input type="text" name="isbn_code" class="form-control" required placeholder="e.g. 978-3-16-148410-0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Book Title *</label>
                    <input type="text" name="book_title" class="form-control" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category...</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Publisher</label>
                    <select name="publisher_id" class="form-select">
                        <option value="">Select Publisher...</option>
                        <?php foreach($publishers as $p): ?>
                            <option value="<?= $p['publisher_id'] ?>"><?= htmlspecialchars($p['publisher_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Shelf Location</label>
                    <select name="location_id" class="form-select">
                        <option value="">Select Location...</option>
                        <?php foreach($locations as $l): ?>
                            <option value="<?= $l['location_id'] ?>"><?= htmlspecialchars($l['shelf_name'] . ' (' . $l['shelf_no'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Authors (Hold CTRL to select multiple)</label>
                    <select name="author_ids[]" class="form-select" multiple size="3">
                        <?php foreach($authors as $a): ?>
                            <option value="<?= $a['author_id'] ?>"><?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Publication Year</label>
                    <input type="number" name="publication_year" class="form-control" min="1900" max="<?= date('Y') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Book Edition</label>
                    <input type="text" name="book_edition" class="form-control" placeholder="e.g. 1st Edition">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Total Copies *</label>
                    <input type="number" name="copies_total" class="form-control" required min="1" value="1">
                </div>
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Save Book</button>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>