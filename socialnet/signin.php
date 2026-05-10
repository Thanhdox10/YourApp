<?php
require_once __DIR__ . "/config.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: /socialnet/index.php");
    exit;
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM account WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: /socialnet/index.php");
            exit;
        }

        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <main class="container narrow">
        <section class="card">
            <h1>SocialNet Sign In</h1>

            <?php if ($error !== ""): ?>
                <div class="message error"><?php echo h($error); ?></div>
            <?php endif; ?>

            <form method="post" action="/socialnet/signin.php">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo h($username); ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Sign In</button>
            </form>

            <p class="muted">Create users at <a href="/admin/newuser.php">/admin/newuser.php</a>.</p>
        </section>
    </main>
</body>
</html>
