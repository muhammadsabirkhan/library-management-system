<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
session_start();

if (!isset($_SESSION['staff_id'])) {
    die("Unauthorized Access");
}

$type = isset($_GET['type']) ? $_GET['type'] : '';
$start_date = isset($_GET['start']) ? trim($_GET['start']) : '';
$end_date = isset($_GET['end']) ? trim($_GET['end']) : '';

// ==========================================
// 1. OVERDUE BOOKS EXPORT
// ==========================================
if ($type == 'overdue') {
    $query = "
        SELECT bi.issue_id, b.isbn_code, b.book_title, 
               CONCAT(m.first_name, ' ', m.last_name) as member_name, m.mobile_no,
               bi.issue_date, bi.return_date,
               DATEDIFF(CURDATE(), bi.return_date) as days_overdue
        FROM book_issue bi
        JOIN book b ON bi.book_id = b.book_id
        JOIN member m ON bi.member_id = m.member_id
        WHERE bi.issue_status = 'Issued' AND bi.return_date < CURDATE()
    ";

    $params = [];
    if (!empty($start_date) && !empty($end_date)) {
        $query .= " AND bi.return_date BETWEEN :start AND :end ";
        $params['start'] = $start_date;
        $params['end'] = $end_date;
    }
    $query .= " ORDER BY bi.return_date ASC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Overdue_Books_Report_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('Issue ID', 'ISBN', 'Book Title', 'Member Name', 'Mobile', 'Issue Date', 'Due Date', 'Days Overdue'));

    foreach ($results as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

// ==========================================
// 2. FINE COLLECTIONS EXPORT
// ==========================================
elseif ($type == 'collections') {
    $query = "
        SELECT fp.fine_payment_id, fp.payment_date, 
               CONCAT(m.first_name, ' ', m.last_name) as member_name, m.mobile_no,
               fp.payment_amount
        FROM fine_payment fp
        JOIN member m ON fp.member_id = m.member_id
        WHERE 1=1
    ";

    $params = [];
    if (!empty($start_date) && !empty($end_date)) {
        $query .= " AND fp.payment_date BETWEEN :start AND :end ";
        $params['start'] = $start_date;
        $params['end'] = $end_date;
    }
    $query .= " ORDER BY fp.payment_date DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Fine_Collections_Report_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('Receipt ID', 'Payment Date', 'Member Name', 'Mobile No', 'Amount Paid (Rs)'));

    $total = 0;
    foreach ($results as $row) {
        fputcsv($output, $row);
        $total += $row['payment_amount'];
    }
    
    // Add an empty row and then the total at the bottom of the Excel file
    fputcsv($output, array('', '', '', '', ''));
    fputcsv($output, array('', '', '', 'Total Collection:', $total));

    fclose($output);
    exit();
}
?>