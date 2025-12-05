<?php
require_once 'db_connect.php';

function getTicketInfo($conn, $ticketId) {
    $sql = "SELECT t.*, s.name, s.email, s.course 
            FROM tickets t 
            JOIN students s ON t.student_id = s.id 
            WHERE t.id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $ticketId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

$ticketId = $_GET['id'] ?? null;
$ticketInfo = $ticketId ? getTicketInfo($conn, $ticketId) : null;

// Close the connection
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Information</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="info.css">
</head>
<body>
    <div class="container">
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
                <li>Dashboard</li>
                <li>User & Ticket Management</li>
                <li>Reports</li>
                <li>Student Details</li>
                <li>Finance</li>
                <li>Live Chat</li>
            </ul>
        </aside>
    <?php if ($ticketInfo): ?>
    <div class="ticket-info">
        <h1>Ticket Information</h1>
        <div class="ticket-details">
            <p><strong>Ticket ID Number:</strong> <?php echo $ticketInfo['id']; ?></p>
            
            <h2>Student Information</h2>
            <p><strong>ID:</strong> <?php echo $ticketInfo['student_id']; ?></p>
            <p><strong>Name:</strong> <?php echo $ticketInfo['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $ticketInfo['email']; ?></p>
            <p><strong>Course:</strong> <?php echo $ticketInfo['course']; ?></p>
            
            <h2>Issue Information</h2>
            <p><strong>Issue Type:</strong> <?php echo $ticketInfo['issue_type']; ?></p>
            <p><strong>Issue:</strong> <?php echo $ticketInfo['issue']; ?></p>
            <p><strong>Attachments:</strong> <?php echo $ticketInfo['attachments']; ?></p>
            <p><strong>Date:</strong> <?php echo $ticketInfo['date']; ?></p>
            <p><strong>Time:</strong> <?php echo $ticketInfo['time']; ?></p>
            <p><strong>Status:</strong> <?php echo $ticketInfo['status']; ?></p>
            
            <h2>Response by Support Agent</h2>
            <p><?php echo $ticketInfo['agent_response']; ?></p>
        </div>
    </div>
    <?php else: ?>
    <p>Ticket not found.</p>
    <?php endif; ?>
    <footer>
        <p>&copy; 2024 EverGreen University</p>
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>
        </div>
    </footer>
</body>
</html>