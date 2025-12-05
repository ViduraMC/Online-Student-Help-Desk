<?php
// Database connection details
$host = 'localhost';
$dbname = 'online help desk';
$username = 'root';
$password = '';

// Establish database connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Function to get open tickets
function getOpenTickets($pdo) {
    $stmt = $pdo->query("SELECT id, status, description, creation_date FROM tickets WHERE status = 'Open' ORDER BY creation_date DESC LIMIT 10");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get resolved tickets
function getResolvedTickets($pdo) {
    $stmt = $pdo->query("SELECT id, status, description, creation_date FROM tickets WHERE status = 'Closed' ORDER BY creation_date DESC LIMIT 10");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get data
$openTickets = getOpenTickets($pdo);
$resolvedTickets = getResolvedTickets($pdo);

// Close the database connection
$pdo = null;

// Convert data to JSON for use in JavaScript
$ticketData = json_encode([
    'openTickets' => $openTickets,
    'resolvedTickets' => $resolvedTickets
]);

// Output the JSON data (this will be used in the HTML file)
echo $ticketData;
?>