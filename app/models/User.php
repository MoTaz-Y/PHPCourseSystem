<?php
require_once("../app/utils/Database.php");

class User{
  public static function all($limit = 10, $page = 1){
    $db = Database::connect();
    $offset = ($page -1) * $limit;
    $stmt = $db->prepare(
        "SELECT id, firstname, lastname, email, role, avatar 
         FROM users 
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(":offset", (int)$offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public static function create($data){
    $db = Database::connect();
    $stmt = $db->prepare(
            "INSERT INTO users 
            (firstname, lastname, email, password, role, avatar)
            VALUES (:firstname, :lastname, :email, :password, :role, :avatar)"
        );
    $stmt->execute([
            ":firstname" => $data['firstname'],
            ":lastname" => $data['lastname'],
            ":email" => $data['email'],
            ":password" => $data['password'],
            ":role" => $data['role'] ?? 'USER',
            ":avatar" => $data['avatar'] ?? 'default.png'
        ]);
    return [
            "id" => $db->lastInsertId(),
            "email" => $data['email']
        ];

  }

  public static function findByEmail($email) {
      $db = Database::connect();

      $stmt = $db->prepare(
          "SELECT * FROM users WHERE email = :email"
      );

      $stmt->execute([":email" => $email]);

      return $stmt->fetch(PDO::FETCH_ASSOC);
  }

    public static function findById($id) {
    $db = Database::connect();

    $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([":id" => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public static function update($id, $data) {
      $db = Database::connect();

      $stmt = $db->prepare(
          "UPDATE users 
          SET firstname = :firstname, lastname = :lastname 
          WHERE id = :id"
      );

      $stmt->execute([
          ":firstname" => $data['firstname'],
          ":lastname" => $data['lastname'],
          ":id" => $id
      ]);

      return self::findById($id);
  }

  public static function delete($id) {
      $db = Database::connect();

      $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
      $stmt->execute([":id" => $id]);

      return ["message" => "User deleted"];
  }
}