<?php
// core/helpers.php

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function flash($key) {
    if (!empty($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return "<div class='text-white bg-blue-600 p-2 rounded mb-4'>$message</div>";
    }
    return '';
}
