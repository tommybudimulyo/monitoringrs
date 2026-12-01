<?php
require_once  __DIR__ . "/../auth.php";

if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    header('Location: /login.php');
    die();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        .text-title {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            font-size: 40px;
            line-height: 22px;
            color: #000000;
        }

        .card-main {
            background: #FFFFFF;
            border-radius: 25px !important;
        }

        .card-main-header {
            background: #0354A6;
            color: #FFFFFF;
            border-radius: 25px 25px 0px 0px !important;
            font-family: 'Inter';
            font-style: normal;
            font-weight: 600;
            font-size: 20px;
            line-height: 22px;
        }

        .btn-main {
            background: #0354A6 !important;
            border-radius: 5px !important;
        }

        .text-alamat {
            text-overflow: clip;
        }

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

        .input-form {
            background: #FFFFFF;
            border: 1px solid #000000;
            border-radius: 5px;
        }

        .btn-simpan {
            background: #29CC2F;
            border: 0.5px solid #000000 !important;
            border-radius: 7px !important;
            color: #000000;
        }

        .input-variables {
            /* background: #FFFFFF; */
            border: 1px solid #000000;
            border-radius: 5px;
            padding-left: 5px;
            padding-right: 5px;
            width: 100px;
        }

        .text-variables {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 400;
            font-size: 16px;
            width: 150px;
        }

        .input-variables-pos-1 {
            margin-left: 60px;
            text-align: center;
        }

        .input-variables-pos-2 {
            /* display: none; */
            margin-left: 25px;
            text-align: center;
        }

        .input-variables-pos-3 {
            margin-left: 20px;
            text-align: center;
        }

        .input-variables-pos-4 {
            margin-left: 30px;
            text-align: center;
        }

        .input-variables-pos-5 {
            margin-left: 175px;
            text-align: center;
        }

        .input-variables-pos-6 {
            margin-left: 165px;
            text-align: center;
        }

        table>tbody>tr {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php include "../sideNav.php"; ?>
    <div class="ps-5 py-5 overflow-x-auto" id="contentBody">
        <div class="card-main card mb-4">
            <div class="card-header card-main-header p-3">User Management</div>
            <div class="card-body overflow-x-auto">
                <button type="button" class="btn btn-primary btn-main mb-2" data-bs-toggle="modal" data-bs-target="#modalAddUser">Add User</button>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Rumah Sakit</th>
                            <th>Alamat</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody id="bodyTbUser">
                        <!-- <tr>
                            <td>1</td>
                            <td>RS. Brawijaya</td>
                            <td class="text-alamat">Jl. Dr. Saharjo No.199, RT.1/RW.1, Tebet...</td>
                            <td>-6.22454</td>
                            <td>106.84757</td>
                            <td>brawijaya@brawijayahospital.com</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>RSUD Banyumas</td>
                            <td class="text-alamat">Jl. Rumah Sakit No.1 Banyumas</td>
                            <td>-6.22454</td>
                            <td>109.2924346</td>
                            <td>brawijaya@brawijayahospital.com</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>RS. JIH Puwokerto</td>
                            <td class="text-alamat">Jl. KH. Ahmad Dahlan, Dusun III, Dukuh....</td>
                            <td>-7.409335088408417</td>
                            <td>109.27673885128246</td>
                            <td>brawijaya@brawijayahospital.com</td>
                        </tr> -->
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnUserLeft" disabled><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnUserRight" disabled><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_user">0</span> to <span id="la_user">0</span> of <span id="tt_user">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-main card">
            <div class="card-header card-main-header p-3">Log User Management</div>
            <div class="card-body overflow-x-auto">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Created</th>
                            <th>Username</th>
                            <th>Catatan</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody id="bodyTbLogUser">
                        <!-- <tr>
                            <td>1</td>
                            <td>2023-05-12 16:36:31</td>
                            <td>Super Admin</td>
                            <td>Add user</td>
                            <td>180.252.114.35</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>2023-05-12 16:36:31</td>
                            <td>Admin RS</td>
                            <td>Set Alarm setPoint</td>
                            <td>180.242.134.135</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>2023-05-12 16:36:31</td>
                            <td>Admin RS</td>
                            <td>Set Maintenance Compressed Air</td>
                            <td>180.242.119.13</td>
                        </tr> -->
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnLogUserLeft" disabled><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnLogUserRight" disabled><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_log">0</span> to <span id="la_log">0</span> of <span id="tt_log">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Add User -->
    <div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalAddUserLabel">Add User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formAddUser" method="POST" enctype="multipart/form-data" autocomplete="off">
                        <input type="text" name="action" value="user.add_user" hidden>
                        <div class="mb-2">
                            <label for="inputNamaRS">Nama Rumah Sakit</label>
                            <input class="form-control input-form" type="text" id="inputNamaRS" name="nama_rs" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputUsername">Username</label>
                            <input class="form-control input-form" type="text" id="inputUsername" name="username" autocomplete="new-password" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputPassword">Password</label>
                            <input class="form-control input-form" type="password" id="inputPassword" name="password" autocomplete="new-password" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputAlamatRS">Alamat Rumah Sakit</label>
                            <input class="form-control input-form" type="text" id="inputAlamatRS" name="alamat_rs" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputEmail">Email</label>
                            <input class="form-control input-form" type="email" id="inputEmail" name="email" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputLatitude">Latitude</label>
                            <input class="form-control input-form" type="text" id="inputLatitude" name="latitude" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputLongitude">Longitude</label>
                            <input class="form-control input-form" type="text" id="inputLongitude" name="longitude" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputPicture">Choose Picture</label>
                            <input class="form-control input-form" type="file" id="inputPicture" aria-describedby="inputPictureHelp" accept="image/png, image/gif, image/jpeg" name="foto" required>
                            <div id="inputPictureHelp" class="form-text">*Max 1Mb</div>
                            <div style="width: 100px; height: 100px">
                                <img id="previewPict" src="#" alt="Your pict" class="img-fluid rounded-circle bg-secondary w-100 h-100" style="display: none;" />
                            </div>
                        </div>
                        <div class="text-center mb-2">
                            <button class="btn btn-success btn-simpan" type="submit">Simpan</button>
                        </div>
                        <div class="alert alert-danger" role="alert" id="alertAddUser" style="display: none;"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalEditUserLabel">Edit User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formEditUser" method="POST" enctype="multipart/form-data" autocomplete="off">
                        <input type="text" name="action" value="user.edit_user" hidden>
                        <input type="text" name="id" id="inputEditId" hidden>
                        <div class="mb-2">
                            <label for="inputEditUsername">Username</label>
                            <input class="form-control input-form" type="text" id="inputEditUsername" name="username" autocomplete="new-password" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputNamaRS">Nama Rumah Sakit</label>
                            <input class="form-control input-form" type="text" id="inputEditNamaRS" name="nama_rs" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputPassword">Password</label>
                            <input class="form-control input-form" type="password" id="inputEditPassword" name="password" autocomplete="new-password">
                            <div class="form-text">*Kosongkan password jika tidak ingin merubah password</div>
                        </div>
                        <div class="mb-2">
                            <label for="inputAlamatRS">Alamat Rumah Sakit</label>
                            <input class="form-control input-form" type="text" id="inputEditAlamatRS" name="alamat_rs" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputEmail">Email</label>
                            <input class="form-control input-form" type="email" id="inputEditEmail" name="email" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputLatitude">Latitude</label>
                            <input class="form-control input-form" type="text" id="inputEditLatitude" name="latitude" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputLongitude">Longitude</label>
                            <input class="form-control input-form" type="text" id="inputEditLongitude" name="longitude" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputPicture">Choose Picture</label>
                            <input class="form-control input-form" type="file" id="inputEditPicture" aria-describedby="inputPictureHelp" accept="image/png, image/gif, image/jpeg" name="foto">
                            <div class="form-text">*Kosongkan foto jika tidak ingin merubah foto</div>
                            <div id="inputEditPictureHelp" class="form-text">*Max 1Mb</div>
                            <div style="width: 100px; height: 100px">
                                <img id="previewEditPict" src="#" alt="Your pict" class="img-fluid rounded-circle bg-secondary w-100 h-100" style="display: none;" />
                            </div>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-success btn-simpan" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Action User -->
    <div class="modal fade" id="modalActionUser" tabindex="-1" aria-labelledby="modalActionUserLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalActionUserLabel">Aksi user</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <a class="btn btn-primary mb-2 w-100" href="/user_management/device.php?id=" id="btnActUserDevice">Lihat device yang terdaftar</a>
                    <button class="btn btn-primary mb-2 w-100" id="btnActUbahInfoUser">Ubah Info User</button>
                    <button class="btn btn-danger mb-2 w-100" id="btnActHpsUser">Hapus User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalConfirm" tabindex="-1" aria-labelledby="modalConfirmLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalConfirmLabel">Apakah anda yakin?</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="modalConfirmText"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tidak</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmYes">Iya</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Log -->
    <div class="modal fade" id="modalDetailLog" tabindex="-1" aria-labelledby="modalDetailLogLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalDetailLogLabel">Perubahan setting no <span id="modalDetailLogLabelId"></span></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body overflow-x-auto p-4">
                    <div class="row mb-2">
                        <div class="col-lg-3"><label for="detail_serial_number">Serial Number</label></div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control input-form" id="detail_serial_number" name="serial_number" readonly>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-lg-3"><label for="detail_nama_ruang">Nama Ruang</label></div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control input-form" id="detail_nama_ruang" name="nama_ruang" readonly>
                        </div>
                    </div>
                    <div class="mb-4 mt-4">
                        <div class="text-center mb-2">
                            <!-- <img src="/img/pressure_setting_batas_pressure.svg" alt=""> -->
                            <img src="/img/pressure_bar_v2.png" width="543" alt="">
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="text-variables">OXYGEN</div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-1" step="0.1" id="detail_oxy_vl_l" name="oxy_vl_l" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-2" step="0.1" id="detail_oxy_l_n" name="oxy_l_n" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-3" step="0.1" id="detail_oxy_n_h" name="oxy_n_h" readonly></div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-4">
                                    <option value="Bar">Bar</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="text-variables">NITROUS OXIDE</div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-1" step="0.1" id="detail_nit_oxi_vl_l" name="nit_oxi_vl_l" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-2" step="0.1" id="detail_nit_oxi_l_n" name="nit_oxi_l_n" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-3" step="0.1" id="detail_nit_oxi_n_h" name="nit_oxi_n_h" readonly></div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-4">
                                    <option value="Bar">Bar</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="text-variables">MEDICAL AIR</div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-1" step="0.1" id="detail_med_air_vl_l" name="med_air_vl_l" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-2" step="0.1" id="detail_med_air_l_n" name="med_air_l_n" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-3" step="0.1" id="detail_med_air_n_h" name="med_air_n_h" readonly></div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-4">
                                    <option value="Bar">Bar</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="text-variables">INSTRUMENTS AIR</div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-1" step="0.1" id="detail_ins_air_vl_l" name="ins_air_vl_l" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-2" step="0.1" id="detail_ins_air_l_n" name="ins_air_l_n" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-3" step="0.1" id="detail_ins_air_n_h" name="ins_air_n_h" readonly></div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-4">
                                    <option value="Bar">Bar</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="text-variables">CARBON DIOXIDE</div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-1" step="0.1" id="detail_cb_dio_vl_l" name="cb_dio_vl_l" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-2" step="0.1" id="detail_cb_dio_l_n" name="cb_dio_l_n" readonly></div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-3" step="0.1" id="detail_cb_dio_n_h" name="cb_dio_n_h" readonly></div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-4">
                                    <option value="Bar">Bar</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="text-center mb-2">
                            <img src="/img/pressure_setting_vacuum_set.svg">
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="text-variables">VACUUM</div>
                            <div><input type="number" class="input-variables form-control input-variables-pos-5" step="0.1" id="detail_vac_vl_n" name="vac_vl_n" readonly></div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-6">
                                    <option value="inHg">inHg</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div> -->
            </div>
        </div>
    </div>

    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/js/main.js"></script>
    <script src="/js/user_management.js"></script>

</body>

</html>