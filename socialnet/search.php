<?php
require_once __DIR__ . "/auth.php";
require_login();

$search = trim($_GET["q"] ?? "");
$results = [];

if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $pdo->prepare(
        "SELECT id, username, fullname
         FROM account
         WHERE id <> ? AND (username LIKE ? OR fullname LIKE ?)
         ORDER BY fullname"
    );
    $stmt->execute([$_SESSION["user_id"], $like, $like]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <?php include __DIR__ . "/menubar.php"; ?>

    <main class="container">
        <section class="card">
            <h1>Search</h1>
            <form method="get" action="/socialnet/search.php">
                <label for="q">Search by username or fullname</label>
                <input type="text" id="q" name="q" value="<?php echo h($search); ?>">
                <button type="submit">Search</button>
            </form>
        </section>

        <section class="card">
            <h2>Results</h2>

            <?php if ($search === ""): ?>
                <p class="muted">Enter a username or fullname to search.</p>
            <?php elseif (count($results) === 0): ?>
                <p class="muted">No users found.</p>
            <?php else: ?>
                <ul class="user-list">
                    <?php foreach ($results as $user): ?>
                        <li>
                            <span>
                                <strong><?php echo h($user["fullname"]); ?></strong>
                                <span class="muted">@<?php echo h($user["username"]); ?></span>
                            </span>
                            <span>
                                <a class="button small secondary" href="/socialnet/profile.php?owner=<?php echo h(urlencode($user["username"])); ?>">View Profile</a>
                                <a class="button small" href="/socialnet/addfriend.php?friend_id=<?php echo h((int)$user["id"]); ?>">Add Friend</a>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
