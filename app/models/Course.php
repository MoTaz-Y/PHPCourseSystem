<?php

require_once "../app/utils/Database.php";

class Course {

    public static function count() {
        $db = Database::connect();

        $stmt = $db->query("SELECT COUNT(*) as total FROM courses");

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public static function all($limit = 10, $page = 1) {
        $db = Database::connect();
        $offset = ($page - 1) * $limit;
        $stmt = $db->prepare(
        "SELECT * FROM courses LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", (int)$offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Database::connect();

        $stmt = $db->prepare(
            "INSERT INTO courses (title, price) VALUES (:title, :price)"
        );

        $stmt->execute([
            ":title" => $data['title'],
            ":price" => $data['price']
        ]);

        return [
            "id" => $db->lastInsertId(),
            "title" => $data['title'],
            "price" => $data['price']
        ];
    }

    public static function find($id) {
      $db = Database::connect();
      $stmt = $db->prepare(
        "SELECT * FROM courses WHERE id = :id"
        );

      $stmt->execute([
         ":id" => $id
      ]);
       return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $data) {
      $db = Database::connect();

      $stmt = $db->prepare(
        "UPDATE courses
         SET title = :title , price = :price
         WHERE id = :id"
      );
      $stmt->execute([
        ":title" => $data['title'],
        ":price" => $data['price'],
        ":id" => $id
      ]);

      return self::find($id);
    }

    public static function delete($id) {
      $db = Database::connect();
      $stmt = $db->prepare(
        "DELETE FROM courses WHERE id= :id"
      );
      $stmt->execute([
        ":id"=> $id
        ]);
      return ["message" => "Course Deleted"];
    }

}   