<?php require_once __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">

    <style>
        .box-device {
            min-width: 400px;
        }
    </style>
</head>

<body class="d-flex align-items-stretch">
    <?php include "sideNav.php"; ?>
    <div class="flex-fill p-4" id="contentBody">
        <div class="d-flex justify-content-center mb-4">
            <div class="border p-3 bg-white rounded shadow box-device text-center">
                <img src="img/device_master_alarm.png" width="auto" height="200">
                <div class="fw-semibold fs-4">Master Alarm</div>
            </div>
        </div>
        <div class="d-flex justify-content-around">
            <div class="border p-3 bg-white rounded shadow box-device text-center">
                <img src="img/device_medical_vacum.png" width="auto" height="200">
                <div class="fw-semibold fs-4">Medical Vacuum</div>
            </div>
            <div class="border p-3 bg-white rounded shadow box-device text-center">
                <img src="img/device_compressed_air.png" width="auto" height="200">
                <div class="fw-semibold fs-4">Compressed Air</div>
            </div>
        </div>
    </div>
    <script src="node_modules/jquery/dist/jquery.min.js"></script>
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="js/device.js"></script>
</body>

</html>