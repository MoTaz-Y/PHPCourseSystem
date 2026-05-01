<?php

require_once "../app/models/Course.php";

class CourseController {

    public function index() {
        header("Content-Type: application/json");
        $limit = $_GET['limit'] ?? 10;
        $page = $_GET['page'] ?? 1;

        $courses = Course::all($limit, $page);
        // $courses = Course::all();
        // $courses = Cache::remember("courses", function() {
            
        //     return Course::all($limit, $page);
        // });
 
        Response::json($courses, 200);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['title'], $data['price'])) {
            throw new AppError("Invalid data", 400);
        }

        // AuthMiddleware::handle();
        $course = Course::create($data);

        Response::json($course, 201);
    }

//     public function store() {
//     header("Content-Type: application/json");

//     if (!isset($_POST['title'])) {
//         throw new AppError("Title is required", 400);
//     }

//     $course = Course::create($_POST);

//     echo Response::json($course, 201);
// }
    public function show($id) {
        $course = Course::find($id);
        if (!$course) {
            throw new AppError("Course not found", 404);
        }
        Response::json($course, 200);
    }

    public function edit($id) {
        $course = Course::find($id);
        if (!$course) {
            throw new AppError("Course not found", 404);
        }
        
        Response::json($course, 201);
    }
}