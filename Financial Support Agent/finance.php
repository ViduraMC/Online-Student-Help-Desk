<?php
    require_once 'finance_tickets.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Help Desk</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <nav>
            <ul class="nav-links">
                <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="#"><i class="fas fa-ticket-alt"></i> Tickets</a></li>
                <li><a href="#"><i class="fas fa-phone"></i> Contact Us</a></li>
                <li><a href="#"><i class="fas fa-info-circle"></i> About Us</a></li>
            </ul>
            <div class="user-section">
                <button class="logout"><i class="fas fa-sign-out-alt"></i> Log Out</button>
                <div class="account">Account_Name</div>
            </div>
        </nav>
    </header>

    <main>
        <section class="ticket-list">
            <h2>Open Tickets</h2>
            <div class="ticket-cards">
                <div class="ticket-card">
                    <div class="ticket-info">
                        <h3>ID No: 12345</h3>
                        <p>Status: Open</p>
                        <p>Issue Description: Something is not working</p>
                        <p>Creation Date: 01/09/2024</p>
                    </div>
                    <button class="view-btn">View</button>
                </div>
                <!-- Add more ticket cards as needed -->
            </div>
        </section>

        <section class="resolved-tickets">
            <h2>Resolved Tickets</h2>
            <div class="ticket-cards">
                <div class="ticket-card">
                    <div class="ticket-info">
                        <h3>ID No: 54321</h3>
                        <p>Status: Closed</p>
                        <p>Issue Description: Resolved Issue</p>
                        <p>Creation Date: 25/08/2024</p>
                    </div>
                    <button class="reopen-btn">ReOpen</button>
                </div>
                <!-- Add more ticket cards as needed -->
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-logo">Logo</div>
        <div class="footer-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>
        </div>
        <p>&copy; 2024 XXXXX University</p>
    </footer>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script> <!-- For Icons -->
    <script>
const ticketData = <?php echo $ticketData; ?>;

// Function to create a ticket card
function createTicketCard(ticket, isOpen) {
    return `
        <div class="ticket-card">
            <div class="ticket-info">
                <h3>ID No: ${ticket.id}</h3>
                <p>Status: ${ticket.status}</p>
                <p>Issue Description: ${ticket.description}</p>
                <p>Creation Date: ${ticket.creation_date}</p>
            </div>
            <button>${isOpen ? 'View' : 'ReOpen'}</button>
        </div>
    `;
}

// Populate open tickets
const openTicketsContainer = document.querySelector('.ticket-list .ticket-cards');
ticketData.openTickets.forEach(ticket => {
    openTicketsContainer.innerHTML += createTicketCard(ticket, true);
});

// Populate resolved tickets
const resolvedTicketsContainer = document.querySelector('.resolved-tickets .ticket-cards');
ticketData.resolvedTickets.forEach(ticket => {
    resolvedTicketsContainer.innerHTML += createTicketCard(ticket, false);
});
</script>
</body>
</html>
