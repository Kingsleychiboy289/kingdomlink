<?php
// core/Session.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentUser() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: /kingdomlink/auth/login.php");
        exit;
    }
}
