<?php require_once __DIR__ . "/auth.php";
if ($_SESSION['level'] == 2) {
    header('Location: /dashboard_rumah_sakit');
    die();
}
?>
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
    <link rel="stylesheet" href="node_modules/leaflet/dist/leaflet.css">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .overlay-status {
            height: 300px;
            overflow-y: auto;
        }
    </style>
</head>

<body>
    <?php include "sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="row mb-3 justify-content-around">
            <div class="col-lg-3" <?php echo $_SESSION['level'] == 2 ? "hidden" : "" ?>>
                <div class="border shadow rounded bg-white p-3">
                    <div class="text-center fs-2 fw-semibold" id="val_total_rs">--</div>
                    <div class="text-center fs-5 fw-semibold">Total Rumah Sakit</div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="border shadow rounded bg-white p-3">
                    <div class="text-center fs-2 fw-semibold" id="val_online_device">--</div>
                    <div class="text-center fs-5 fw-semibold">Online Device</div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="border shadow rounded bg-white p-3">
                    <div class="text-center fs-2 fw-semibold" id="val_offline_device">--</div>
                    <div class="text-center fs-5 fw-semibold">Offline Device</div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="border shadow rounded bg-white p-3">
                    <div class="text-center fs-2 fw-semibold" id="val_total_device">--</div>
                    <div class="text-center fs-5 fw-semibold">Total Device</div>
                </div>
            </div>
        </div>
        <div class="rounded shadow" style="height: 600px" id="mapIndonesia"></div>
    </div>
    <script src="node_modules/jquery/dist/jquery.min.js"></script>
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="node_modules/leaflet/dist/leaflet.js"></script>

    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
</body>

</html>