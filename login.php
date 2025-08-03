<?php
session_start(); // Step 1: Start the session
include 'db.php'; // Step 2: Connect to database

// Step 3: Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Step 4: Fetch user from DB
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($res);

    // Step 5: Verify password
    if ($user && password_verify($password, $user['password'])) {
        // Step 6: Store user info in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        echo "✅ Login successful. <a href='index.php'>Go to Home</a>";
    } else {
        echo "❌ Invalid username or password.";
    }
}
?>

<!-- Step 7: Login Form -->
<h2>Login</h2>
<form method="post">
  Username: <input type="text" name="username" required><br><br>
  Password: <input type="password" name="password" required><br><br>
  <button type="submit">Login</button>
</form>
