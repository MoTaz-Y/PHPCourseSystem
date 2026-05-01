<?php

class AuthMiddleware {

// jwt handling
    public static function handle() {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            throw new AppError("Unauthorized", 401);
        }

        $token = str_replace("Bearer ", "", $headers['Authorization']);
        $user = JWT::verify($token);

        if (!$user) {
            throw new AppError("Invalid token", 401);
        }

        return $user;
    }

// session handling
    // public static function handle() {
    //     if (session_status() === PHP_SESSION_NONE) {
    //         session_start();
    //     }

    //     if (!isset($_SESSION['user'])) {
    //         throw new AppError("Unauthorized", 401);
    //     }
    // }
}