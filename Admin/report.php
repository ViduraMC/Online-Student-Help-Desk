<?php
require_once 'db_connect.php';

function generateReport($conn, $fromDate, $toDate, $status, $category) {
    $sql = "SELECT DATE(created_at) as date, status, issue_category, COUNT(*) as count 
            FROM tickets 
            WHERE created_at BETWEEN :fromDate AND :toDate";
    $params = [':fromDate' => $fromDate, ':toDate' => $toDate];

    if ($status) {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }
    if ($category) {
        $sql .= " AND issue_category = :category";
        $params[':category'] = $category;
    }

    $sql .= " GROUP BY DATE(created_at), status, issue_category ORDER BY date";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$report = null;
$fromDate = $toDate = $status = $category = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fromDate = $_POST['from_date'] ?? null;
    $toDate = $_POST['to_date'] ?? null;
    $status = $_POST['status'] ?? null;
    $category = $_POST['category'] ?? null;

    if ($fromDate && $toDate) {
        $report = generateReport($conn, $fromDate, $toDate, $status, $category);
    }
}

// Close the connection
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Student Help Desk</title>
    <style>
        /* ... (previous CSS styles) ... */
        #chartContainer { width: 100%; height: 400px; margin-top: 20px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <!-- ... (header content) ... -->
    </header>

    <div class="container">
        <h1>Reports</h1>
        
        <div class="report-form">
            <!-- ... (form content) ... -->
        </div>

        <?php if ($report): ?>
        <div class="report-display">
            <h2>Report Results</h2>
            <div id="chartContainer">
                <canvas id="reportChart"></canvas>
            </div>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Category</th>
                    <th>Count</th>
                </tr>
                <?php foreach ($report as $row): ?>
                <tr>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['issue_category']; ?></td>
                    <td><?php echo $row['count']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Pass PHP data to JavaScript
        var reportData = <?php echo json_encode($report); ?>;
    </script>
    <script src="display.js"></script>
</body>
</html>