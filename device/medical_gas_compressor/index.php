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
    <title>Medical Gas Compressor</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        .select-rumah-sakit,
        .select-serial-device,
        #inputNamaRuang {
            border-radius: 5px;
            border: 1px solid #000000 !important;
        }

        #inputNamaRuang>button {
            border-radius: 0 5px 5px 0;
        }


        .form-select {
            max-width: 401px;
        }

        .card-engine {
            background: #FFFFFF;
            border-radius: 29px;
            /* width: 1000px; */
        }

        .txt-hour-meter {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-size: 24px;
        }

        .txt-hour-meter-number {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            /*font-size: 48px;*/
            font-size: 40px;
            line-height: 40px;
        }

        .txt-hour-meter-temp {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-size: 48px;
        }

        .txt-load-status {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-size: 24px;
        }

        .btn-img {
            cursor: pointer;
        }

        #content_device {
            margin: 0;
            padding: 0;
            width: 100%;
        }

        .container-gauge {
            width: 300px;
            height: 300px;
        }

        .gauge-container {
            width: 300px;
            height: 300px;
            margin: 0;
            padding: 0;
        }

        .gauge-backtrail {
            width: 300px;
            height: 300px;
            position: absolute;
            z-index: -95;
            margin-top: -211px;
        }

        .img-phase {
            width: 160px;
            height: auto;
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
        <div class="fs-2 mb-3 fw-bolder">Medical Gas Compressor</div>
        <select class="form-select mb-2 select-rumah-sakit" id="select_rumah_sakit">
            <option value="-1">Pilih Rumah Sakit</option>
        </select>
        <select class="form-select mb-2 select-serial-device" id="select_devices">
            <option value="-1">Pilih Serial Number</option>
        </select>
        <div id="content_device">
            <div class="mb-3" style="max-width: 401px;">
                <form id="formInputNama">
                    <div class="input-group" id="inputNamaRuang">
                        <span class="input-group-text">Nama Ruang</span>
                        <input type="text" class="form-control" placeholder="masukan nama ruang" aria-label="Nama ruang"
                            name="nama_ruang" id="inputNamaRuangData" disabled>
                        <button type="submit" class="btn btn-primary" disabled><i
                                class="fa-solid fa-floppy-disk"></i></button>
                    </div>
                </form>
            </div>

            <div class="d-flex justify-content-between align-items-center" style="max-width: 1000px;">
                <div>
                    <a href="#" id="btnMaintenance"><img src="/img/device_mesin_btn_maintenance.svg"
                            class="m-2 btn-img"></a>
                    <a href="#" id="btnReplacement"><img src="/img/device_mesin_btn_replacement.svg"
                            class="m-2 btn-img"></a>
                </div>
                <div id="statusOnline" title="Loading online status">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"><span
                            class="visually-hidden">Loading...</span></div>
                </div>
            </div>

            <div class="row" style="max-width: 1102px;">
                <div class="col-auto">
                    <div class="card-engine p-4 mb-4">
                        <div class="d-flex flex-row align-items-center mb-1">
                            <img src="/img/device_engine.svg">
                            <div class="fs-2 fw-semibold mx-3">ENGINE 1</div>
                        </div>
                        <div class="d-flex flex-row align-items-center">
                            <div class="d-flex flex-column">
                                <img src="/img/device_engine_on_grey.svg" id="1en_on" class="m-1">
                                <img src="/img/device_engine_off_grey.svg" id="1en_off" class="m-1">
                            </div>
                            <div class="d-flex flex-column">
                                <img src="/img/device_engine_emergency_grey.svg" id="1en_emergency" class="m-1">
                                <img src="/img/device_engine_warning_grey.svg" id="1en_warning" class="m-1">
                            </div>
                            <div class="d-flex flex-column text-center mx-4">
                                <div class="txt-hour-meter">Hour Meter</div>
                                <div class="txt-hour-meter-number" id="1en_hour_meter">---</div>
                                <div
                                    class="d-flex flex-row align-items-center justify-content-center txt-hour-meter-temp">
                                    <span id="1en_temp">--</span><span>℃</span><img src="/img/device_engine_temp.svg"
                                        class="ms-3">
                                </div>
                            </div>
                            <div class="d-flex flex-column mx-4">
                                <div class="text-center txt-load-status">LOAD STATUS</div>
                                <img src="/img/device_engine_sign_normal_grey.svg" id="1en_load_status_normal"
                                    class="m-1">
                                <img src="/img/device_engine_sign_overload_grey.svg" id="1en_load_status_overload"
                                    class="m-1">
                            </div>
                            <!-- <div class="d-flex flex-column mx-4">
                        <div class="text-center txt-load-status">PHASE STATUS</div>
                        <img src="/img/device_engine_sign_normal_grey.svg" id="1en_phase_status_normal" class="m-1">
                        <img src="/img/device_engine_sign_failure_grey.svg" id="1en_phase_status_failure" class="m-1">
                    </div> -->
                        </div>
                    </div>
                    <div class="card-engine p-4 mb-4">
                        <div class="d-flex flex-row align-items-center mb-1">
                            <img src="/img/device_engine.svg">
                            <div class="fs-2 fw-semibold mx-3">ENGINE 2</div>
                        </div>
                        <div class="d-flex flex-row align-items-center">
                            <div class="d-flex flex-column">
                                <img src="/img/device_engine_on_grey.svg" id="2en_on" class="m-1">
                                <img src="/img/device_engine_off_grey.svg" id="2en_off" class="m-1">
                            </div>
                            <div class="d-flex flex-column">
                                <img src="/img/device_engine_emergency_grey.svg" id="2en_emergency" class="m-1">
                                <img src="/img/device_engine_warning_grey.svg" id="2en_warning" class="m-1">
                            </div>
                            <div class="d-flex flex-column text-center mx-4">
                                <div class="txt-hour-meter">Hour Meter</div>
                                <div class="txt-hour-meter-number" id="2en_hour_meter">---</div>
                                <div
                                    class="d-flex flex-row align-items-center justify-content-center txt-hour-meter-temp">
                                    <span id="2en_temp">--</span><span>℃</span><img src="/img/device_engine_temp.svg"
                                        class="ms-3">
                                </div>
                            </div>
                            <div class="d-flex flex-column mx-4">
                                <div class="text-center txt-load-status">LOAD STATUS</div>
                                <img src="/img/device_engine_sign_normal_grey.svg" id="2en_load_status_normal"
                                    class="m-1">
                                <img src="/img/device_engine_sign_overload_grey.svg" id="2en_load_status_overload"
                                    class="m-1">
                            </div>
                            <!-- <div class="d-flex flex-column mx-4">
                        <div class="text-center txt-load-status">PHASE STATUS</div>
                        <img src="/img/device_engine_sign_normal_grey.svg" id="2en_phase_status_normal" class="m-1">
                        <img src="/img/device_engine_sign_failure_grey.svg" id="2en_phase_status_failure" class="m-1">
                    </div> -->
                        </div>
                    </div>
                </div>
                <div class="col pb-4">
                    <div class="card-engine pb-4 h-100 d-flex flex-column justify-content-between"
                        style="max-width: 324px;">
                        <div id="gaugeMedAir_container_warn" class="gauge-container mx-auto mb-4">
                            <div class="container-gauge" id="gaugeMedAir"></div>
                        </div>
                        <div class="d-flex flex-column mx-auto" style="width: fit-content">
                            <div class="text-center txt-load-status">PHASE STATUS</div>
                            <img src="/img/device_engine_sign_normal_grey.svg" id="1en_phase_status_normal"
                                class="m-1 img-phase">
                            <img src="/img/device_engine_sign_failure_grey.svg" id="1en_phase_status_failure"
                                class="m-1 img-phase">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script src="/node_modules/highcharts/highcharts.js"></script>
    <script src="/node_modules/highcharts/highcharts-more.js"></script>
    <script src="/node_modules/highcharts/modules/solid-gauge.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/device_medical_gas_compressor.js"></script>
</body>

</html>