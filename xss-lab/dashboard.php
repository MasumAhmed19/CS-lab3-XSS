<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Crime posts data
$crimePosts = [
    [
        'id' => 1,
        'title' => 'Burglary in Mirpur Areas',
        'description' => 'Attempted break-in at retail store on Main Street. Suspect fled on foot.',
        'location' => 'Downtown, Main Street',
        'date' => '2024-06-15',
        'severity' => 'High'
    ],
    [
        'id' => 2,
        'title' => 'Vehicle Theft Report',
        'description' => 'Silver sedan reported missing from parking lot. License plate: ABC1234',
        'location' => 'Central Parking Garage',
        'date' => '2024-06-14',
        'severity' => 'Medium'
    ],
    [
        'id' => 3,
        'title' => 'Shoplifting Incident',
        'description' => 'Multiple items stolen from convenience store. CCTV footage available.',
        'location' => 'Elm Street Market',
        'date' => '2024-06-13',
        'severity' => 'Low'
    ]
];

$commentsFile = "comments.txt";

// Handle new comment submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['post_id'], $_POST['comment'])) {
    $post_id = $_POST['post_id'];
    $comment = $_POST['comment'];
    $username = $_SESSION['username'];
    $entry = "POST:" . $post_id . "|USER:" . $username . "|TEXT:" . $comment . "|TIME:" . date('Y-m-d H:i') . "\n";
    file_put_contents($commentsFile, $entry, FILE_APPEND);
}

// Parse comments
function getPostComments($post_id) {
    global $commentsFile;
    $comments = [];
    if (file_exists($commentsFile)) {
        $lines = file($commentsFile, FILE_IGNORE_NEW_LINES);
        foreach ($lines as $line) {
            if (preg_match('/POST:(\d+)\|USER:([^|]+)\|TEXT:([^|]+)\|TIME:(.+)/', $line, $matches)) {
                if ($matches[1] == $post_id) {
                    $comments[] = [
                        'user' => $matches[2],
                        'text' => $matches[3],
                        'time' => $matches[4]
                    ];
                }
            }
        }
    }
    return $comments;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crime Reporting Dashboard</title>
    <style>
        body { font-family: Arial; background-color: #f9f9f9; margin: 0; padding: 20px; }
        .header { background-color: #333; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        .logout-btn { float: right; background-color: #dc3545; padding: 8px 15px; border-radius: 3px; text-decoration: none; color: white; }
        .logout-btn:hover { background-color: #c82333; }
        .clear { clear: both; }
        .crime-post { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #007bff; border-radius: 3px; }
        .crime-post h3 { margin-top: 0; color: #333; }
        .meta { color: #666; font-size: 0.9em; margin: 8px 0; }
        .severity-high { color: #dc3545; font-weight: bold; }
        .severity-medium { color: #ff6c00; font-weight: bold; }
        .severity-low { color: #28a745; font-weight: bold; }
        .comments-section { background-color: #f5f5f5; padding: 10px; margin-top: 10px; border-radius: 3px; }
        .comment { background: white; padding: 8px; margin: 5px 0; border-left: 2px solid #ddd; }
        .comment-author { color: #555; font-weight: bold; }
        .comment-time { color: #999; font-size: 0.85em; }
        textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ddd; border-radius: 3px; }
        input[type="submit"] { background-color: #007bff; color: white; padding: 8px 15px; border: none; border-radius: 3px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Crime Reporting System</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
        <div class="clear"></div>
    </div>

    <p style="color: #666;">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>

    <?php foreach ($crimePosts as $post): ?>
    <div class="crime-post">
        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
        <div class="meta">
            <strong>Location:</strong> <?php echo htmlspecialchars($post['location']); ?><br>
            <strong>Date:</strong> <?php echo htmlspecialchars($post['date']); ?><br>
            <strong>Severity:</strong> <span class="severity-<?php echo strtolower($post['severity']); ?>"><?php echo htmlspecialchars($post['severity']); ?></span>
        </div>
        <p><?php echo htmlspecialchars($post['description']); ?></p>

        <div class="comments-section">
            <h4>Comments</h4>
            
            <?php $postComments = getPostComments($post['id']); ?>
            <?php if (count($postComments) > 0): ?>
                <?php foreach ($postComments as $comment): ?>
                <div class="comment">
                    <span class="comment-author"><?php echo htmlspecialchars($comment['user']); ?></span>
                    <span class="comment-time"><?php echo htmlspecialchars($comment['time']); ?></span><br>
                    <?php echo htmlspecialchars($comment['text']); ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #999;">No comments yet.</p>
            <?php endif; ?>

            <form method="POST" style="margin-top: 10px;">
                <textarea name="comment" rows="3" placeholder="Add a comment..." required></textarea><br><br>
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                <input type="submit" value="Post Comment">
            </form>
        </div>
    </div>
    <?php endforeach; ?>

</body>
</html>
