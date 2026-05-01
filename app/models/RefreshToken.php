<?php
class RefreshToken {

    public static function create($userId, $token) {
        $db = Database::connect();

        $stmt = $db->prepare(
            "INSERT INTO refresh_tokens (user_id, token, expires_at)
            VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 7 DAY))"
        );

        $stmt->execute([
            ":user_id" => $userId,
            ":token" => $token
        ]);
    }

    public static function find($token) {
        $db = Database::connect();

        $stmt = $db->prepare(
          "SELECT * FROM refresh_tokens WHERE token = :token"
          );

        $stmt->execute([":token" => $token]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function delete($token) {
        $db = Database::connect();

        $stmt = $db->prepare(
            "DELETE FROM refresh_tokens WHERE token = :token"
        );

        $stmt->execute([":token" => $token]);
    }
}