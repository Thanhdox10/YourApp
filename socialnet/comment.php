<?php
require_once __DIR__ . "/auth.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postId = filter_input(INPUT_POST, "post_id", FILTER_VALIDATE_INT);
    $comment = trim($_POST["comment"] ?? "");

    if ($postId && $comment !== "") {
        $postStmt = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
        $postStmt->execute([$postId]);

        if ($postStmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
            $stmt->execute([$postId, $_SESSION["user_id"], $comment]);
        }
    }
}

header("Location: /socialnet/index.php");
exit;
