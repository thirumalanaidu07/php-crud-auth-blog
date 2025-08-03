<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;

// Fetch the post to be edited
if ($id) {
    $user_id = $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id AND user_id=$user_id");
    $post = mysqli_fetch_assoc($result);

    if (!$post) {
        echo "❌ Post not found or access denied.";
        exit;
    }
}

// Handle form update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn, "UPDATE posts SET title='$title', content='$content' WHERE id=$id AND user_id=" . $_SESSION['user_id']);
    header("Location: index.php");
    exit;
}
?>

<h2>Edit Post</h2>
<form method="POST">
  Title: <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required><br><br>
  Content:<br>
  <textarea name="content" rows="5" cols="40" required><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>
  <button type="submit">Update</button>
</form>
<a href="index.php">Cancel</a>
