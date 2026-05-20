<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/includes/header.php';
require_once dirname(__DIR__, 2) . '/includes/sidebar.php';

// Fetch all books with related data using JOINs
$query = "
    SELECT b.book_id, b.isbn_code, b.book_title, b.copies_total, b.copies_available,
           c.category_name, p.publisher_name, l.shelf_no
    FROM book b
    LEFT JOIN category c ON b.category_id = c.category_id
    LEFT JOIN publisher p ON b.publisher_id = p.publisher_id
    LEFT JOIN location l ON b.location_id = l.location_id
    ORDER BY b.book_id DESC
";
$stmt = $pdo->query($query);
$books = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Books Management</h2>
    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add New Book</a>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
    <div class="alert alert-success alert-dismissible fade show">Book successfully added! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-danger alert-dismissible fade show">Book successfully deleted! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Publisher</th>
                        <th>Shelf</th>
                        <th>Stock (Available/Total)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($books)): ?>
                        <tr><td colspan="8" class="text-center">No books found in the database.</td></tr>
                    <?php else: ?>
                        <?php foreach($books as $book): ?>
                            <tr>
                                <td><?= htmlspecialchars($book['isbn_code']) ?></td>
                                <td><strong><?= htmlspecialchars($book['book_title']) ?></strong></td>
                                <td><?= htmlspecialchars($book['category_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($book['publisher_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($book['shelf_no'] ?? 'N/A') ?></td>
                                <td><?= $book['copies_available'] ?> / <?= $book['copies_total'] ?></td>
                                <td>
                                    <?php if($book['copies_available'] > 0): ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="delete.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this book?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <a href="edit.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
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