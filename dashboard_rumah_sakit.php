<?php require_once __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="node_modules/leaflet/dist/leaflet.css"> -->
    <link rel="stylesheet" href="css/main.css">
    <style>
        .card-form {
            background: #FFFFFF;
            max-width: 1100px;
            border-radius: 10px;
            opacity: 0.8px;
            box-shadow: 4px 4px 8px 0px #E6E8EC33, 0px 4px 6px 4px #0000000F;
            width: fit-content;
        }

        .card-grouping-parameter {
            border: 1px solid #05306396;
            border-radius: 10px;
            width: 480px;
            margin-bottom: 20px;
            /* height: 527px; */
        }

        .card-grouping-title {
            font-family: 'Poppins';
            font-size: 20px;
            font-weight: 500;
            line-height: 30px;
            letter-spacing: 0px;
            text-align: center;
            color: #053063;
        }

        .card-grouping-footer {
            border-top: 1px solid #05306396;
            border-radius: 10px;
            padding-top: 10px;
            padding-bottom: 10px;

            background: #EAF0F1;

            /* margin-top: auto; */
        }

        .card-container-parameter {
            height: 600px;
        }

        .card-grouping-footer-text {
            font-family: 'Poppins';
            font-size: 20px;
            font-weight: 500;
            line-height: 30px;
            letter-spacing: 0px;
            text-align: center;
        }

        .card-parameter {
            border-radius: 10px !important;
            border: 1px solid #000000;
            width: 194.27px;
            height: 129.71px;
            padding-top: 5px;
            padding-bottom: 10px;
            margin-top: 10px;
            margin-bottom: 10px;
            margin-left: auto;
            margin-right: auto;
            background-color: #FFFFFF;
            box-shadow: -4px -4px 4px 0px #00000040, 0px 4px 4px 0px #00000040;
        }

        .card-parameter-title {
            font-family: 'Plus Jakarta Sans';
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0px;
            text-align: center;
        }

        .card-parameter-value {
            font-family: 'Plus Jakarta Sans';
            font-size: 60px;
            font-weight: 700;
            line-height: 50px;
            letter-spacing: 0px;
            text-align: center;
        }

        .card-parameter-value-hour-meter {
            font-family: 'Plus Jakarta Sans';
            font-size: 40px;
            font-weight: 700;
            line-height: 29px;
            letter-spacing: 0.15px;
            text-align: center;
        }

        .card-parameter-satuan {
            font-family: 'Plus Jakarta Sans';
            font-size: 12px;
            font-weight: 700;
            line-height: 15px;
            letter-spacing: 0px;
            text-align: center;
        }

        .card-oxygen {
            background: linear-gradient(180deg, #3BB327 0%, rgba(36, 255, 0, 0.5) 100%);
        }

        .card-nitrous-oxyde {
            background: linear-gradient(180deg, #0000A0 0%, rgba(0, 0, 160, 0.6) 100%);
            color: white !important;
        }

        .card-medical-air {
            background: linear-gradient(180deg, #D5D500 0%, rgba(255, 255, 0, 0.3) 100%);
        }

        .card-vacuum {
            background: linear-gradient(180deg, #000000 0%, rgba(0, 0, 0, 0.63) 100%);
            color: white !important;
        }

        .card-carbon-dioxide {
            background: linear-gradient(180deg, #FF4B00 0%, rgba(255, 75, 0, 0.6) 100%);
        }

        .card-instrument-air {
            background-image: url("/img/bg_instrument_air.jpg");
            background-size: cover;
            background-position: center;
            /* text-shadow: 0 0 5px #000000 !important;
            color: white !important; */
            color: black !important;
            /* -webkit-text-stroke-width: 1px;
            -webkit-text-stroke-color: white; */

            /* color: white !important;
            -webkit-text-stroke-width: 0.25px !important;
            -webkit-text-stroke-color: black !important; */
        }

        .layer2-title-instrument-air {
            /* border-radius: 10px !important; */
            background-color: white;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .card-instrument-air-value {
            /* text-shadow: 0 0 5px #000000 !important; */
            color: white !important;
            -webkit-text-stroke: 0.5px black;
        }

        .center-vert-horz {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-engine-on-disabled {
            width: 70px;
            height: 43px;
            border-radius: 7px;
            background: #B5B5B5;
            text-align: center;

            font-family: 'Plus Jakarta Sans';
            font-size: 24px;
            font-weight: 700;
            line-height: 30px;
            letter-spacing: 0em;
            color: #8B8B8B;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-engine-on-enabled {
            width: 70px;
            height: 43px;
            border-radius: 7px;
            background: #05FB00;
            text-align: center;

            font-family: 'Plus Jakarta Sans';
            font-size: 24px;
            font-weight: 700;
            line-height: 30px;
            letter-spacing: 0em;
            color: #000000;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-engine-off-disabled {
            width: 70px;
            height: 43px;
            border-radius: 7px;
            background: #B5B5B5;
            text-align: center;

            font-family: 'Plus Jakarta Sans';
            font-size: 24px;
            font-weight: 700;
            line-height: 30px;
            letter-spacing: 0em;
            color: #8B8B8B;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-engine-off-enabled {
            width: 70px;
            height: 43px;
            border-radius: 7px;
            background: #FF0000;
            text-align: center;

            font-family: 'Plus Jakarta Sans';
            font-size: 24px;
            font-weight: 700;
            line-height: 30px;
            letter-spacing: 0em;
            color: #000000;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .load-status-normal-enabled {
            background: #05FB00;
            width: 122.24px;
            height: 32.85px;
            border-radius: 7px;
            border: 1px solid #000000;

            font-family: 'Plus Jakarta Sans';
            font-size: 20px;
            font-weight: 700;
            line-height: 25px;
            letter-spacing: 0em;
            text-align: center;
            color: #000000;

            margin-left: auto;
            margin-right: auto;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .load-status-normal-disabled {
            background: #B5B5B5;
            width: 122.24px;
            height: 32.85px;
            border-radius: 7px;
            border: 1px solid #7D7D7D;

            font-family: 'Plus Jakarta Sans';
            font-size: 20px;
            font-weight: 700;
            line-height: 25px;
            letter-spacing: 0em;
            text-align: center;
            color: #7D7D7D;

            margin-left: auto;
            margin-right: auto;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .load-status-overload-enabled {
            background: #FF0000;
            width: 122.24px;
            height: 32.85px;
            border-radius: 7px;
            border: 1px solid #000000;

            font-family: 'Plus Jakarta Sans';
            font-size: 20px;
            font-weight: 700;
            line-height: 25px;
            letter-spacing: 0em;
            text-align: center;
            color: #000000;

            margin-left: auto;
            margin-right: auto;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .load-status-overload-disabled {
            background: #B5B5B5;
            width: 122.24px;
            height: 32.85px;
            border-radius: 7px;
            border: 1px solid #7D7D7D;

            font-family: 'Plus Jakarta Sans';
            font-size: 20px;
            font-weight: 700;
            line-height: 25px;
            letter-spacing: 0em;
            text-align: center;
            color: #7D7D7D;

            margin-left: auto;
            margin-right: auto;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .blink-warning {
            animation: blinker-warning 1s linear infinite;
            border-radius: 10px;
        }

        @keyframes blinker-warning {
            50% {
                background-color: #FFFF00;
            }
        }

        .blink-danger {
            animation: blinker-danger 0.8s linear infinite;
            border-radius: 10px;
        }

        @keyframes blinker-danger {
            50% {
                background-color: #FF0000;
            }
        }
    </style>
</head>

<body>
    <?php include "sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Dashboard</div>
        <div class="card-form p-4">
            <div class="row justify-content-evenly" id="container_card_devices">
                <!-- <div class="col-auto">
                    <div class="card-grouping-parameter px-0 pt-2">
                        <div class="card-grouping-title mb-2">Ruang Gas Medis</div>
                        <div class="card-container-parameter mb-2 px-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="card-parameter card-oxygen">
                                        <div class="card-parameter-title mb-2">OXYGEN</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-nitrous-oxyde">
                                        <div class="card-parameter-title mb-2">NITROUS OXIDE</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-medical-air">
                                        <div class="card-parameter-title mb-2">MEDICAL AIR</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-vacuum">
                                        <div class="card-parameter-title mb-2">VACUUM</div>
                                        <div class="card-parameter-value mb-1">-25</div>
                                        <div class="card-parameter-satuan">inHg</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-carbon-dioxide">
                                        <div class="card-parameter-title mb-2">CARBON DIOXIDE</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-instrument-air">
                                        <div class="card-parameter-title mb-2">INSTRUMENT AIR</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-grouping-footer">
                            <div class="card-grouping-footer-text">Master Alarm</div>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="card-grouping-parameter px-0 pt-2">
                        <div class="card-grouping-title mb-2">Nurse Station Lantai 1</div>
                        <div class="card-container-parameter mb-2 px-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="card-parameter card-oxygen">
                                        <div class="card-parameter-title mb-2">OXYGEN</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-carbon-dioxide">
                                        <div class="card-parameter-title mb-2">CARBON DIOXIDE</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card-parameter card-instrument-air">
                                        <div class="card-parameter-title mb-2">INSTRUMENT AIR</div>
                                        <div class="card-parameter-value mb-1">6.55</div>
                                        <div class="card-parameter-satuan">Bar</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-grouping-footer">
                            <div class="card-grouping-footer-text">Master Alarm</div>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="card-grouping-parameter px-0 pt-2">
                        <div class="card-grouping-title mb-2">Ruang Gas Medis</div>
                        <div class="row mb-2 px-3 card-container-parameter align-items-start">
                            <div class="col-6">
                                <div class="card-parameter">
                                    <div class="card-parameter-title mb-3">Engine 1</div>
                                    <div class="row px-3">
                                        <div class="col-6">
                                            <div class="card-engine-on-disabled">ON</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card-engine-off-enabled">OFF</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-parameter">
                                    <div class="card-parameter-title mb-3">Engine 2</div>
                                    <div class="row px-3">
                                        <div class="col-6">
                                            <div class="card-engine-on-enabled">ON</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card-engine-off-disabled">OFF</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-parameter">
                                    <div class="card-parameter-title mb-3">Hour Meter 1</div>
                                    <div class="card-parameter-value-hour-meter mb-2">000000</div>
                                    <div class="card-parameter-satuan">Hours</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-parameter">
                                    <div class="card-parameter-title mb-3">Hour Meter 2</div>
                                    <div class="card-parameter-value-hour-meter mb-2">123456</div>
                                    <div class="card-parameter-satuan">Hours</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-parameter">
                                    <div class="card-parameter-title mb-2">Load Status 1</div>
                                    <div class="load-status-normal-enabled mb-1">NORMAL</div>
                                    <div class="load-status-overload-disabled mb-1">OVERLOAD</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card-parameter">
                                    <div class="card-parameter-title mb-2">Load Status 2</div>
                                    <div class="load-status-normal-disabled mb-1">NORMAL</div>
                                    <div class="load-status-overload-enabled mb-1">OVERLOAD</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-grouping-footer">
                            <div class="card-grouping-footer-text">Medical Compressed Air</div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
        <script src="node_modules/jquery/dist/jquery.min.js"></script>
        <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- <script src="node_modules/leaflet/dist/leaflet.js"></script> -->

        <script src="js/main.js"></script>
        <script src="js/dashboard_rumah_sakit.js"></script>
</body>

</html>