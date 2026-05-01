<?php
class AppError extends Exception {

    public $message;
    public $statusCode;
    public function __construct($message, $statusCode = 500) {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }
    
    public function getStatusCode() {
        return $this->statusCode;
    }
}
// class AppError {
//     public $message;
//     public $statusCode;

//     public function __construct($message, $statusCode = 500) {
//         $this->message = $message;
//         $this->statusCode = $statusCode;
//     }
// }

