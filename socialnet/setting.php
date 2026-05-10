<?php
require_once __DIR__ . "/auth.php";
require_login();

$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $description = trim($_POST["description"] ?? "");
    $updateStmt = $pdo->prepare("UPDATE account SET description = ? WHERE id = ?");
    $updateStmt->execute([$description, $_SESSION["user_id"]]);
    $success = "Profile description updated.";
}

$stmt = $pdo->prepare("SELECT username, fullname, description FROM account WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: /socialnet/signout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <?php include __DIR__ . "/menubar.php"; ?>

    <main class="container narrow">
        <section class="card">
            <h1>Setting</h1>
            <p class="muted">Editing profile for <?php echo h($user["fullname"]); ?> (@<?php echo h($user["username"]); ?>)</p>

            <?php if ($success !== ""): ?>
                <div class="message success"><?php echo h($success); ?></div>
            <?php endif; ?>

            <form method="post" action="/socialnet/setting.php">
                <label for="description">Profile Description</label>
                <textarea id="description" name="description"><?php echo h($user["description"] ?? ""); ?></textarea>
                <button type="submit">Save</button>
            </form>
        </section>
    </main>
</body>
</html>
