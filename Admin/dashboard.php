
<?php
require_once 'db_connect.php';

// Fetch ticket statistics
function getTicketStats($conn) {
    $stats = [
        'new' => 0,
        'replied' => 0,
        'closed' => 0,
        'in_progress' => 0
    ];

    $sql = "SELECT status, COUNT(*) as count FROM tickets GROUP BY status";
    $stmt = $conn->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $stats[$row['status']] = $row['count'];
    }

    return $stats;
}

// Fetch recent tickets
function getRecentTickets($conn, $limit = 3) {
    $sql = "SELECT * FROM tickets ORDER BY date DESC LIMIT :limit";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$ticketStats = getTicketStats($conn);
$recentTickets = getRecentTickets($conn);

// Close the connection
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dash.css">
</head>
<body>
<header>
        <div class="logo">Logo</div>
            <div class="header-links">
                <a href="#">Home</a>
                <a href="#">Tickets</a>
                <a href="#">Contact Us</a>
                <a href="#">About Us</a>
                <button class="logout">Log Out</button>
                <button class="account">Account_Name</button>
            </div>
        </header>

        <aside class="sidebar">
            <ul>
                <li class="active">Dashboard</li>
                <li>User & Ticket Management</li>
                <li>Reports</li>
                <li>Student Details</li>
                <li>Finance</li>
                <li>Live Chat</li>
            </ul>
        </aside>

        <main class="dashboard">
            <h1>Dashboard</h1>
    <div class="ticket-stats">
        <div class="ticket-box new-tickets">
            <h2>New Tickets</h2>
            <p><?php echo $ticketStats['new']; ?></p>
        </div>
        <div class="ticket-box replied-tickets">
            <h2>Replied Tickets</h2>
            <p><?php echo $ticketStats['replied']; ?></p>
        </div>
        <div class="ticket-box closed-tickets">
            <h2>Closed Tickets</h2>
            <p><?php echo $ticketStats['cloased']; ?></p>
        </div>
        <div class="tticket-box in-progress-tickets">
            <h2>In Progress</h2>
            <p><?php echo $ticketStats['in_progress']; ?></p>
        </div>
    </div>

    <div class="recent-tickets">
        <h2>Recent Tickets</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>User</th>
                <th>Issue Category</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($recentTickets as $ticket): ?>
            <tr>
                <td><?php echo $ticket['date']; ?></td>
                <td><?php echo $ticket['user']; ?></td>
                <td><?php echo $ticket['issue_category']; ?></td>
                <td><?php echo $ticket['status']; ?></td>
                <td><a href="info.php?id=<?php echo $ticket['id']; ?>">View</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <footer>
        <p>&copy; 2024 EverGreen University</p>
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>
        </div>
    </footer>
</html>