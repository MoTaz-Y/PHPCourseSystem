<?php


class Cache {

    public static function remember($key, $callback, $ttl = 60) {
        $file = __DIR__ . "/cache_$key";

        if (file_exists($file) && time() - filemtime($file) < $ttl) {
            return json_decode(file_get_contents($file), true);
        }

        $data = $callback();

        file_put_contents($file, json_encode($data));

        return $data;
    }
}