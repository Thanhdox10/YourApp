<?php
require_once __DIR__ . "/config.php";

function require_login()
{
    if (empty($_SESSION["user_id"])) {
        header("Location: /socialnet/signin.php");
        exit;
    }
}
