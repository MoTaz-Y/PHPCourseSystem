<?php

require_once "../app/core/Router.php";
require_once "../app/controllers/CoursesController.php";
require_once "../app/controllers/UserController.php";


set_exception_handler(function($e) {
    http_response_code($e->statusCode ?? 500);

    echo json_encode([
        "status" => "error",
        "message" => $e->message ?? "Something went wrong"
    ]);
});
// Courses Routes
Router::get('/courses', function() {
    $controller = new CourseController();
    $controller->index();
});
Router::get('/courses/{id}', function($id) {
    $controller = new CourseController();
    $controller->show($id);
});
Router::post('/courses', function() {
    $controller = new CourseController();
    $controller->store();
});

// Users Routes
Router::post('/register', function() {
    (new UserController())->register();
});

Router::post('/login', function() {
    (new UserController())->login();
});
Router::get('/users', function() {
    // $user = JWTMiddleware::handle();
    // if($user['role' !== Roles::ADMIN]) {
    //     throw new AppError('Forbidden',403);
    // }
    (new UserController())->getAllUsers();
});
Router::post('/logout', function() {
    (new UserController())->logout();
});
Router::put('/users/{id}', function($id) {
    (new UserController())->updateUser($id);
});

Router::delete('/users/{id}', function($id) {
    (new UserController())->deleteUser($id);
});
Router::resolve();