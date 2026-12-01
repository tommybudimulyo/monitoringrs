<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
require_once __DIR__ . "/../../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modular Operating Theater</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        .select-serial-device {
            border-radius: 5px;
            border: 1px;
        }

        .select-serial-device {
            border-radius: 5px;
            border: 1px solid #000000 !important;
        }

        .form-select {
            max-width: 401px;
        }

        .fake-panel {
            position: relative;
        }

        .layer {
            /* background-color: rgba(0, 0, 0, 0.35); */
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/../../sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Modular Operating Theater</div>
        <select class="form-select mb-2 select-rumah-sakit" id="select_rumah_sakit">
            <option value="">--Hospital Name--</option>
        </select>
        <select class="form-select mb-4 select-serial-device" id="select_location">
            <option value="">--Serial Number Device-- Location</option>
        </select>
        <div class="fake-panel">
            <!-- <img class="img-fluid" src="/img/modular_operating_theater_template.png" -->
            <img class="img-fluid" src="/img/Operating Theatre_Device Icon.svg"
                alt="Modular Operating Theater Controller">
            <div class="layer">
            </div>
        </div>
    </div>
    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script src="/js/main.js"></script>
</body>

</html>