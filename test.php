<?php

// function a()
// {
//     echo "a";
//     return true;
// }

// function b()
// {
//     echo "b";
//     return false;
// }

// // $data = [];

// if (b() && a()) {
//     # code...
// }
// echo "<br>";
// if (a() && b()) {
//     # code...
// }



header('Content-Type: application/json; charset=utf-8');
echo json_encode($_SERVER);

// $target_dir = __DIR__ . "/api/web/test/";
// if (!file_exists($target_dir)) {
//     echo "not exist, creating it.";
//     mkdir($target_dir, 755);
// } else {
//     echo "exist";
// }
