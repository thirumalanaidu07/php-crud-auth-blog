<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle post creation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO posts (title, content, user_id) VALUES ('$title', '$content', $user_id)";
    mysqli_query($conn, $query);
}
?>

<!-- Welcome & Logout -->
<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<a href="logout.php">Logout</a>

<!-- Post Creation Form -->
<h3>Create New Post</h3>
<form method="post">
  Title: <input type="text" name="title" required><br><br>
  Content:<br>
  <textarea name="content" rows="5" cols="40" required></textarea><br><br>
  <button type="submit">Post</button>
</form>

<!-- Display Existing Posts -->
<h3>Your Blog Posts</h3>
<?php
$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM posts WHERE user_id = $user_id ORDER BY created_at DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px 0'>";
    echo "<h4>" . htmlspecialchars($row['title']) . "</h4>";
    echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
    echo "<small>Posted on: " . $row['created_at'] . "</small>";
    echo "<br><a href='edit.php?id=" . $row['id'] . "'>Edit</a> | ";
    echo "<a href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this post?');\">Delete</a>";
    echo "</div>";
}
?>
