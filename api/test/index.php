<?php
header("Content-Type: application/json");

// ================= VALIDASI =================
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Device ID not found"
    ]);
    exit;
}

// ================= AMBIL DATA =================
$data = [
    "room_id"           => $_GET['id'],
    "temp"              => $_GET['temp'] ?? null,
    "humidity"          => $_GET['humidity'] ?? null,
    "room_pressure"     => $_GET['room_pressure'] ?? null,
    "oxygen"            => $_GET['oxygen'] ?? null,
    "nitrous"           => $_GET['nitrous'] ?? null,
    "air"               => $_GET['air'] ?? null,
    "vacuum"            => $_GET['vacuum'] ?? null,
    "instrument"        => $_GET['instrument'] ?? null,
    "carbon"            => $_GET['carbon'] ?? null,
    "room_status"       => $_GET['room_status'] ?? null,
    "laju_aliran_ahu"   => $_GET['laju_aliran_ahu'] ?? null,
    "logic_ahu"         => $_GET['logic_ahu'] ?? null,
    "timestamp"         => date("Y-m-d H:i:s")
];

// ================= SIMPAN (CONTOH LOG) =================
// Bisa diganti INSERT ke database
file_put_contents(
    "log_device.txt",
    json_encode($data) . PHP_EOL,
    FILE_APPEND
);

// ================= RESPONSE =================
echo json_encode([
    "status" => "success",
    "message" => "Data received",
    "data" => $data
]);
