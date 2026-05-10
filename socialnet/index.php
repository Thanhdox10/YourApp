<?php
require_once __DIR__ . "/auth.php";
require_login();

$userStmt = $pdo->prepare("SELECT id, username, fullname FROM account WHERE id = ?");
$userStmt->execute([$_SESSION["user_id"]]);
$currentUser = $userStmt->fetch();

if (!$currentUser) {
    header("Location: /socialnet/signout.php");
    exit;
}

$otherUsersStmt = $pdo->prepare("SELECT id, username, fullname FROM account WHERE id <> ? ORDER BY fullname");
$otherUsersStmt->execute([$currentUser["id"]]);
$otherUsers = $otherUsersStmt->fetchAll();

$postsStmt = $pdo->prepare(
    "SELECT p.id, p.content, p.created_at, a.username, a.fullname,
        (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
        (SELECT COUNT(*) FROM likes l2 WHERE l2.post_id = p.id AND l2.user_id = ?) AS liked_by_me
     FROM posts p
     JOIN account a ON p.user_id = a.id
     ORDER BY p.created_at DESC"
);
$postsStmt->execute([$currentUser["id"]]);
$posts = $postsStmt->fetchAll();

$commentsStmt = $pdo->prepare(
    "SELECT c.comment, c.created_at, a.username, a.fullname
     FROM comments c
     JOIN account a ON c.user_id = a.id
     WHERE c.post_id = ?
     ORDER BY c.created_at ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <?php include __DIR__ . "/menubar.php"; ?>

    <main class="container">
        <section class="card">
            <h1>Home</h1>
            <p>Signed in as <strong><?php echo h($currentUser["username"]); ?></strong>.</p>
            <p>Full name: <?php echo h($currentUser["fullname"]); ?></p>
        </section>

        <section class="card">
            <h2>Create Post</h2>
            <form method="post" action="/socialnet/createpost.php">
                <label for="content">What is on your mind?</label>
                <textarea id="content" name="content" required></textarea>
                <button type="submit">Post</button>
            </form>
        </section>

        <section class="card">
            <h2>Other Users</h2>
            <?php if (count($otherUsers) === 0): ?>
                <p class="muted">No other users yet.</p>
            <?php else: ?>
                <ul class="user-list">
                    <?php foreach ($otherUsers as $user): ?>
                        <li>
                            <span>
                                <strong><?php echo h($user["fullname"]); ?></strong>
                                <span class="muted">@<?php echo h($user["username"]); ?></span>
                            </span>
                            <a class="button small secondary" href="/socialnet/profile.php?owner=<?php echo h(urlencode($user["username"])); ?>">View Profile</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section>
            <h2>News Feed</h2>

            <?php if (count($posts) === 0): ?>
                <div class="card">
                    <p class="muted">No posts yet.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($posts as $post): ?>
                <article class="card">
                    <h3><?php echo h($post["fullname"]); ?> <span class="muted">@<?php echo h($post["username"]); ?></span></h3>
                    <div class="post-meta"><?php echo h($post["created_at"]); ?></div>
                    <div class="post-content"><?php echo nl2br(h($post["content"])); ?></div>

                    <div class="post-actions">
                        <span><?php echo h($post["like_count"]); ?> likes</span>
                        <a class="button small" href="/socialnet/like.php?post_id=<?php echo h((int)$post["id"]); ?>">
                            <?php echo h(((int)$post["liked_by_me"] > 0) ? "Unlike" : "Like"); ?>
                        </a>
                    </div>

                    <div class="comments">
                        <h4>Comments</h4>
                        <?php
                        $commentsStmt->execute([$post["id"]]);
                        $comments = $commentsStmt->fetchAll();
                        ?>

                        <?php if (count($comments) === 0): ?>
                            <p class="muted">No comments yet.</p>
                        <?php endif; ?>

                        <?php foreach ($comments as $comment): ?>
                            <div class="comment">
                                <div class="comment-meta">
                                    <strong><?php echo h($comment["fullname"]); ?></strong>
                                    @<?php echo h($comment["username"]); ?>
                                    - <?php echo h($comment["created_at"]); ?>
                                </div>
                                <div><?php echo nl2br(h($comment["comment"])); ?></div>
                            </div>
                        <?php endforeach; ?>

                        <form class="inline-form" method="post" action="/socialnet/comment.php">
                            <input type="hidden" name="post_id" value="<?php echo h((int)$post["id"]); ?>">
                            <label for="comment-<?php echo h((int)$post["id"]); ?>">Add a comment</label>
                            <textarea id="comment-<?php echo h((int)$post["id"]); ?>" name="comment" required></textarea>
                            <button type="submit">Comment</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
