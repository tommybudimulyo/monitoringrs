<?php
require_once  __DIR__ . "/auth.php";
if ($_SESSION['level'] == 2) {
    header('Location: /dashboard_rumah_sakit');
    die();
}
header('Location: /dashboard');
die();
