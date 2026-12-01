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
    <title>Medical Gas Alarm</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/node_modules/@fortawesome/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="/css/main.css">

    <style>
        .select-rumah-sakit {
            border-radius: 5px;
            border: 1px solid #000000 !important;
        }

        .select-serial-device {
            border-radius: 5px;
            border: 1px solid #000000 !important;
        }

        .form-select {
            max-width: 401px;
        }

        .btn-grafik,
        .btn-grafik:hover {
            background-color: #0455A6;
            color: white;
        }

        .btn-grafik:disabled {
            background-color: #426d99;
            color: white;
        }

        .text-modal-title {
            font-family: 'Roboto';
            font-style: normal;
            font-weight: 500;
            font-size: 36px;
            line-height: 20px;
            color: #000000;
        }

        .card-modal {
            background: #FFFFFF;
            border-radius: 25px;
        }

        .container-status-btn {
            text-align: center;
        }

        .container-status-btn>img {
            max-width: 200px !important;
            height: auto;
        }

        .container-gauge {
            width: 300px;
            height: 300px;
        }

        .gauge-backtrail {
            width: 300px;
            height: 300px;
            position: absolute;
            z-index: -95;
            margin-top: -211px;
        }

        .border-manifold {
            border: 5px solid #000 !important;
        }

        .boder-select-device {
            max-width: 500px;
            border: 3px solid #000 !important;
        }

        #printChartLog {
            border-radius: 7px;
            border: 0.5px solid #000;
            background: #0455A6;
            color: white;
        }

        .gauge-container {
            width: 300px;
            height: 300px;
            margin: 0;
            padding: 0;
        }

        .circle-yellow {
            /* background: radial-gradient(circle, rgba(255, 255, 255, 1) 15%, rgba(255, 227, 7, 1) 30%, rgba(255, 255, 255, 1) 70%); */
            /* animation: blinker-circle-yellow 1s linear infinite; */
            animation: blinker-circle-yellow normal 1s ease-in-out infinite;
        }

        .circle-red {
            /* background: radial-gradient(circle, rgba(255, 255, 255, 1) 15%, rgba(220, 53, 69, 1) 30%, rgba(255, 255, 255, 1) 70%); */
            /* animation: blinker-circle-red 1s linear infinite; */
            animation: blinker-circle-red normal 0.9s ease-in-out infinite;
        }

        @keyframes blinker-circle-yellow {
            0% {
                background: radial-gradient(circle, rgba(255, 255, 255, 1) 15%, rgba(255, 227, 7, 1) 30%, rgba(255, 255, 255, 1) 70%);
            }

            50% {
                background: radial-gradient(circle, rgba(255, 255, 255, 0.5) 15%, rgba(255, 227, 7, 0.5) 30%, rgba(255, 255, 255, 0.5) 70%);
            }

            100% {
                background: radial-gradient(circle, rgba(255, 255, 255, 1) 15%, rgba(255, 227, 7, 1) 30%, rgba(255, 255, 255, 1) 70%);
            }
        }

        @keyframes blinker-circle-red {
            0% {
                background: radial-gradient(circle, rgba(255, 255, 255, 1) 15%, rgba(220, 60, 69, 1) 30%, rgba(255, 255, 255, 1) 70%);
            }

            50% {
                background: radial-gradient(circle, rgba(255, 255, 255, 0.5) 15%, rgba(220, 60, 69, 0.5) 30%, rgba(255, 255, 255, 0.5) 70%);
            }

            100% {
                background: radial-gradient(circle, rgba(255, 255, 255, 1) 15%, rgba(220, 60, 69, 1) 30%, rgba(255, 255, 255, 1) 70%);
            }
        }

        .container-multi-gauge {
            max-width: 1100px;
            border-radius: 20px;
            background-color: white;
            padding: 10px;
            margin-bottom: 20px;
        }

        #container_hide_device {
            margin: 0;
            padding: 0;
            width: 100%;
        }

        .outer-cont-foot-ma {
            border-radius: 20px;
            border: 5px solid #000000;
            padding: 15px;
            margin-bottom: 15px;
        }

        .box-foot-name {
            border-radius: 4px;
            border: 1px solid #000000;
            margin-bottom: 15px;
            font-family: 'Plus Jakarta Sans';
            font-size: 24px;
            font-weight: 700;
            line-height: 30px;
            letter-spacing: 0em;
            min-height: 80px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .foot-name-oxy {
            background: #009900;
            color: #ffffff;
        }

        .foot-name-nit-oxy {
            background: #0000A0;
            color: #ffffff;
        }

        .foot-name-car-dxy {
            background: #FF5C18;
            color: #ffffff;
        }

        .layer2-title-gauge {
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/../../sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Medical Gas Alarm</div>
        <select class="form-select mb-2 select-rumah-sakit" id="select_rumah_sakit">
            <option value="-1">Pilih Rumah Sakit</option>
        </select>
        <select class="form-select mb-4 select-serial-device" id="select_devices">
            <option value="-1">Pilih Serial Number</option>
        </select>

        <div id="container_hide_device">
            <div style="max-width: 1100px;">
                <div class="d-flex justify-content-end align-items-center mb-3" style="margin-right: 50px;">
                    <div id="statusOnline" class="me-3" title="Loading online status">
                        <div class="spinner-border text-primary spinner-border-sm" role="status"><span
                                class="visually-hidden">Loading...</span></div>
                    </div>
                    <div>
                        <button class="btn btn-grafik px-4" data-bs-toggle="modal" data-bs-target="#modalGrafik"
                            id="btnShowModalGrafik" disabled>Grafik</button>
                    </div>
                </div>
            </div>

            <div class="container-multi-gauge" style="max-width: 1100px;">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center" id="gaugeOxy_cont_gauge"
                        style="display: none;">
                        <div id="gaugeOxy_container_warn" class="gauge-container">
                            <div class="container-gauge" id="gaugeOxy"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center" id="gaugeNitOxy_cont_gauge"
                        style="display: none;">
                        <div id="gaugeNitOxy_container_warn" class="gauge-container">
                            <div class="container-gauge" id="gaugeNitOxy"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center" id="gaugeMedAir_cont_gauge"
                        style="display: none;">
                        <div id="gaugeMedAir_container_warn" class="gauge-container">
                            <div class="container-gauge" id="gaugeMedAir"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center" id="gaugeVac_cont_gauge"
                        style="display: none;">
                        <div id="gaugeVac_container_warn" class="gauge-container">
                            <div class="container-gauge" id="gaugeVac"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center" id="gaugeInsAir_cont_gauge"
                        style="display: none;">
                        <div id="gaugeInsAir_container_warn" class="gauge-container">
                            <div class="container-gauge" id="gaugeInsAir"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center" id="gaugeCarDxy_cont_gauge"
                        style="display: none;">
                        <div id="gaugeCarDxy_container_warn" class="gauge-container">
                            <div class="container-gauge" id="gaugeCarDxy"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="max-width: 1100px; display: flex;" id="footerMasterAlarm">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="outer-cont-foot-ma text-center">
                        <div class="box-foot-name foot-name-oxy">OXYGEN MANIFOLD</div>
                        <img class="img-fluid" id="btnToggleOxy" src="/img/device_toggle_normal.svg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="outer-cont-foot-ma text-center">
                        <div class="box-foot-name foot-name-nit-oxy">NITROUS OXIDE MANIFOLD</div>
                        <img class="img-fluid" id="btnToggleNitOxiM" src="/img/device_toggle_normal.svg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="outer-cont-foot-ma text-center">
                        <div class="box-foot-name foot-name-car-dxy">CARBON DIOXIDE MANIFOLD</div>
                        <img class="img-fluid" id="btnToggleCbDioM" src="/img/device_toggle_normal.svg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Grafik -->
    <div class="modal fade" id="modalGrafik" tabindex="-1" aria-labelledby="modalGrafikLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalGrafikLabel">Grafik Master Alarm</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="showHideChartText">Data grafis kosong atau data terakhir masuk lebih dari 1 hari data
                        terakhir.</div>
                    <div id="showHideChart">
                        <div class="d-flex justify-content-end">
                            <!-- <button type="button" class="btn" id="printChartLog">Unduh</button> -->
                            <a class="btn" id="printChartLog" href="#">Unduh</a>
                        </div>
                        <div id="chartContainer">
                            <canvas id="chartMix"></canvas>
                            <hr>
                            <canvas id="chartVac"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/node_modules/chart.js/dist/chart.umd.js"></script>
    <script src="/node_modules/chartjs-plugin-autocolors/dist/chartjs-plugin-autocolors.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0/dist/chartjs-adapter-date-fns.bundle.min.js"
        integrity="sha256-6nqzDSbDjc8fLSa7Q+c6lFN7WPGQb1XhpUbdCTIbVhU=" crossorigin="anonymous"></script>

    <script src="/node_modules/highcharts/highcharts.js"></script>
    <script src="/node_modules/highcharts/highcharts-more.js"></script>
    <script src="/node_modules/highcharts/modules/solid-gauge.js"></script>
    <script src="/node_modules/print-this/printThis.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/device_medical_gas_alarm.js"></script>
</body>

</html>