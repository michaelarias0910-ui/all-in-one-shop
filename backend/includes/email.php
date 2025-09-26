<?php
require_once __DIR__ . "/../classes/EmailService.php";

function sendEmail($to, $subject, $body) {
    return EmailService::send($to, $subject, $body);
}
