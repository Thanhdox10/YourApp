<?php
require_once __DIR__ . "/auth.php";
require_login();

$requestId = filter_input(INPUT_GET, "request_id", FILTER_VALIDATE_INT);

if ($requestId) {
    $stmt = $pdo->prepare(
        "UPDATE friendship
         SET status = 'accepted'
         WHERE id = ? AND friend_id = ? AND status = 'pending'"
    );
    $stmt->execute([$requestId, $_SESSION["user_id"]]);
}

header("Location: /socialnet/friends.php");
exit;
