<?php
require_once 'dashboard_data.php';
$dashboardData = json_encode([
    'statistics' => $statistics,
    'approvedArticles' => $approvedArticles,
    'pendingArticles' => $pendingArticles
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Help Desk</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="header">
        <div class="logo">Logo</div>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Tickets</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">About Us</a></li>
            </ul>
        </nav>
        <div class="account">
            <button class="btn">Log Out</button>
            <div class="account-name">Account_Name</div>
        </div>
    </header>

    <main>
        <div class="sidebar">
            <div class="menu-item">Dashboard</div>
            <div class="menu-item">Submit</div>
            <div class="menu-item">Knowledge Base</div>
        </div>

        <div class="content">
            <section class="statistics">
                <h2>Statistics Overview</h2>
                <div class="stats">
                    <div class="stat-item">
                        <h3>Total Views</h3>
                        <div class="stat-chart"></div>
                    </div>
                    <div class="stat-item">
                        <h3>Average Watch Time</h3>
                        <div class="stat-chart"></div>
                    </div>
                    <div class="stat-item">
                        <h3>Overall Rating</h3>
                        <div class="stat-chart"></div>
                    </div>
                </div>
            </section>

            <section class="articles">
                <h2>Approved Articles</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Article Title</th>
                            <th>Date Published</th>
                            <th>Rating</th>
                            <th>Comments</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Article Name</td>
                            <td>DD/MM/YYYY</td>
                            <td>Rating</td>
                            <td>Comments Count</td>
                            <td><span class="status popular">approved|popular</span></td>
                            <td><button class="view-btn">View</button></td>
                        </tr>
                        <tr>
                            <td>Article Name</td>
                            <td>DD/MM/YYYY</td>
                            <td>Rating</td>
                            <td>Comments Count</td>
                            <td><span class="status trending">approved|trending</span></td>
                            <td><button class="view-btn">View</button></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="pending-articles">
                <h2>Pending Articles</h2>
                <div class="article">
                    <h3>Article Name</h3>
                    <p>Author</p>
                    <p>Submitted Date</p>
                </div>
                <div class="article">
                    <h3>Article Name</h3>
                    <p>Author</p>
                    <p>Submitted Date</p>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 XXXXX University</p>
            <nav class="footer-nav">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms & Conditions</a>
                <a href="#">About Us</a>
                <a href="#">Contact</a>
            </nav>
        </div>
    </footer>
    <script>
        const dashboardData = JSON.parse('<?php echo $dashboardData; ?>');
        
        // Use dashboardData to update your HTML elements
        // For example:
        document.querySelector('.total-views').textContent = dashboardData.statistics.total_views;
        // Add more code here to update other parts of your dashboard
        </script>
</body>
<script src="java.js"></script>
</html>
