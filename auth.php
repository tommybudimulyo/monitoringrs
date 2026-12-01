<?php
if (!isset($_SESSION)) {
    session_start();
}
if (
    !isset($_SESSION['level']) ||
    !isset($_SESSION['id'])
) {
    header('Location: /login.php');
    die();
}
