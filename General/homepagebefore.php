<?php
require_once 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Online Help Desk</title>
    <link rel="stylesheet" href="homepagebefore.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="header-container">
            <img src="C:\Users\Chanuka Gomes\OneDrive\Desktop\website\images\evergreen_logo2.png" alt="Logo" class="logo">
            <span><h1 class="title">Student Help Desk</h1></div></span>
            <nav class="nav-menu">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="C:\xampp\htdocs\OHDUS\kaushal's about us contact us file\about.html">About Us</a></li>
                    <li><a href="C:\xampp\htdocs\OHDUS\kaushal's about us contact us file\contact.html">Contact Us</a></li>
                    <li><a href="C:\xampp\htdocs\OHDUS\kaushal's about us contact us file\faq\faq.html">FAQs</a></li>
                </ul>
            </nav>
            <button class="login-button"><a href="C:\xampp\htdocs\OHDUS\loginpage_files-yasa\loginpage.html">Log In</a></button>
        </div>
    </header>

    <!-- Main Content Section -->
    <main>
        <!-- Welcome Section -->
        <section class="welcome-section">
            <h2>Welcome to Student Support Help Desk</h2>
            <p>Purpose of the help desk is to assist students...</p>
        </section>

        <!-- Types of Support Offered -->
        <section class="support-section">
            <h3>Types of Support Offered</h3>
            <div class="support-types">
                <div class="support-item">
                    <img src="support-image.jpg" alt="IT Support">
                    <p>24 x 7 IT Support</p>
                </div>
                <div class="support-item">
                    <img src="faq-image.jpg" alt="Comprehensive FAQs">
                    <p>Comprehensive FAQs</p>
                </div>
                <div class="support-item">
                    <img src="knowledgebase.jpg" alt="Knowledge Base">
                    <p>Knowledge Base</p>
                </div>
                <div class="support-item">
                    <img src="livechat.jpg" alt="Live Chat">
                    <p>Live Chat</p>
                </div>
            </div>
        </section>

        <!-- How it Works Section -->
        <section class="how-it-works">
            <h3>How It Works?</h3>
            <div class="how-it-works-steps">
                <div class="step">
                    <img src="step1.png" alt="Log In">
                    <p>Log In</p>
                </div>
                <div class="step">
                    <img src="step2.png" alt="Browse Support Topics">
                    <p>Browse Support Topics</p>
                </div>
                <div class="step">
                    <img src="step3.png" alt="Submit a Ticket">
                    <p>Submit a Ticket or Chat</p>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="cta-section">
            <h3>Start your journey from here with us</h3>
            <div class="cta-buttons">
                <div class="cta-item">
                    <button><a href="C:\xampp\htdocs\OHDUS\loginpage_files-yasa\loginpage.html">Contact Us</a></button>
                </div>
                <div class="cta-item">
                    <button><a href="C:\xampp\htdocs\OHDUS\loginpage_files-yasa\loginpage.html">Submit a Ticket</a></button>
                </div>
                <div class="cta-item">
                    <button><a href="C:\xampp\htdocs\OHDUS\loginpage_files-yasa\loginpage.html">Live Chat</a></button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Section -->
    <footer>
        <div class="footer-container">
            <img src="footer-logo.png" alt="Logo" class="footer-logo">
            <p>&copy; 2024 XXXXX University</p>
            <nav class="footer-nav">
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav>
        </div>
    </footer>
</body>
</html>
