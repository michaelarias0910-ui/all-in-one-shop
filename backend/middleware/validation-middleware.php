<?php
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/functions.php';

function validateRequest($rules, $data) {
    $missing = Validation::required($rules, $data);
    if (!empty($missing)) {
        jsonResponse(false, "Missing fields: " . implode(", ", $missing), null, 400);
    }
}
