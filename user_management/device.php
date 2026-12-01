<?php
require_once __DIR__ . "/../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Automatic Manifold</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        table>tbody>tr {
            cursor: pointer;
        }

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
            /* background: #FFFFFF; */
            border: 1px solid #000000;
            border-radius: 5px;
        }

        .btn-simpan {
            background: #29CC2F;
            border: 0.5px solid #000000 !important;
            border-radius: 7px !important;
            color: #000000;
        }

        .btn-pagination,
        .btn-pagination:hover {
            background-color: #0354A6 !important;
            color: #FFFFFF;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/../sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="card-main card mb-4">
            <div class="card-header card-main-header p-3" id="headerName">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-primary btn-main mb-2" data-bs-toggle="modal"
                    data-bs-target="#modalAddDevice">Add Device</button>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Device</th>
                            <th>Serial Number</th>
                            <th>Tanggal Dipasang</th>
                            <th>Nama Penanggung Jawab</th>
                        </tr>
                    </thead>
                    <tbody id="bodyTbDevice">
                        <!-- <tr>
                            <td>1</td>
                            <td>Master Alarm</td>
                            <td>AI-ON25678321</td>
                            <td>20-03-2023</td>
                            <td>Wahyu</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Medical Gas Vacuum Suction</td>
                            <td>VS-84591959</td>
                            <td>04-02-2023</td>
                            <td>Dimas</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Medical Gas Compressed Air</td>
                            <td>CA-63746764</td>
                            <td>12-01-2023</td>
                            <td>Erik</td>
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
                <!-- <nav aria-label="Page navigation example">
                    <ul class="pagination">
                        <li class="page-item"><a class="page-link btn-pagination" href="#">Previous</a></li>
                        <li class="page-item"><a class="page-link btn-pagination" href="#">Next</a></li>
                    </ul>
                </nav> -->
            </div>
        </div>
    </div>

    <!-- Modal Add Device -->
    <div class="modal fade" id="modalAddDevice" tabindex="-1" aria-labelledby="modalAddDeviceLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalAddDeviceLabel">Add Device</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formAddDevice">
                        <div class="mb-2">
                            <label for="inputJenisDevice">Pilih Device</label>
                            <select class="form-select input-form" id="inputJenisDevice" name="jenis">
                                <option value="master_alarm" selected>Master Alarm</option>
                                <option value="area_alarm">Area Alarm</option>
                                <option value="compressed_air">Compressed Air</option>
                                <option value="medical_vacuum">Medical Vacuum</option>
                                <option value="automatic_manifold" disabled>Automatic Manifold</option>
                                <option value="modular_operating_theater" disabled>Modular Operating Theater</option>
                                <option value="nurse_call_system" disabled>Nurse Call System</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="InputSerialNumber">Serial Number</label>
                            <input class="form-control input-form" type="text" id="InputSerialNumber"
                                name="serial_number" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputTanggalDipasang">Tanggal Dipasang</label>
                            <input class="form-control input-form" type="date" id="inputTanggalDipasang"
                                name="tanggal_dipasang" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputNamaPenanggungJawab">Nama Penanggung Jawab</label>
                            <input class="form-control input-form" type="text" id="inputNamaPenanggungJawab"
                                name="nama_penanggung_jawab" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-success btn-simpan" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Device -->
    <div class="modal fade" id="modalEditDevice" tabindex="-1" aria-labelledby="modalEditDeviceLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalEditDeviceLabel">Edit Device</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formEditDevice">
                        <input type="text" name="id" value="" id="InputEditId" hidden>
                        <div class="mb-2">
                            <label for="inputEditJenisDevice">Pilih Device</label>
                            <select class="form-select input-form" id="inputEditJenisDevice" name="jenis">
                                <option value="master_alarm" selected>Master Alarm</option>
                                <option value="area_alarm">Area Alarm</option>
                                <option value="compressed_air">Compressed Air</option>
                                <option value="medical_vacuum">Medical Vacuum</option>
                                <option value="automatic_manifold" disabled>Automatic Manifold</option>
                                <option value="modular_operating_theater" disabled>Modular Operating Theater</option>
                                <option value="nurse_call_system" disabled>Nurse Call System</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="InputEditSerialNumber">Serial Number</label>
                            <input class="form-control input-form" type="text" id="InputEditSerialNumber"
                                name="serial_number" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputEditTanggalDipasang">Tanggal Dipasang</label>
                            <input class="form-control input-form" type="date" id="inputEditTanggalDipasang"
                                name="tanggal_dipasang" required>
                        </div>
                        <div class="mb-2">
                            <label for="inputEditNamaPenanggungJawab">Nama Penanggung Jawab</label>
                            <input class="form-control input-form" type="text" id="inputEditNamaPenanggungJawab"
                                name="nama_penanggung_jawab" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-success btn-simpan" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Action Device -->
    <div class="modal fade" id="modalActionDevice" tabindex="-1" aria-labelledby="modalActionDeviceLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header p-4">
                    <h1 class="modal-title text-modal-title" id="modalActionDeviceLabel">Aksi user</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <a class="btn btn-primary mb-2 w-100" href="/user_management/device.php?id="
                        id="btnLihatStatusDevice">Lihat status device</a>
                    <a class="btn btn-primary mb-2 w-100" href="/pressure_setting.php?id="
                        id="btnLihatPressureSetting">Lihat pressure setting</a>
                    <button class="btn btn-primary mb-2 w-100" id="btnActUbahInfoDevice">Ubah Info Device</button>
                    <button class="btn btn-danger mb-2 w-100" id="btnActHpsDevice">Hapus Device</button>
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
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">TIdak</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmYes">Iya</button>
                </div>
            </div>
        </div>
    </div>

    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/user_management_device.js"></script>
</body>

</html>