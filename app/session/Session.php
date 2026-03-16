<?php
namespace App\Session;

class Session {
    public static function setMessage($message)
    {
        $_SESSION['message'] = $message;
    }

    public static function redirect($url,)
    {
        header("Location: $url");
        exit;
    }
}