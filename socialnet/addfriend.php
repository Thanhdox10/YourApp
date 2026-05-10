<?php
require_once __DIR__ . "/auth.php";
require_login();

$friendId = filter_input(INPUT_GET, "friend_id", FILTER_VALIDATE_INT);
$redirect = "/socialnet/friends.php";

if (($_GET["return"] ?? "") === "profile" && isset($_GET["owner"])) {
    $redirect = "/socialnet/profile.php?owner=" . urlencode($_GET["owner"]);
}

if (!$friendId || (int)$friendId === (int)$_SESSION["user_id"]) {
    header("Location: " . $redirect);
    exit;
}

$userStmt = $pdo->prepare("SELECT id FROM account WHERE id = ?");
$userStmt->execute([$friendId]);

if (!$userStmt->fetch()) {
    header("Location: " . $redirect);
    exit;
}

$reverseStmt = $pdo->prepare("SELECT id, status FROM friendship WHERE user_id = ? AND friend_id = ?");
$reverseStmt->execute([$friendId, $_SESSION["user_id"]]);
$reverseRequest = $reverseStmt->fetch();

if ($reverseRequest) {
    if ($reverseRequest["status"] === "pending") {
        $acceptStmt = $pdo->prepare("UPDATE friendship SET status = 'accepted' WHERE id = ?");
        $acceptStmt->execute([$reverseRequest["id"]]);
    }

    header("Location: " . $redirect);
    exit;
}

$currentStmt = $pdo->prepare("SELECT id FROM friendship WHERE user_id = ? AND friend_id = ?");
$currentStmt->execute([$_SESSION["user_id"], $friendId]);

if (!$currentStmt->fetch()) {
    try {
        $insertStmt = $pdo->prepare("INSERT INTO friendship (user_id, friend_id, status) VALUES (?, ?, 'pending')");
        $insertStmt->execute([$_SESSION["user_id"], $friendId]);
    } catch (PDOException $e) {
        if (!isset($e->errorInfo[1]) || (int)$e->errorInfo[1] !== 1062) {
            throw $e;
        }
    }
}

header("Location: " . $redirect);
exit;
