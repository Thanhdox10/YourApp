<?php
require_once __DIR__ . "/auth.php";
require_login();

$owner = trim($_GET["owner"] ?? "");

if ($owner !== "") {
    $stmt = $pdo->prepare("SELECT id, username, fullname, description FROM account WHERE username = ?");
    $stmt->execute([$owner]);
} else {
    $stmt = $pdo->prepare("SELECT id, username, fullname, description FROM account WHERE id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
}

$profileUser = $stmt->fetch();
$posts = [];

if ($profileUser) {
    $postsStmt = $pdo->prepare("SELECT id, content, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC");
    $postsStmt->execute([$profileUser["id"]]);
    $posts = $postsStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <?php include __DIR__ . "/menubar.php"; ?>

    <main class="container">
        <?php if (!$profileUser): ?>
            <section class="card">
                <h1>User not found.</h1>
            </section>
        <?php else: ?>
            <section class="card">
                <div class="top-row">
                    <div>
                        <h1><?php echo h($profileUser["fullname"]); ?></h1>
                        <p class="muted">@<?php echo h($profileUser["username"]); ?></p>
                    </div>

                    <?php if ((int)$profileUser["id"] !== (int)$_SESSION["user_id"]): ?>
                        <a class="button" href="/socialnet/addfriend.php?friend_id=<?php echo h((int)$profileUser["id"]); ?>&return=profile&owner=<?php echo h(urlencode($profileUser["username"])); ?>">Add Friend</a>
                    <?php endif; ?>
                </div>

                <h2>Description</h2>
                <?php if (($profileUser["description"] ?? "") === ""): ?>
                    <p class="muted">No description yet.</p>
                <?php else: ?>
                    <p><?php echo nl2br(h($profileUser["description"])); ?></p>
                <?php endif; ?>
            </section>

            <section>
                <h2>Posts</h2>

                <?php if (count($posts) === 0): ?>
                    <div class="card">
                        <p class="muted">No posts yet.</p>
                    </div>
                <?php endif; ?>

                <?php foreach ($posts as $post): ?>
                    <article class="card">
                        <div class="post-meta"><?php echo h($post["created_at"]); ?></div>
                        <div class="post-content"><?php echo nl2br(h($post["content"])); ?></div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
