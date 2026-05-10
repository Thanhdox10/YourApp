<?php
require_once __DIR__ . "/auth.php";
require_login();

$postId = filter_input(INPUT_GET, "post_id", FILTER_VALIDATE_INT);

if ($postId) {
    $postStmt = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
    $postStmt->execute([$postId]);

    if ($postStmt->fetch()) {
        $likedStmt = $pdo->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
        $likedStmt->execute([$postId, $_SESSION["user_id"]]);
        $liked = $likedStmt->fetch();

        if ($liked) {
            $deleteStmt = $pdo->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
            $deleteStmt->execute([$postId, $_SESSION["user_id"]]);
        } else {
            try {
                $insertStmt = $pdo->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
                $insertStmt->execute([$postId, $_SESSION["user_id"]]);
            } catch (PDOException $e) {
                if (!isset($e->errorInfo[1]) || (int)$e->errorInfo[1] !== 1062) {
                    throw $e;
                }
            }
        }
    }
}

header("Location: /socialnet/index.php");
exit;
