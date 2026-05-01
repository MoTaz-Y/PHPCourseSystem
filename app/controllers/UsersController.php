<?php
require_once "../app/models/User.php";
require_once "../app/utils/Roles.php";

class UserController {

    // 🔵 Register
    public function register() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['firstname'], $data['lastname'], $data['email'], $data['password'])) {
            throw new AppError("Missing fields", 400);
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new AppError("Invalid email", 400);
        }

        if (strlen($data['password']) < 6 || strlen(trim($data['password'])) > 20) {
            throw new AppError("Password must be at least 6 chars and at most 20 chars", 400);
        }
        // check email exists
        $existing = User::findByEmail($data['email']);
        if ($existing) {
            throw new AppError("Email already exists", 400);
        }

        // hash password
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        $user = User::create($data);

        Response::json($user, 201);
    }
    // login
    public function login() {
          $data = json_decode(file_get_contents("php://input"), true);

          if (!isset($data['email'], $data['password'])) {
              throw new AppError("Missing credentials", 400);
          }

          $user = User::findByEmail($data['email']);

          if (!$user || !password_verify($data['password'], $user['password'])) {
              throw new AppError("Invalid email or password", 401);
          }

          $accessToken = JWT::generate([
                "id" => $user['id'],
                "email" => $user['email'],
                "role" => $user['role']
          ], 60 * 15);
          $refreshToken = bin2hex(random_bytes(64));
          Response::json([
                "accessToken" => $accessToken,
                "refreshToken" => $refreshToken
          ]);
          // session_start();

          // $_SESSION['user'] = [
          //     "id" => $user['id'],
          //     "email" => $user['email'],
          //     "role" => $user['role']
          // ];

          // Response::json([
          //     "message" => "Logged in successfully"
          // ]);
      }

    // 🔵 Get All Users
    public function getAllUsers() {
        $user = AuthMiddleware::handle();
        if ($user['role'] !== Roles::ADMIN) {
          throw new AppError("Forbidden", 403);
        }
        $users = User::all();
        Response::json($users);
    }

    // 🔵 logout
    public function logout() {
      session_start();

      session_unset();     
      session_destroy();   

      Response::json([
          "message" => "Logged out successfully"
      ]);
    }
    // 🔵 Update
    public function updateUser($id) {
        AuthMiddleware::handle();

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['firstname'], $data['lastname'])) {
            throw new AppError("Invalid data", 400);
        }

        $user = User::update($id, $data);

        Response::json($user);
    }

    // 🔴 Delete
    public function deleteUser($id) {
        $user = AuthMiddleware::handle();
          if ($user['role'] !== Roles::ADMIN) {
          throw new AppError("Forbidden", 403);
        }
        $deletedUser = User::delete($id);

        Response::json($deletedUser);
    }

    // 🔵 Get By $id
}