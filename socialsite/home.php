<?php
include("config.php");

// if not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId   = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<!doctype html>
<html>
<head>
  <title>Home</title>
  <link rel="stylesheet" href="css/style.css">

  <!-- Font Awesome for icons (like Instagram style) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
<a href="logout.php" style="float: right; margin-top: -40px;">Logout</a>

<!-- Post Form -->
<div class="post-form-container">
  <form method="POST" action="posts.php">
    <textarea name="content" placeholder="What's on your mind?" required></textarea><br>
    <button type="submit">Post</button>
  </form>
</div>

<h3>Timeline</h3>
<ul class="post-list">
<?php
// Fetch posts from database
$sql = "SELECT p.content, p.created_at, u.username
        FROM posts p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC";

$result = $conn->query($sql);

// Check if query executed successfully
if ($result === false) {
    echo "<li>Error: " . $conn->error . "</li>";
} else {
    // If no posts found
    if ($result->num_rows == 0) {
        echo "<li>No posts yet. Be the first to post!</li>";
    } else {
        // Loop through posts
        while ($row = $result->fetch_assoc()) {
            $postUsername = htmlspecialchars($row['username']);
            $postContent  = htmlspecialchars($row['content']);
            $postDate     = htmlspecialchars($row['created_at']);
            ?>
            <li class="post-card">
                <div class="post-header">
                    <i class="fa-regular fa-circle-user avatar"></i>
                    <div>
                      <span class="post-user"><?php echo $postUsername; ?></span><br>
                      <small class="post-time"><?php echo $postDate; ?></small>
                    </div>
                </div>
                <p class="post-content"><?php echo $postContent; ?></p>
            </li>
            <?php
        }
    }
}
?>
</ul>

<script src="js/script.js"></script>
</body>
</html>
