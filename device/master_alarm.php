<?php require_once __DIR__ . "/../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="level" content="<?php echo $_SESSION['level']; ?>">
    <title>Device: Master Alarm</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        #contentBody {
            background-color: #fff !important;
        }

        .btn-grafik,
        .btn-grafik:hover {
            background-color: #0455A6;
            color: white;
        }

        /* .btn-switch {
            cursor: pointer;
        } */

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
            /* padding-left: 50px;
            padding-right: 50px; */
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
    </style>
</head>

<body class="d-flex align-items-stretch">
    <?php include "../sideNav.php"; ?>
    <div class="flex-fill ps-5 py-5 overflow-x-auto" id="contentBody">
        <div class="fs-2 fw-bolder px-2">Device</div>
        <div class="fs-5 fw-bolder p-2" style="max-width: 1100px;">
            <!-- --No Seri-- Nama Alat -->
            <!-- <div class="fs-5 fw-bolder mb-2" id="headerTitle">--No Seri-- Nama Alat</div> -->
            <select class="form-select boder-select-device" aria-label="Pilih alat" id="selectDevice"></select>
        </div>

        <div class="p-2" style="max-width: 1100px;">
            <div class="d-flex justify-content-end align-items-center mb-3" style="margin-right: 50px;">
                <div id="statusOnline" class="me-3" title="Loading online status">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"><span
                            class="visually-hidden">Loading...</span></div>
                </div>
                <div>
                    <button class="btn btn-grafik px-4" data-bs-toggle="modal" data-bs-target="#modalGrafik"
                        id="btnShowModalGrafik">Grafik</button>
                </div>
            </div>
            <div class="bg-white rounded p-3 mb-2">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                        <!-- <canvas id="gaugeOxy"></canvas> -->
                        <div class="container-gauge" id="gaugeOxy"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                        <!-- <canvas id="gaugeNitOxy"></canvas> -->
                        <div class="container-gauge" id="gaugeNitOxy"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                        <!-- <canvas id="gaugeMedAir"></canvas> -->
                        <div class="container-gauge" id="gaugeMedAir"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                        <!-- <canvas id="gaugeVac"></canvas> -->
                        <div class="container-gauge" id="gaugeVac"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                        <!-- <canvas id="gaugeInsAir"></canvas> -->
                        <div class="container-gauge" id="gaugeInsAir"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 text-center">
                        <!-- <canvas id="gaugeCarDxy"></canvas> -->
                        <div class="container-gauge" id="gaugeCarDxy"></div>
                    </div>
                </div>
            </div>
            <div class="rounded p-2 border-manifold">
                <div class="row">
                    <div class="col-lg-4 col-sm-12">
                        <div class="mb-2">
                            <div class="px-3 mb-2">
                                <div class="border-manifold text-center fs-4 fw-bold rounded d-flex align-items-center justify-content-center text-white"
                                    style="background: #009900;" id="txtOxMan">OXYGEN MANIFOLD</div>
                            </div>
                            <div class="container-status-btn"><img src="/img/device_toggle_empty.svg"
                                    class="w-100 btn-switch" id="btnToggleOxy"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="mb-2">
                            <div class="px-3 mb-2">
                                <div class="border-manifold text-center fs-4 fw-bold rounded d-flex align-items-center justify-content-center text-white"
                                    style="background: #0000A0;" id="txtNitOxMan">NITROUS OXIDE MANIFOLD</div>
                            </div>
                            <div class="container-status-btn"><img src="/img/device_toggle_normal.svg"
                                    class="w-100 btn-switch" id="btnToggleNitOxiM"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <div class="mb-2">
                            <div class="px-3 mb-2">
                                <div class="border-manifold text-center fs-4 fw-bold rounded d-flex align-items-center justify-content-center text-white"
                                    style="background: #FF5C18;" id="txtCaDioMan">CARBON DIOXIDE MANIFOLD</div>
                            </div>
                            <div class="container-status-btn"><img src="/img/device_toggle_empty.svg"
                                    class="w-100 btn-switch" id="btnToggleCbDioM"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="row">
                <div class="col-4 container-status-btn"><img src="/img/device_toggle_empty.svg" class="w-100 btn-switch" id="btnToggleOxy"></div>
                <div class="col-4 container-status-btn"><img src="/img/device_toggle_normal.svg" class="w-100 btn-switch" id="btnToggleNitOxiM"></div>
                <div class="col-4 container-status-btn"><img src="/img/device_toggle_empty.svg" class="w-100 btn-switch" id="btnToggleCbDioM"></div>
            </div> -->
        </div>
    </div>

    <!-- Modal -->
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
    <!-- <script src="/js/gauge.min.js"></script> -->
    <!-- <script src="/node_modules/canvas-gauges/gauge.min.js"></script> -->
    <script src="/node_modules/highcharts/highcharts.js"></script>
    <script src="/node_modules/highcharts/highcharts-more.js"></script>
    <script src="/node_modules/highcharts/modules/solid-gauge.js"></script>
    <script src="/node_modules/print-this/printThis.js"></script>
    <!-- <script src="/node_modules/html2canvas/dist/html2canvas.min.js"></script> -->
    <script src="/js/main.js"></script>
    <script src="/js/device_master_alarm.js"></script>

</body>

</html>