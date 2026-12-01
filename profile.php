<?php
require_once __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        .container-card {
            max-width: 1100px;
            border-radius: 15px;
            background-color: #FFFFFF;
            /* padding: 15px; */
            padding-top: 15px;
            padding-left: 25px;
            padding-right: 25px;
            padding-bottom: 15px;
        }

        .container-photo {
            width: 100px;
            height: 100px;
            border: 1px solid #000000;
            background-size: contain;
        }

        .btn-simpan {
            background-color: #009900;
            border: 1px solid #000000;
            border-radius: 7px;
            color: #FFFFFF;

            font-family: 'Plus Jakarta Sans';
            font-size: 16px;
            font-weight: 500;
            line-height: 22px;
            letter-spacing: 0px;
            text-align: center;

            width: 119px;
            height: 41px;

            -moz-transition: all .2s ease-in;
            -o-transition: all .2s ease-in;
            -webkit-transition: all .2s ease-in;
            transition: all .2s ease-in;
        }

        .btn-simpan:hover {
            background-color: #007d00;
        }

        .input-data {
            border-radius: 20px;
            border: 1px solid #000000;
            background: #FFFFFF;
        }

        .input-label {
            margin-bottom: 0px;
            margin-left: 10px;
            font-family: 'Inter';
            font-size: 16px;
            font-weight: 300;
            line-height: 22px;
            letter-spacing: 0px;
            text-align: left;
        }

        #img_photo {
            object-fit: cover;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Profile</div>
        <div class="container-card">
            <img class="rounded-circle container-photo mb-3"
                src="/api/web/images/1709171303_Leonardo_Diffusion_A_vibrant_colorful_logo_of_an_IoT_device_on_1.jpg"
                alt="" id="img_photo">
            <form id="formProfile" method="POST" enctype="multipart/form-data" autocomplete="one-time-code">
                <input type="hidden" name="action" value="profile.update_my_user">
                <input type="file" name="new_photo" id="inputNewPhoto" hidden>
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="mb-2">
                            <label for="inputUsername" class="form-label input-label">Username</label>
                            <input type="text" class="form-control input-data" id="inputUsername" name="username"
                                autocomplete="new-password" aria-describedby="userHelp">
                            <div id="userHelp" class="form-text" style="margin-left: 10px;">*Kosongkan kolom jika tidak
                                ingin merubah username</div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="mb-2">
                            <label for="inputNamaRs" class="form-label input-label">Nama Rumah Sakit</label>
                            <input type="text" class="form-control input-data" id="inputNamaRs" name="nama_rs" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="mb-2">
                            <label for="inputPassword" class="form-label input-label">Password</label>
                            <input type="password" class="form-control input-data" name="password" id="inputPassword"
                                aria-describedby="pwHelp" autocomplete="new-password">
                            <div id="pwHelp" class="form-text" style="margin-left: 10px;">*Kosongkan kolom jika tidak
                                ingin merubah password</div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="mb-2">
                            <label for="inputEmail" class="form-label input-label">Email</label>
                            <input type="email" class="form-control input-data" name="email" id="inputEmail" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="mb-4">
                            <label for="inputAlamat" class="form-label input-label">Alamat Rumah Sakit</label>
                            <textarea type="text" class="form-control input-data" name="alamat_rs" id="inputAlamat"
                                style="min-height: 132px;" required></textarea>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <button class="btn-simpan" type="submit">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/profile.js"></script>
</body>

</html>