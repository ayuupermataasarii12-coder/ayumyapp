<?php
header("Content-Type: application/json");

$response = [
    "status" => "success",
    "message" => "API berjalan dengan baik",
    "data" => [
        "nama" => "Contoh User",
        "email" => "user@email.com",
        "nohp" => "08123456789",
        "pesan" => "Ini contoh pesan"
    ]
];

echo json_encode($response, JSON_PRETTY_PRINT);
exit;
