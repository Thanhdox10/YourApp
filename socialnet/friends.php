<?php
require_once __DIR__ . "/auth.php";
require_login();

$pendingStmt = $pdo->prepare(
    "SELECT f.id, a.username, a.fullname
     FROM friendship f
     JOIN account a ON f.user_id = a.id
     WHERE f.friend_id = ? AND f.status = 'pending'
     ORDER BY f.created_at DESC"
);
$pendingStmt->execute([$_SESSION["user_id"]]);
$pendingRequests = $pendingStmt->fetchAll();

$friendsStmt = $pdo->prepare(
    "SELECT a.id, a.username, a.fullname
     FROM friendship f
     JOIN account a ON a.id = f.friend_id
     WHERE f.user_id = ? AND f.status = 'accepted'
     UNION
     SELECT a.id, a.username, a.fullname
     FROM friendship f
     JOIN account a ON a.id = f.user_id
     WHERE f.friend_id = ? AND f.status = 'accepted'
     ORDER BY fullname"
);
$friendsStmt->execute([$_SESSION["user_id"], $_SESSION["user_id"]]);
$friends = $friendsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Friends - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <?php include __DIR__ . "/menubar.php"; ?>

    <main class="container">
        <section class="card">
            <h1>Friends</h1>
            <p class="muted">Manage friend requests and accepted friends.</p>
        </section>

        <section class="card">
            <h2>Pending Friend Requests</h2>

            <?php if (count($pendingRequests) === 0): ?>
                <p class="muted">No pending friend requests.</p>
            <?php else: ?>
                <ul class="user-list">
                    <?php foreach ($pendingRequests as $request): ?>
                        <li>
                            <span>
                                <strong><?php echo h($request["fullname"]); ?></strong>
                                <span class="muted">@<?php echo h($request["username"]); ?></span>
                            </span>
                            <a class="button small" href="/socialnet/acceptfriend.php?request_id=<?php echo h((int)$request["id"]); ?>">Accept</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2>Accepted Friends</h2>

            <?php if (count($friends) === 0): ?>
                <p class="muted">No accepted friends yet.</p>
            <?php else: ?>
                <ul class="user-list">
                    <?php foreach ($friends as $friend): ?>
                        <li>
                            <span>
                                <strong><?php echo h($friend["fullname"]); ?></strong>
                                <span class="muted">@<?php echo h($friend["username"]); ?></span>
                            </span>
                            <a class="button small secondary" href="/socialnet/profile.php?owner=<?php echo h(urlencode($friend["username"])); ?>">View Profile</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
