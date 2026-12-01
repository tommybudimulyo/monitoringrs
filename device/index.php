<?php require_once __DIR__ . "/../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="level" content="<?php echo $_SESSION['level']; ?>">
    <title>Device</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        .container_device {
            max-width: 1000px !important;
        }

        .device-title {
            font-family: 'Plus Jakarta Sans';
            font-size: 48px;
            font-weight: 700;
            line-height: 22px;
            letter-spacing: 0px;
            text-align: left;
            margin-bottom: 20px;
            height: 50px;
        }

        .box-device {
            min-width: 500px;
            cursor: pointer;
        }

        .card-select-device {
            width: 400px;
            /* height: 400px; */
            background: #FFFFFF;
            box-shadow: 0px 10px 20px 0px #00000033;
            border-radius: 15px;
            padding-top: 50px;
            /* padding-left: 60px; */
            /* padding-right: 60px; */
            padding-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 20px;
            /* margin: 20px; */
            cursor: pointer;
        }

        .card-selec-device-title {
            margin-top: 25px;
            font-family: 'Plus Jakarta Sans';
            font-size: 28px;
            font-weight: 700;
            line-height: 22px;
            letter-spacing: 0px;
            text-align: center;
            color: #2F2F2F;

        }

        .card-select-device-image {
            height: 200px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            /* margin-left: auto;
            margin-right: auto; */
            /* width: 100%; */
        }

        .card-select-device-image-mga {
            /* background-image: url("/img/device_medical_gas_alarm.png"); */
            background-image: url("/img/IoT Nextion Tanpa MA 1.png");
        }

        .card-select-device-image-am {
            /* background-image: url("/img/automatic_manifold.png"); */
            background-image: url("/img/ACM IoT no Brand.png");
        }

        .card-select-device-image-mvs {
            /* background-image: url("/img/device_medical_vacum.png"); */
            background-image: url("/img/VS Tanpa MA_Iso 1.png");
        }

        .card-select-device-image-mca {
            /* background-image: url("/img/device_compressed_air.png"); */
            background-image: url("/img/NEW CA Iso 1.png");
        }

        .card-select-device-image-mot {
            /* background-image: url("/img/modular_operating_theater.jpg"); */
            background-image: url("/img/Ruangan_MOT_iso_1.png");
        }

        .card-select-device-image-ncs {
            /* background-image: url("/img/nurse_call_system.png"); */
            background-image: url("/img/Nurse Call System.png");
        }

        .card-select-device-disabled {
            background: #A0A0A0 !important;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/../sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="device-title">Select Device</div>
        <div class="container_device">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <a class="text-decoration-none" href="/device/medical_gas_alarm">
                        <div id="card-mga" class="card-select-device">
                            <div class="card-select-device-image card-select-device-image-mga"></div>
                            <div class="card-selec-device-title">Medical Gas Alarm</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 col-md-12">
                    <a class="text-decoration-none" href="/device/automatic_manifold">
                        <div id="card-am" class="card-select-device">
                            <div class="card-select-device-image card-select-device-image-am"></div>
                            <div class="card-selec-device-title">Automatic Manifold</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 col-md-12">
                    <a class="text-decoration-none" href="/device/medical_vacuum_suction">
                        <div id="card-mvs" class="card-select-device">
                            <div class="card-select-device-image card-select-device-image-mvs"></div>
                            <div class="card-selec-device-title">Medical Vacuum Suction</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 col-md-12">
                    <a class="text-decoration-none" href="/device/medical_gas_compressor">
                        <div id="card-mca" class="card-select-device">
                            <div class="card-select-device-image card-select-device-image-mca"></div>
                            <div class="card-selec-device-title">Medical Compressed Air</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 col-md-12">
                    <a class="text-decoration-none" href="/device/modular_operating_theater/">
                        <div id="card-mot" class="card-select-device">
                            <div class="card-select-device-image card-select-device-image-mot"></div>
                            <div class="card-selec-device-title">Operating Theater</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 col-md-12">
                    <a class="text-decoration-none" href="/device/nurse_call_system">
                        <div id="card-ncs" class="card-select-device">
                            <div class="card-select-device-image card-select-device-image-ncs"></div>
                            <div class="card-selec-device-title">Nurse Call System</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <!-- <table>
            <tr>
                <td>
                    <div class="card-select-device">
                        <div class="card-select-device-image card-select-device-image-mga"></div>
                        <div class="card-selec-device-title">Medical Gas Alarm</div>
                    </div>
                </td>
                <td>
                    <div class="card-select-device">
                        <div class="card-select-device-image card-select-device-image-am"></div>
                        <div class="card-selec-device-title">Automatic Manifold</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="card-select-device">
                        <div class="card-select-device-image card-select-device-image-mvs"></div>
                        <div class="card-selec-device-title">Medical Vacuum Suction</div>
                    </div>
                </td>
                <td>
                    <div class="card-select-device">
                        <div class="card-select-device-image card-select-device-image-mca"></div>
                        <div class="card-selec-device-title">Medical Compressed Air</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="card-select-device">
                        <div class="card-select-device-image card-select-device-image-mot"></div>
                        <div class="card-selec-device-title">Modular Operating Theater</div>
                    </div>
                </td>
                <td>
                    <div class="card-select-device">
                        <div class="card-select-device-image card-select-device-image-ncs"></div>
                        <div class="card-selec-device-title">Nurse Call System</div>
                    </div>
                </td>
            </tr>
        </table> -->
    </div>
    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/js/main.js"></script>
    <script src="/js/device.js"></script>
</body>

</html>