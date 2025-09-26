<?php
function handleError($errno, $errstr, $errfile, $errline) {
    $message = "Error [$errno]: $errstr in $errfile on line $errline";
    error_log($message);
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Internal Server Error"]);
}

function handleException($exception) {
    $message = "Uncaught Exception: " . $exception->getMessage();
    error_log($message);
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Unexpected Error"]);
}

set_error_handler("handleError");
set_exception_handler("handleException");
