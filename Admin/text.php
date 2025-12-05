<?php
require_once 'db_connect.php';

// Function to get users with optional filtering
function getUsers($conn, $filter = []) {
    $sql = "SELECT * FROM users";
    $where = [];
    $params = [];

    if (!empty($filter['id'])) {
        $where[] = "id = :id";
        $params[':id'] = $filter['id'];
    }
    if (!empty($filter['name'])) {
        $where[] = "name LIKE :name";
        $params[':name'] = '%' . $filter['name'] . '%';
    }
    if (!empty($filter['category'])) {
        $where[] = "category = :category";
        $params[':category'] = $filter['category'];
    }

    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to add a new user
function addUser($conn, $userData) {
    $sql = "INSERT INTO users (name, email, category) VALUES (:name, :email, :category)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        ':name' => $userData['name'],
        ':email' => $userData['email'],
        ':category' => $userData['category']
    ]);
}

// Function to update an existing user
function updateUser($conn, $userId, $userData) {
    $sql = "UPDATE users SET name = :name, email = :email, category = :category WHERE id = :id";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        ':id' => $userId,
        ':name' => $userData['name'],
        ':email' => $userData['email'],
        ':category' => $userData['category']
    ]);
}

// Function to delete a user
function deleteUser($conn, $userId) {
    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([':id' => $userId]);
}

// Function to reset a user's password
function resetUserPassword($conn, $userId) {
    $defaultPassword = 'ChangeMe123!'; // You should generate a random password in a real-world scenario
    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password = :password, reset_required = 1 WHERE id = :id";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        ':id' => $userId,
        ':password' => $hashedPassword
    ]);
}

$message = '';
$users = getUsers($conn, $_GET);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                if (addUser($conn, $_POST)) {
                    $message = "User added successfully.";
                } else {
                    $message = "Error adding user.";
                }
                break;
            case 'edit':
                if (updateUser($conn, $_POST['id'], $_POST)) {
                    $message = "User updated successfully.";
                } else {
                    $message = "Error updating user.";
                }
                break;
            case 'delete':
                if (deleteUser($conn, $_POST['id'])) {
                    $message = "User deleted successfully.";
                } else {
                    $message = "Error deleting user.";
                }
                break;
            case 'reset_password':
                if (resetUserPassword($conn, $_POST['id'])) {
                    $message = "Password reset successfully. New password: ChangeMe123!";
                } else {
                    $message = "Error resetting password.";
                }
                break;
        }
    }
    // Refresh user list after action
    $users = getUsers($conn, $_GET);
}

// Close the connection
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users & Ticket Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="text.css">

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

        <div class="user-management" role="main">
            <h1>Users & Ticket Management</h1>

            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="search-section">
                <form method="GET">
                    <input type="text" name="id" placeholder="ID" value="<?php echo $_GET['id'] ?? ''; ?>">
                    <input type="text" name="name" placeholder="Name" value="<?php echo $_GET['name'] ?? ''; ?>">
                    <select name="category">
                        <option value="">All Categories</option>
                        <option value="student" <?php echo (isset($_GET['category']) && $_GET['category'] == 'student') ? 'selected' : ''; ?>>Student</option>
                        <option value="staff" <?php echo (isset($_GET['category']) && $_GET['category'] == 'staff') ? 'selected' : ''; ?>>Staff</option>
                    </select>
                    <button type="submit">Search</button>
                </form>
            </div>

            <button onclick="showAddUserForm()">Add New User</button>

            <div id="addUserForm" style="display: none;">
                <h2>Add New User</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <input type="text" name="name" required placeholder="Name">
                    <input type="email" name="email" required placeholder="Email">
                    <select name="category" required>
                        <option value="student">Student</option>
                        <option value="staff">Staff</option>
                    </select>
                    <button type="submit">Add User</button>
                </form>
            </div>

            <div class="user-list">
                <h2>User List</h2>
                <table>
                    <tr>
                        <th>Date</th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['created_at']; ?></td>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['category']; ?></td>
                        <td>
                            <button onclick="showEditUserForm(<?php echo htmlspecialchars(json_encode($user)); ?>)">Edit</button>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')">Remove</button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="reset_password">
                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                <button type="submit" onclick="return confirm('Are you sure you want to reset this user\'s password?')">Reset Password</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>

    <div id="editUserForm" style="display: none;">
        <h2>Edit User</h2>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editUserId">
            <input type="text" name="name" id="editUserName" required>
            <input type="email" name="email" id="editUserEmail" required>
            <select name="category" id="editUserCategory" required>
                <option value="student">Student</option>
                <option value="staff">Staff</option>
            </select>
            <button type="submit">Update User</button>
        </form>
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

    <script>
        function showAddUserForm() {
            document.getElementById('addUserForm').style.display = 'block';
        }

        function showEditUserForm(user) {
            document.getElementById('editUserId').value = user.id;
            document.getElementById('editUserName').value = user.name;
            document.getElementById('editUserEmail').value = user.email;
            document.getElementById('editUserCategory').value = user.category;
            document.getElementById('editUserForm').style.display = 'block';
        }
    </script>
</body>
</html>