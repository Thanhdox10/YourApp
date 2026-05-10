<?php
require_once __DIR__ . "/auth.php";
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - SocialNet</title>
    <link rel="stylesheet" href="/socialnet/style.css">
</head>
<body>
    <?php include __DIR__ . "/menubar.php"; ?>

    <main class="container narrow">
        <section class="card">
            <h1>About</h1>
            <p><strong>Student Name:</strong> YOUR NAME</p>
            <p><strong>Student Number:</strong> YOUR STUDENT NUMBER</p>
        </section>
    </main>
</body>
</html>
