<?php
require_once __DIR__ . "/../socialnet/config.php";

$message = "";
$error = "";
$username = "";
$fullname = "";
$description = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $fullname = trim($_POST["fullname"] ?? "");
    $password = $_POST["password"] ?? "";
    $description = trim($_POST["description"] ?? "");

    if ($username === "" || $fullname === "" || $password === "") {
        $error = "Username, fullname, and password are required.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO account (username, fullname, password, description)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$username, $fullname, $passwordHash, $description]);

            $message = "User created successfully.";
            $username = "";
            $fullname = "";
            $description = "";
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                $error = "That username already exists.";
            } else {
                $error = "Could not create user.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <main class="container narrow">
        <section class="card">
            <h1>Create New User</h1>

            <?php if ($message !== ""): ?>
                <div class="message success"><?php echo h($message); ?></div>
            <?php endif; ?>

            <?php if ($error !== ""): ?>
                <div class="message error"><?php echo h($error); ?></div>
            <?php endif; ?>

            <form method="post" action="/admin/newuser.php">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo h($username); ?>" required>

                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo h($fullname); ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo h($description); ?></textarea>

                <button type="submit">Create User</button>
            </form>

            <p class="muted">After creating a user, go to <a href="/socialnet/signin.php">Sign In</a>.</p>
        </section>
    </main>
</body>
</html>
