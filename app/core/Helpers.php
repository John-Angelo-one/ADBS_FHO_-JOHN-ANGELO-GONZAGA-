<?php

function redirect($url) {
    header("Location: $url");
    exit;
}

function old($key, $default = '') {
    return $_POST[$key] ?? $default;
}

function flash($key, $message = null) {
    if ($message === null) {
        if (!empty($_SESSION[$key])) {
            $m = $_SESSION[$key];
            unset($_SESSION[$key]);
            return $m;
        }
        return null;
    } else {
        $_SESSION[$key] = $message;
    }
}
