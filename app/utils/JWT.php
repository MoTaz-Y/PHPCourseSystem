<?php

class JWT {

    private static $secret = "secret123";

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function generate($payload, $expiry) {
        $payload['exp'] = time() + $expiry;

        $header = self::base64UrlEncode(json_encode([
            "alg" => "HS256",
            "typ" => "JWT"
        ]));

        $payload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac("sha256", "$header.$payload", self::$secret, true);
        $signature = self::base64UrlEncode($signature);

        return "$header.$payload.$signature";
    }

    public static function verify($token) {
        $parts = explode('.', $token);

        if (count($parts) !== 3) return false;

        [$header, $payload, $signature] = $parts;

        $validSignature = self::base64UrlEncode(
            hash_hmac("sha256", "$header.$payload", self::$secret, true)
        );

        if (!hash_equals($validSignature, $signature)) return false;

        $decoded = json_decode(self::base64UrlDecode($payload), true);

        if ($decoded['exp'] < time()) return false;

        return $decoded;
    }
}


// class JWT {

//     private static $secret = "secret123";

//     public static function generate($payload) {
//         $payload['exp'] = time() + (60 * 60);
//         $header = base64_encode(json_encode(["alg" => "HS256", "typ" => "JWT"]));
//         $payload = base64_encode(json_encode($payload)); 
//         // في production هستخدم library زي firebase/php-jwt بدل implementation manual
//         $signature = hash_hmac("sha256", "$header.$payload", self::$secret, true);
//         $signature = base64_encode($signature);

//         return "$header.$payload.$signature";
//     }

//     public static function verify($token) {
//         $parts = explode('.', $token);

//         if (count($parts) !== 3) return false;

//         [$header, $payload, $signature] = $parts;

//         $validSignature = base64_encode(
//             hash_hmac("sha256", "$header.$payload", self::$secret, true)
//         );

//         if ($signature !== $validSignature) return false;

//         $decoded = json_decode(base64_decode($payload), true);

//         if ($decoded['exp'] < time()) {
//             return false; // expired
//         }
//         return $decoded;
//     }
// }