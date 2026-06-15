<?php
include 'db.php';

if(isset($_POST['submit_comment'])){
    $user = $_POST['user'];
    $comment = $_POST['comment'];

    // Vulnerable Code: সরাসরি ইনসার্ট হচ্ছে (Stored XSS)
    $insert_query = "INSERT INTO comments (user, comment_text) VALUES ('$user', '$comment')";
    mysqli_query($conn, $insert_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Discussion & Feedback</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; padding: 2rem; margin: 0; }
        .container { max-width: 700px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { color: #111827; margin-top: 0; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.5rem; color: #4b5563; font-weight: 500; }
        input[type="text"], textarea { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; outline: none; box-sizing: border-box; font-family: inherit; }
        textarea { resize: vertical; min-height: 100px; }
        input[type="submit"] { padding: 0.75rem 1.5rem; background: #6366f1; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; transition: background 0.3s; }
        input[type="submit"]:hover { background: #4f46e5; }
        .comments-section { margin-top: 2rem; }
        .comment-box { background: #f9fafb; padding: 1.2rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid #e5e7eb; }
        .user-name { font-weight: bold; color: #4f46e5; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 8px; }
        .user-avatar { width: 30px; height: 30px; background: #c7d2fe; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; color: #4f46e5; font-weight: bold; }
        .comment-text { color: #374151; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Exam Portal Discussion</h2>
        <form method="POST">
            <div class="form-group">
                <label>Your Name</label>
                <input type="text" name="user" placeholder="e.g. Student Name or Admin">
            </div>
            <div class="form-group">
                <label>Leave a Comment or Feedback</label>
                <textarea name="comment" placeholder="Write your thoughts here..."></textarea>
            </div>
            <input type="submit" name="submit_comment" value="Post Comment">
        </form>

        <div class="comments-section">
            <h3>Recent Comments</h3>
            <?php
            $fetch_query = "SELECT * FROM comments ORDER BY id DESC";
            $result = mysqli_query($conn, $fetch_query);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)) {
                    // Avatar-এর জন্য নামের প্রথম অক্ষর নেওয়া
                    $initial = strtoupper(substr($row['user'], 0, 1));
                    
                    echo "<div class='comment-box'>";
                    // Vulnerable: Outputting data without htmlspecialchars()
                    echo "<div class='user-name'><span class='user-avatar'>{$initial}</span> " . $row['user'] . "</div>";
                    echo "<div class='comment-text'>" . $row['comment_text'] . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color: #6b7280;'>No comments yet. Be the first to comment!</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>