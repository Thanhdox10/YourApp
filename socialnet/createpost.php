<?php
require_once __DIR__ . "/auth.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = trim($_POST["content"] ?? "");

    if ($content !== "") {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        $stmt->execute([$_SESSION["user_id"], $content]);
    }
}

header("Location: /socialnet/index.php");
exit;
