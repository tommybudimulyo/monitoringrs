<?php
require_once __DIR__ . "/auth.php";
$fileName = basename($_SERVER['SCRIPT_FILENAME']);
$in = 0;
if ($fileName == "dashboard.php" || $fileName == "dashboard_rumah_sakit.php") {
    $in = 1;
} else if (strpos($_SERVER['REQUEST_URI'], "/device/") !== false) {
    $in = 2;
} else if ($fileName == "pressure_setting.php") {
    $in = 3;
} else if (strpos($_SERVER['REQUEST_URI'], "/user_management/") !== false || $fileName == "profile.php") {
    $in = 4;
}

$dashboard_link = $_SESSION['level'] != 2 ? '/dashboard' : '/dashboard_rumah_sakit';
$user_management_link = $_SESSION['level'] != 2 ? '/user_management/' : '/profile';
$user_management_text = $_SESSION['level'] != 2 ? 'User Management' : 'Profile';
?>
<style>
    body {
        margin: 0;
        font-family: "Lato", sans-serif;
    }

    .sidebar-title {
        font-family: 'Poppins';
        font-size: 16px;
        font-weight: 600;
        line-height: 16px;
        letter-spacing: 0em;
        text-align: center;
        color: #000000;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    .sidebar {
        margin: 0;
        padding: 0;
        width: 240px;
        /* background: linear-gradient(180deg, rgba(0, 125, 250, 0.5) 0%, #0051a3 50%); */
        /* background: linear-gradient(180deg, rgba(0, 125, 250, 0.5) 0%, #fff 50%); */
        /* background: linear-gradient(180deg, rgba(0, 125, 250, 0.5) 0%, #fff 90%); */
        background-color: white;
        position: fixed;
        height: 100%;
        overflow: auto;
        /* color: #000000; */
        font-family: "Inter" !important;
        font-weight: 500;
        overflow-x: hidden;
    }

    .sidebar a {
        display: block;
        /* color: black; */
        /* margin: 8px; */
        margin-left: 8px;
        margin-right: 8px;
        text-decoration: none;
    }

    .sidebar>a>div>span {
        font-family: 'Plus Jakarta Sans';
        font-size: 14px;
        font-weight: 600;
        line-height: 22px;
        letter-spacing: 0px;
        text-align: left;
        color: #A4BAD8;
    }

    .sidebar>a>div.active>span {
        color: white !important;
    }

    .cont-side {
        padding: 8px;
    }

    .cont-side.active {
        background-color: #000000;
        color: white !important;
        border-radius: 3px;
    }

    #contentBody,
    div.content {
        margin-left: 240px;
        padding: 1px 16px;
        overflow-y: auto;
    }

    .sidebar-img-username {
        display: block;
        color: black;
        margin: 8px;
        padding: 8px;
    }

    .sidebar-username {
        text-decoration: none;
        font-family: 'Inter' !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        line-height: 22px !important;
        letter-spacing: 0px !important;
        /* color: white; */
        color: black;
        text-align: center;
    }

    @media screen and (max-width: 700px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            background: #0051a3;
        }

        .sidebar a {
            float: left;
        }

        #contentBody,
        div.content {
            margin-left: 0;
        }

        .sidenav-logo-title {
            display: none;
        }
    }

    /* @media screen and (max-width: 400px) {
        .sidebar a {
            text-align: center;
            float: none;
        }

        .sidenav-logo-title {
            display: none;
        }
    } */

    #sideNavPhoto {
        object-fit: cover;
    }
</style>

<div class="sidebar">
    <div class="sidenav-logo-title">
        <!-- <div>
            <a href="/" class="sidebar-title">IoT
                Medical<br>
                Environment</a>
        </div> -->
        <div class="d-flex justify-content-center mt-2">
            <a href="/" class="mb-3 mx-auto link-body-emphasis text-decoration-none">
                <!-- <img class="mx-auto" src="/img/navside_logo.svg"> -->
                <img class="mx-auto" src="/img/Monitoring RS.png" style="width: 82px; height: auto;">
            </a>
        </div>
    </div>
    <div class="sidebar-img-username mb-3">
        <div class="row">
            <div class="col-auto"><img src="<?php echo $_SESSION['path_img']; ?>" width="40" height="40"
                    class="rounded-circle" id="sideNavPhoto"></div>
            <div class="col d-flex justify-content-center align-items-center">
                <div class="sidebar-username">
                    <?php echo $_SESSION['nama_rs']; ?>
                </div>
            </div>
        </div>
    </div>
    <a href="<?php echo $dashboard_link; ?>">
        <div class="cont-side <?php if ($in == 1)
            echo "active"; ?>">
            <?php
            if ($in == 1)
                echo "<img src=\"/img/navside_dashboard.svg\">";
            else
                echo "<img src=\"/img/navside_dashboard_grey.svg\">";
            ?>
            <span class="ms-3">Dashboard</span>
        </div>
    </a>
    <a href="/device/">
        <div class="cont-side <?php if ($in == 2)
            echo "active"; ?>">
            <?php
            if ($in == 2)
                echo "<img src=\"/img/navside_device.svg\">";
            else
                echo "<img src=\"/img/navside_device_grey.svg\">";
            ?>
            <span class="ms-3">Device</span>
        </div>
    </a>
    <a href="/pressure_setting">
        <div class="cont-side <?php if ($in == 3)
            echo "active"; ?>">
            <?php
            if ($in == 3)
                echo "<img src=\"/img/navside_pressure_setting.svg\">";
            else
                echo "<img src=\"/img/navside_pressure_setting_grey.svg\">";
            ?>
            <span class="ms-3">Pressure Setting</span>
        </div>
    </a>
    <a href="<?php echo $user_management_link; ?>">
        <div class="cont-side <?php if ($in == 4)
            echo "active"; ?>">
            <?php
            if ($in == 4)
                echo "<img src=\"/img/navside_user_management.svg\">";
            else
                echo "<img src=\"/img/navside_user_management_grey.svg\">";
            ?>
            <span class="ms-3">
                <?php echo $user_management_text; ?>
            </span>
        </div>
    </a>

    <a href="/logout">
        <div class="cont-side">
            <img src="/img/navside_logout.svg" style="width: 40px; height:auto;">
            <span class="ms-3">Logout</span>
        </div>
    </a>
</div>
<audio id="audio_beep" loop></audio>

<div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainerNotif">
    <div id="toastNotif" class="toast text-bg-success" role="alert" aria-live="assertive" aria-atomic="true">
        <!-- <div class="toast-header d-flex justify-content-between text-bg-success" id="toastNotifHead">
            <div></div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div> -->
        <div class="toast-body d-flex justify-content-between">
            <div id="toastNotifBody"></div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>