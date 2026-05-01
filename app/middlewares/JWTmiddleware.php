<?php
class JWTMiddleware {

    public static function handle() {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            throw new AppError("No token", 401);
        }
        
        $token = str_replace("Bearer ", "", $headers['Authorization']);

        $user = JWT::verify($token);

        if (!$user) {
            throw new AppError("Invalid token", 401);
        }

        return $user;
    }
}