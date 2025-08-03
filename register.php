<?php
// Step 1: Connect to database
include 'db.php';

// Step 2: Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $plainPassword = $_POST['password'];

    // Step 3: Hash the password
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    // Step 4: Check if username exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($check) > 0) {
        echo "❌ Username already exists. Please choose another.";
    } else {
        // Step 5: Insert user into database
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$hashedPassword')";
        
        if (mysqli_query($conn, $query)) {
            echo "✅ Registration successful. <a href='login.php'>Login here</a>";
        } else {
            echo "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<!-- Step 6: HTML Form -->
<h2>Register</h2>
<form method="POST">
  Username: <input type="text" name="username" required><br><br>
  Password: <input type="password" name="password" required><br><br>
  <button type="submit">Register</button>
</form>
