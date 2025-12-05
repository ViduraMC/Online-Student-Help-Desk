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

// Function to get statistics
function getStatistics($pdo) {
    $stats = [];
    
    // Total Views
    $stmt = $pdo->query("SELECT SUM(views) as total_views FROM articles");
    $stats['total_views'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_views'];
    
    // Average Watch Time
    $stmt = $pdo->query("SELECT AVG(watch_time) as avg_watch_time FROM article_analytics");
    $stats['avg_watch_time'] = $stmt->fetch(PDO::FETCH_ASSOC)['avg_watch_time'];
    
    // Overall Rating
    $stmt = $pdo->query("SELECT AVG(rating) as overall_rating FROM articles");
    $stats['overall_rating'] = $stmt->fetch(PDO::FETCH_ASSOC)['overall_rating'];
    
    return $stats;
}

// Function to get approved articles
function getApprovedArticles($pdo) {
    $stmt = $pdo->query("SELECT title, date_published, rating, comment_count, status FROM articles WHERE status IN ('approved', 'popular', 'trending') ORDER BY date_published DESC LIMIT 10");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get pending articles
function getPendingArticles($pdo) {
    $stmt = $pdo->query("SELECT title, author, date_submitted FROM articles WHERE status = 'pending' ORDER BY date_submitted DESC LIMIT 5");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get data
$statistics = getStatistics($pdo);
$approvedArticles = getApprovedArticles($pdo);
$pendingArticles = getPendingArticles($pdo);

// Close the database connection
$pdo = null;

// You can now use these variables in your HTML file
// For example, you can convert this data to JSON for use with JavaScript:
// echo json_encode(['statistics' => $statistics, 'approvedArticles' => $approvedArticles, 'pendingArticles' => $pendingArticles]);
?>