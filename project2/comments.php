<?php
// @ASSESSME.USERID: yc5185
// @ASSESSME.AUTHOR: Yuyao Cai
// @ASSESSME.DESCRIPTION: FINAL PROJECT
// @ASSESSME.ANALYZE: YES

// Path to comments file
$comments_file = 'comments.txt';

// Initialize error messages
$name_error = $comment_error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(strip_tags($_POST['name'] ?? ''));
    $comment = trim(strip_tags($_POST['comment'] ?? ''));
    if ($name === '') {
        $name_error = "Please enter your name.";
    }
    if ($comment === '') {
        $comment_error = "Please enter a comment.";
    }
    if (!$name_error && !$comment_error) {
        $entry = date('Y-m-d H:i:s') . '|' . $name . '|' . $comment . "\n";
        file_put_contents($comments_file, $entry, FILE_APPEND | LOCK_EX);
        header("Location: " . $_SERVER['PHP_SELF']); // Prevent resubmission on refresh
        exit;
    }
}

// Read existing comments
$comments = [];
if (file_exists($comments_file)) {
    $lines = file($comments_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($date, $name, $comment) = explode('|', $line, 3);
        $comments[] = ['date' => $date, 'name' => $name, 'comment' => $comment];
    }
}
?>

<section class="grading-comments">
    <h3>Leave a Comment</h3>
    <form method="post">
        <label for="name">Name:</label><br>
        <input type="text" name="name" id="name" required>
        <span style="color:red;"><?= $name_error ?></span><br><br>

        <label for="comment">Comment:</label><br>
        <textarea name="comment" id="comment" rows="4" required></textarea>
        <span style="color:red;"><?= $comment_error ?></span><br>

        <button type="submit" class="btn">Post Comment</button>
    </form>

    <h4>Previous Comments</h4>
    <?php if ($comments): ?>
        <ul>
            <?php foreach ($comments as $entry): ?>
                <li>
                    <strong><?= htmlspecialchars($entry['name']) ?></strong>
                    (<?= $entry['date'] ?>):<br>
                    <?= nl2br(htmlspecialchars($entry['comment'])) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No comments yet.</p>
    <?php endif; ?>
</section>
