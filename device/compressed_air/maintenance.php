<?php require_once  __DIR__ . "/../../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device: Medical Compressed Air Maintenance</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/node_modules/print-js/dist/print.css">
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

        .btn-pagination,
        .btn-pagination:hover {
            background-color: #0354A6 !important;
            color: #FFFFFF;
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

        #tbBodyLogMainForm tr,
        #tbBodyMainForm tr {
            cursor: pointer;
        }
    </style>
</head>

<body class="d-flex align-items-stretch">
    <?php include "../../sideNav.php"; ?>
    <div class="flex-fill ps-5 py-5 overflow-x-auto" id="contentBody">
        <div class="text-title mb-4">Maintenance</div>

        <div class="card-main card mb-4">
            <div class="card-header card-main-header p-3">Maintenance Form</div>
            <div class="card-body">
                <button type="button" class="btn btn-primary btn-main mb-2" id="btnAddMaintenance">Add Maintenance</button>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Created</th>
                            <th>Nama Penanggung Jawab</th>
                            <!-- <th>Model</th> -->
                        </tr>
                    </thead>
                    <tbody id="tbBodyMainForm">
                        <!-- <tr>
                            <td>1</td>
                            <td>2023-05-12 16:36:31</td>
                            <td>wahyu</td>
                            <td>M.A-3.7OP-405-DUPLEX-OF</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>2023-05-12 16:36:31</td>
                            <td>wahyu</td>
                            <td>M.A-3.7OP-405-DUPLEX-OF</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>2023-05-12 16:36:31</td>
                            <td>Zidni</td>
                            <td>M.A-U5.165-4-DUPLEX-OL</td>
                        </tr> -->
                    </tbody>
                </table>

                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnPageMainFormLeft" disabled><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnPageMainFormRight" disabled><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_main_form">0</span> to <span id="la_main_form">0</span> of <span id="tt_main_form">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-main card">
            <div class="card-header card-main-header p-3">Log User Maintenance</div>
            <div class="card-body">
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
                    <tbody id="tbBodyLogMainForm">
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
                    </tbody>
                </table>

                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnLogUserMaintenanceLeft" disabled><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnLogUserMaintenanceRight" disabled><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_main_lform">0</span> to <span id="la_main_lform">0</span> of <span id="tt_main_lform">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal form maintenance -->
    <div class="modal fade" id="modalFormMaintenance" tabindex="-1" aria-labelledby="modalFormMaintenanceLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalFormMaintenanceLabel">Form Maintenance</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center fw-bold">LAPORAN MAINTENANCE CENTRAL COMPRESSED AIR SYSTEM</div>
                    <form id="formMaintenance">
                        <div class="mb-2">
                            <label for="inDate" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="inDate" name="tanggal" required>
                        </div>
                        <div class="mb-2">
                            <label for="inModel" class="form-label">Model</label>
                            <input type="text" class="form-control" id="inModel" name="model" readonly required>
                        </div>
                        <div class="mb-3">
                            <label for="inPetugas" class="form-label">Petugas</label>
                            <input type="text" class="form-control" id="inPetugas" name="nama_penanggung_jawab" required>
                        </div>

                        <table class="table table-bordered w-100">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>CHECK ITEM</th>
                                    <th>CATATAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td rowspan="2">1</td>
                                    <td>POMPA</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi getaran</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="pompa_inspect_gerataran_normal" id="pompa_inspect_gerataran_normal">
                                            <label class="form-check-label" for="pompa_inspect_gerataran_normal">
                                                Normal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="pompa_inspect_gerataran_tidak_normal" id="pompa_inspect_gerataran_tidak_normal">
                                            <label class="form-check-label" for="pompa_inspect_gerataran_tidak_normal">
                                                Tidak Normal
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" value="1" name="pompa_inspect_gerataran_tidak_biasa" id="pompa_inspect_gerataran_tidak_biasa">
                                            <label class="form-check-label" for="pompa_inspect_gerataran_tidak_biasa">
                                                Tidak Biasa
                                            </label>
                                        </div>
                                        <div>
                                            <!-- <label for="pompa_temperatur" class="form-label">Temperatur</label> -->
                                            <span>Temperatur</span>
                                            <input type="text" class="form-control" style="display: inline-block; width:70px;" id="pompa_temperatur" name="pompa_temperatur">
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="pompa_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">2</td>
                                    <td>MOTOR</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi getaran</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="motor_inspect_gerataran_normal" id="motor_inspect_gerataran_normal">
                                            <label class="form-check-label" for="motor_inspect_gerataran_normal">
                                                Normal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="motor_inspect_gerataran_tidak_normal" id="motor_inspect_gerataran_tidak_normal">
                                            <label class="form-check-label" for="motor_inspect_gerataran_tidak_normal">
                                                Tidak Normal
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" value="1" name="motor_inspect_gerataran_tidak_biasa" id="motor_inspect_gerataran_tidak_biasa">
                                            <label class="form-check-label" for="motor_inspect_gerataran_tidak_biasa">
                                                Tidak Biasa
                                            </label>
                                        </div>
                                        <div>
                                            <!-- <label for="motor_temperatur" class="form-label">Temperatur</label> -->
                                            <span>Temperatur</span>
                                            <input type="text" class="form-control" style="display: inline-block; width:70px;" id="motor_temperatur" name="motor_temperatur">
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="motor_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">3</td>
                                    <td>BAUT FLANGE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_flange_inspeksi_visual_normal" id="baut_flange_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="baut_flange_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_flange_inspeksi_visual_ada_deformasi" id="baut_flange_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="baut_flange_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_flange_inspeksi_visual_ada_retakan" id="baut_flange_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="baut_flange_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_flange_inspeksi_visual_ada_korosi" id="baut_flange_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="baut_flange_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="baut_flange_pengencangan_ulang_kurang_kencang" id="baut_flange_pengencangan_ulang_kurang_kencang">
                                            <label class="form-check-label" for="baut_flange_pengencangan_ulang_kurang_kencang">
                                                Kurang Kencang
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="baut_flange_pengencangan_ulang_sudah_kencang" id="baut_flange_pengencangan_ulang_sudah_kencang">
                                            <label class="form-check-label" for="baut_flange_pengencangan_ulang_sudah_kencang">
                                                Sudah Kencang
                                            </label>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="baut_flange_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">4</td>
                                    <td>BAUT MESIN</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_mesin_inspeksi_visual_normal" id="baut_mesin_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="baut_mesin_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_mesin_inspeksi_visual_ada_deformasi" id="baut_mesin_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="baut_mesin_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_mesin_inspeksi_visual_ada_retakan" id="baut_mesin_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="baut_mesin_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_mesin_inspeksi_visual_ada_korosi" id="baut_mesin_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="baut_mesin_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="baut_mesin_pengencangan_ulang_kurang_kencang" id="baut_mesin_pengencangan_ulang_kurang_kencang">
                                            <label class="form-check-label" for="baut_mesin_pengencangan_ulang_kurang_kencang">
                                                Kurang Kencang
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="baut_mesin_pengencangan_ulang_sudah_kencang" id="baut_mesin_pengencangan_ulang_sudah_kencang">
                                            <label class="form-check-label" for="baut_mesin_pengencangan_ulang_sudah_kencang">
                                                Sudah Kencang
                                            </label>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="baut_mesin_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">5</td>
                                    <td>BAUT TANGKI</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_tangki_inspeksi_visual_normal" id="baut_tangki_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="baut_tangki_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_tangki_inspeksi_visual_ada_deformasi" id="baut_tangki_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="baut_tangki_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_tangki_inspeksi_visual_ada_retakan" id="baut_tangki_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="baut_tangki_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="baut_tangki_inspeksi_visual_ada_korosi" id="baut_tangki_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="baut_tangki_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="baut_tangki_pengencangan_ulang_kurang_kencang" id="baut_tangki_pengencangan_ulang_kurang_kencang">
                                            <label class="form-check-label" for="baut_tangki_pengencangan_ulang_kurang_kencang">
                                                Kurang Kencang
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="baut_tangki_pengencangan_ulang_sudah_kencang" id="baut_tangki_pengencangan_ulang_sudah_kencang">
                                            <label class="form-check-label" for="baut_tangki_pengencangan_ulang_sudah_kencang">
                                                Sudah Kencang
                                            </label>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="baut_tangki_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">6</td>
                                    <td>POROS</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_inspeksi_visual_normal" id="poros_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="poros_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_inspeksi_visual_ada_deformasi" id="poros_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="poros_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_inspeksi_visual_ada_retakan" id="poros_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="poros_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_inspeksi_visual_ada_korosi" id="poros_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="poros_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_pengukuran_kebulatan_normal" id="poros_pengukuran_kebulatan_normal">
                                                    <label class="form-check-label" for="poros_pengukuran_kebulatan_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_pengukuran_kebulatan_wobbling" id="poros_pengukuran_kebulatan_wobbling">
                                                    <label class="form-check-label" for="poros_pengukuran_kebulatan_wobbling">
                                                        Wobbling
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="poros_pengukuran_kebulatan_wavy" id="poros_pengukuran_kebulatan_wavy">
                                                    <label class="form-check-label" for="poros_pengukuran_kebulatan_wavy">
                                                        Wavy
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="poros_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">7</td>
                                    <td>AIR DRYER</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Mengecek level indikator</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="air_dryer_mengecek_level_indikator_hijau" id="air_dryer_mengecek_level_indikator_hijau">
                                                    <label class="form-check-label" for="air_dryer_mengecek_level_indikator_hijau">
                                                        Hijau
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="air_dryer_mengecek_level_indikator_merah" id="air_dryer_mengecek_level_indikator_merah">
                                                    <label class="form-check-label" for="air_dryer_mengecek_level_indikator_merah">
                                                        Merah
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="air_dryer_mengecek_level_indikator_kuning" id="air_dryer_mengecek_level_indikator_kuning">
                                                    <label class="form-check-label" for="air_dryer_mengecek_level_indikator_kuning">
                                                        Kuning
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <!-- <label for="air_dryer_temperatur" class="form-label">Temperatur</label> -->
                                            <span>Temperatur Exhaust:</span>
                                            <input type="text" class="form-control" style="display: inline-block; width:70px;" id="air_dryer_temperatur" name="air_dryer_temperatur">
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="air_dryer_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">8</td>
                                    <td>FILTER</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="filter_inspeksi_visual_normal" id="filter_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="filter_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="filter_inspeksi_visual_ada_deformasi" id="filter_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="filter_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="filter_inspeksi_visual_ada_retakan" id="filter_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="filter_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="filter_inspeksi_visual_ada_korosi" id="filter_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="filter_inspeksi_visual_ada_korosi">
                                                        Ada Korosi (Baut/Konektor)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <!-- <label for="filter_running_time" class="form-label">Running Time</label> -->
                                            <span>Running Time:</span>
                                            <input type="text" class="form-control" style="display: inline-block; width:70px;" id="filter_running_time" name="filter_running_time">
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="filter_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">9</td>
                                    <td>REGULATOR</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_inspeksi_visual_normal" id="regulator_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="regulator_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_inspeksi_visual_ada_deformasi" id="regulator_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="regulator_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_inspeksi_visual_ada_retakan" id="regulator_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="regulator_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_inspeksi_visual_ada_korosi" id="regulator_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="regulator_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_pengecekan_fungsi_normal" id="regulator_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="regulator_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_pengecekan_fungsi_tidak_lancar" id="regulator_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="regulator_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="regulator_pengecekan_fungsi_macet" id="regulator_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="regulator_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="regulator_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">10</td>
                                    <td>SAFETY VALVE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>Pengencangan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="safety_valve_pengecekan_fungsi_normal" id="safety_valve_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="safety_valve_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="safety_valve_pengecekan_fungsi_macet" id="safety_valve_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="safety_valve_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="safety_valve_pengecekan_fungsi_tidak_lancar" id="safety_valve_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="safety_valve_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="safety_valve_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">11</td>
                                    <td>VALVE PEMBUANGAN AIR</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>Pengencangan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="valve_pembuangan_air_pengecekan_fungsi_normal" id="valve_pembuangan_air_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="valve_pembuangan_air_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="valve_pembuangan_air_pengecekan_fungsi_macet" id="valve_pembuangan_air_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="valve_pembuangan_air_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="valve_pembuangan_air_pengecekan_fungsi_tidak_lancar" id="valve_pembuangan_air_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="valve_pembuangan_air_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="valve_pembuangan_air_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">12</td>
                                    <td>PRESSURE GAUGE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_gauge_inspeksi_visual_normal" id="pressure_gauge_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="pressure_gauge_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_gauge_inspeksi_visual_ada_deformasi" id="pressure_gauge_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="pressure_gauge_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_gauge_inspeksi_visual_ada_retakan" id="pressure_gauge_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="pressure_gauge_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_gauge_inspeksi_visual_ada_korosi" id="pressure_gauge_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="pressure_gauge_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div>
                                                <span>Selisih pengukuran</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="pressure_gauge_selisih_pengukuran">
                                                <span>Bar dengan Gauge Lain</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="pressure_gauge_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">13</td>
                                    <td>PRESSURE SWITCH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_switch_pengecekan_fungsi_normal" id="pressure_switch_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="pressure_switch_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_switch_pengecekan_fungsi_batas_bawah_bermasalah" id="pressure_switch_pengecekan_fungsi_batas_bawah_bermasalah">
                                                    <label class="form-check-label" for="pressure_switch_pengecekan_fungsi_batas_bawah_bermasalah">
                                                        Batas Bawah Bermasalah
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_switch_pengecekan_fungsi_batas_atas_bermasalah" id="pressure_switch_pengecekan_fungsi_batas_atas_bermasalah">
                                                    <label class="form-check-label" for="pressure_switch_pengecekan_fungsi_batas_atas_bermasalah">
                                                        Batas Atas Bermasalah
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="pressure_switch_pengecekan_fungsi_batas_differensial_bermasalah" id="pressure_switch_pengecekan_fungsi_batas_differensial_bermasalah">
                                                    <label class="form-check-label" for="pressure_switch_pengecekan_fungsi_batas_differensial_bermasalah">
                                                        Batas Differensial Bermasalah
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div>Tekanan Rendah:</div>
                                            <div>
                                                <span>Sesuai Settingan, Offset dari settingan sebesar</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="pressure_switch_tekanan_rendah">
                                                <span>bar</span>
                                            </div>
                                            <div>Tekanan Berlebih:</div>
                                            <div>
                                                <span>Sesuai Settingan, Offset dari settingan sebesar</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="pressure_switch_tekanan_tinggi">
                                                <span>bar</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="pressure_switch_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">14</td>
                                    <td>BALL VALVE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>Pengencangan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="ball_valve_pengecekan_fungsi_normal" id="ball_valve_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="ball_valve_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="ball_valve_pengecekan_fungsi_macet" id="ball_valve_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="ball_valve_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="ball_valve_pengecekan_fungsi_tidak_lancar" id="ball_valve_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="ball_valve_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="ball_valve_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">15</td>
                                    <td>BELT</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="belt_pengecekan_fungsi_normal" id="belt_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="belt_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="belt_pengecekan_fungsi_ada_deformasi" id="belt_pengecekan_fungsi_ada_deformasi">
                                                    <label class="form-check-label" for="belt_pengecekan_fungsi_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="belt_pengecekan_fungsi_ada_retakan" id="belt_pengecekan_fungsi_ada_retakan">
                                                    <label class="form-check-label" for="belt_pengecekan_fungsi_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Inspeksi ketegangan</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="belt_inspeksi_ketegangan_kencang" id="belt_inspeksi_ketegangan_kencang">
                                                    <label class="form-check-label" for="belt_inspeksi_ketegangan_kencang">
                                                        Kencang
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="belt_inspeksi_ketegangan_kendur" id="belt_inspeksi_ketegangan_kendur">
                                                    <label class="form-check-label" for="belt_inspeksi_ketegangan_kendur">
                                                        Kendur
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="belt_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">16</td>
                                    <td>SELECTOR SWITCH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>PInspeksi visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="selector_switch_inspeksi_visual_normal" id="selector_switch_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="selector_switch_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="selector_switch_inspeksi_visual_ada_deformasi" id="selector_switch_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="selector_switch_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="selector_switch_inspeksi_visual_ada_retakan" id="selector_switch_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="selector_switch_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="selector_switch_pengecekan_fungsi_normal" id="selector_switch_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="selector_switch_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="selector_switch_pengecekan_fungsi_macet" id="selector_switch_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="selector_switch_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="selector_switch_pengecekan_fungsi_tidak_lancar" id="selector_switch_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="selector_switch_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="selector_switch_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">17</td>
                                    <td>EMERGENCY SWITCH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>PInspeksi visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="emergency_switch_inspeksi_visual_normal" id="emergency_switch_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="emergency_switch_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="emergency_switch_inspeksi_visual_ada_deformasi" id="emergency_switch_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="emergency_switch_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="emergency_switch_inspeksi_visual_ada_retakan" id="emergency_switch_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="emergency_switch_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="emergency_switch_pengecekan_fungsi_normal" id="emergency_switch_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="emergency_switch_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="emergency_switch_pengecekan_fungsi_macet" id="emergency_switch_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="emergency_switch_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="emergency_switch_pengecekan_fungsi_tidak_lancar" id="emergency_switch_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="emergency_switch_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="emergency_switch_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">18</td>
                                    <td>LAYAR SENTUH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inspeksi visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="layar_sentuh_inspeksi_visual_normal" id="layar_sentuh_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="layar_sentuh_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="layar_sentuh_inspeksi_visual_ada_deformasi" id="layar_sentuh_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="layar_sentuh_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="layar_sentuh_inspeksi_visual_ada_retakan" id="layar_sentuh_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="layar_sentuh_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="layar_sentuh_pengecekan_fungsi_normal" id="layar_sentuh_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="layar_sentuh_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="layar_sentuh_pengecekan_fungsi_macet" id="layar_sentuh_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="layar_sentuh_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="1" name="layar_sentuh_pengecekan_fungsi_tidak_lancar" id="layar_sentuh_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="layar_sentuh_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="layar_sentuh_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">19</td>
                                    <td>VALIDASI PENGUKURAN</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>
                                            <div>Tekanan Rendah:</div>
                                            <div>
                                                <span>Tegangan DC Power Supply:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_tegangan_dc_psu">
                                                <span>Volt</span>
                                            </div>
                                            <br>
                                            <div>Tegangan AC Bus Bar</div>
                                            <div>
                                                <span>R to N:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_r_to_n">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>S to N:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_s_to_n">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>T to N:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_t_to_n">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>R to S:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_r_to_s">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>S to T:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_s_to_t">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>T to R:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_t_to_r">
                                                <span>Volt</span>
                                            </div>
                                            <br>
                                            <div>Tegangan AC Monitoring di Layar</div>
                                            <div>
                                                <span>Rail Voltage - R:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_rv_r">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Rail Voltage - S:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_rv_s">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Rail Voltage - T:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_rv_t">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Phase Voltage - R:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_pv_r">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Phase Voltage - S:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_pv_s">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Phase Voltage - T:</span>
                                                <input type="text" class="form-control" style="display: inline-block; width:70px;" name="validasi_pengukuran_pv_t">
                                                <span>Volt</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea class="form-control" rows="6" name="validasi_pengukuran_catatan"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="formMaintenance">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal preview maintenance form -->
    <div class="modal fade" id="preview_modalFormMaintenance" tabindex="-1" aria-labelledby="preview_modalFormMaintenanceLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="preview_modalFormMaintenanceLabel">Form Maintenance</h1>
                    <div>
                        <button type="button" class="btn" id="btnPrint"><i class="fa-solid fa-print"></i></button>
                        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>
                <div class="modal-body" id="targetExportPrint">
                    <div class="text-center fw-bold">LAPORAN MAINTENANCE CENTRAL COMPRESSED AIR SYSTEM</div>
                    <div id="preview_formMaintenance">
                        <div class="mb-2">
                            <label for="preview_tanggal" class="form-label">Tanggal</label>
                            <input type="date" readonly class="form-control" id="preview_tanggal" name="preview_tanggal">
                        </div>
                        <div class="mb-2">
                            <label for="preview_model" class="form-label">Model</label>
                            <input type="text" readonly class="form-control" id="preview_model" name="preview_model">
                        </div>
                        <div class="mb-3">
                            <label for="preview_nama_penanggung_jawab" class="form-label">Petugas</label>
                            <input type="text" readonly class="form-control" id="preview_nama_penanggung_jawab" name="preview_nama_penanggung_jawab">
                        </div>

                        <table class="table table-bordered w-100" style="max-width: 800px;">
                            <thead class="text-center">
                                <tr>
                                    <th>No</th>
                                    <th>CHECK ITEM</th>
                                    <th>CATATAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td rowspan="2">1</td>
                                    <td>POMPA</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi getaran</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pompa_inspect_gerataran_normal" id="preview_pompa_inspect_gerataran_normal">
                                            <label class="form-check-label" for="preview_pompa_inspect_gerataran_normal">
                                                Normal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pompa_inspect_gerataran_tidak_normal" id="preview_pompa_inspect_gerataran_tidak_normal">
                                            <label class="form-check-label" for="preview_pompa_inspect_gerataran_tidak_normal">
                                                Tidak Normal
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pompa_inspect_gerataran_tidak_biasa" id="preview_pompa_inspect_gerataran_tidak_biasa">
                                            <label class="form-check-label" for="preview_pompa_inspect_gerataran_tidak_biasa">
                                                Tidak Biasa
                                            </label>
                                        </div>
                                        <div>
                                            <!-- <label for="preview_pompa_temperatur" class="form-label">Temperatur</label> -->
                                            <span>Temperatur</span>
                                            <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" id="preview_pompa_temperatur" name="preview_pompa_temperatur">
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_pompa_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">2</td>
                                    <td>MOTOR</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi getaran</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_motor_inspect_gerataran_normal" id="preview_motor_inspect_gerataran_normal">
                                            <label class="form-check-label" for="preview_motor_inspect_gerataran_normal">
                                                Normal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_motor_inspect_gerataran_tidak_normal" id="preview_motor_inspect_gerataran_tidak_normal">
                                            <label class="form-check-label" for="preview_motor_inspect_gerataran_tidak_normal">
                                                Tidak Normal
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_motor_inspect_gerataran_tidak_biasa" id="preview_motor_inspect_gerataran_tidak_biasa">
                                            <label class="form-check-label" for="preview_motor_inspect_gerataran_tidak_biasa">
                                                Tidak Biasa
                                            </label>
                                        </div>
                                        <div>
                                            <!-- <label for="preview_motor_temperatur" class="form-label">Temperatur</label> -->
                                            <span>Temperatur</span>
                                            <input type="text" readonly class="form-control" id="preview_motor_temperatur" style="display: inline-block; width:70px;" name="preview_motor_temperatur">
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_motor_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">3</td>
                                    <td>BAUT FLANGE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_flange_inspeksi_visual_normal" id="preview_baut_flange_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_baut_flange_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_flange_inspeksi_visual_ada_deformasi" id="preview_baut_flange_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_baut_flange_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_flange_inspeksi_visual_ada_retakan" id="preview_baut_flange_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_baut_flange_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_flange_inspeksi_visual_ada_korosi" id="preview_baut_flange_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_baut_flange_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_flange_pengencangan_ulang_kurang_kencang" id="preview_baut_flange_pengencangan_ulang_kurang_kencang">
                                            <label class="form-check-label" for="preview_baut_flange_pengencangan_ulang_kurang_kencang">
                                                Kurang Kencang
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_flange_pengencangan_ulang_sudah_kencang" id="preview_baut_flange_pengencangan_ulang_sudah_kencang">
                                            <label class="form-check-label" for="preview_baut_flange_pengencangan_ulang_sudah_kencang">
                                                Sudah Kencang
                                            </label>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_baut_flange_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">4</td>
                                    <td>BAUT MESIN</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_mesin_inspeksi_visual_normal" id="preview_baut_mesin_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_baut_mesin_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_mesin_inspeksi_visual_ada_deformasi" id="preview_baut_mesin_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_baut_mesin_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_mesin_inspeksi_visual_ada_retakan" id="preview_baut_mesin_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_baut_mesin_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_mesin_inspeksi_visual_ada_korosi" id="preview_baut_mesin_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_baut_mesin_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_mesin_pengencangan_ulang_kurang_kencang" id="preview_baut_mesin_pengencangan_ulang_kurang_kencang">
                                            <label class="form-check-label" for="preview_baut_mesin_pengencangan_ulang_kurang_kencang">
                                                Kurang Kencang
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_mesin_pengencangan_ulang_sudah_kencang" id="preview_baut_mesin_pengencangan_ulang_sudah_kencang">
                                            <label class="form-check-label" for="preview_baut_mesin_pengencangan_ulang_sudah_kencang">
                                                Sudah Kencang
                                            </label>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_baut_mesin_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">5</td>
                                    <td>BAUT TANGKI</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_tangki_inspeksi_visual_normal" id="preview_baut_tangki_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_baut_tangki_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_tangki_inspeksi_visual_ada_deformasi" id="preview_baut_tangki_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_baut_tangki_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_tangki_inspeksi_visual_ada_retakan" id="preview_baut_tangki_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_baut_tangki_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_tangki_inspeksi_visual_ada_korosi" id="preview_baut_tangki_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_baut_tangki_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_tangki_pengencangan_ulang_kurang_kencang" id="preview_baut_tangki_pengencangan_ulang_kurang_kencang">
                                            <label class="form-check-label" for="preview_baut_tangki_pengencangan_ulang_kurang_kencang">
                                                Kurang Kencang
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_baut_tangki_pengencangan_ulang_sudah_kencang" id="preview_baut_tangki_pengencangan_ulang_sudah_kencang">
                                            <label class="form-check-label" for="preview_baut_tangki_pengencangan_ulang_sudah_kencang">
                                                Sudah Kencang
                                            </label>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_baut_tangki_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">6</td>
                                    <td>POROS</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_inspeksi_visual_normal" id="preview_poros_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_poros_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_inspeksi_visual_ada_deformasi" id="preview_poros_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_poros_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_inspeksi_visual_ada_retakan" id="preview_poros_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_poros_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_inspeksi_visual_ada_korosi" id="preview_poros_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_poros_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_pengukuran_kebulatan_normal" id="preview_poros_pengukuran_kebulatan_normal">
                                                    <label class="form-check-label" for="preview_poros_pengukuran_kebulatan_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_pengukuran_kebulatan_wobbling" id="preview_poros_pengukuran_kebulatan_wobbling">
                                                    <label class="form-check-label" for="preview_poros_pengukuran_kebulatan_wobbling">
                                                        Wobbling
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_poros_pengukuran_kebulatan_wavy" id="preview_poros_pengukuran_kebulatan_wavy">
                                                    <label class="form-check-label" for="preview_poros_pengukuran_kebulatan_wavy">
                                                        Wavy
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_poros_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">7</td>
                                    <td>AIR DRYER</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Mengecek level indikator</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_air_dryer_mengecek_level_indikator_hijau" id="preview_air_dryer_mengecek_level_indikator_hijau">
                                                    <label class="form-check-label" for="preview_air_dryer_mengecek_level_indikator_hijau">
                                                        Hijau
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_air_dryer_mengecek_level_indikator_merah" id="preview_air_dryer_mengecek_level_indikator_merah">
                                                    <label class="form-check-label" for="preview_air_dryer_mengecek_level_indikator_merah">
                                                        Merah
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_air_dryer_mengecek_level_indikator_kuning" id="preview_air_dryer_mengecek_level_indikator_kuning">
                                                    <label class="form-check-label" for="preview_air_dryer_mengecek_level_indikator_kuning">
                                                        Kuning
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <!-- <label for="preview_air_dryer_temperatur" class="form-label">Temperatur</label> -->
                                            <span>Temperatur Exhaust:</span>
                                            <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" id="preview_air_dryer_temperatur" name="preview_air_dryer_temperatur">
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_air_dryer_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">8</td>
                                    <td>FILTER</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_filter_inspeksi_visual_normal" id="preview_filter_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_filter_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_filter_inspeksi_visual_ada_deformasi" id="preview_filter_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_filter_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_filter_inspeksi_visual_ada_retakan" id="preview_filter_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_filter_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_filter_inspeksi_visual_ada_korosi" id="preview_filter_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_filter_inspeksi_visual_ada_korosi">
                                                        Ada Korosi (Baut/Konektor)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <!-- <label for="preview_filter_running_time" class="form-label">Running Time</label> -->
                                            <span>Running Time:</span>
                                            <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" id="preview_filter_running_time" name="preview_filter_running_time">
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_filter_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">9</td>
                                    <td>REGULATOR</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_inspeksi_visual_normal" id="preview_regulator_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_regulator_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_inspeksi_visual_ada_deformasi" id="preview_regulator_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_regulator_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_inspeksi_visual_ada_retakan" id="preview_regulator_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_regulator_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_inspeksi_visual_ada_korosi" id="preview_regulator_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_regulator_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengencangan ulang</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_pengecekan_fungsi_normal" id="preview_regulator_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_regulator_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_pengecekan_fungsi_tidak_lancar" id="preview_regulator_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_regulator_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_regulator_pengecekan_fungsi_macet" id="preview_regulator_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_regulator_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_regulator_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">10</td>
                                    <td>SAFETY VALVE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>Pengencangan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_safety_valve_pengecekan_fungsi_normal" id="preview_safety_valve_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_safety_valve_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_safety_valve_pengecekan_fungsi_macet" id="preview_safety_valve_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_safety_valve_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_safety_valve_pengecekan_fungsi_tidak_lancar" id="preview_safety_valve_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_safety_valve_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_safety_valve_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">11</td>
                                    <td>VALVE PEMBUANGAN AIR</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>Pengencangan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_valve_pembuangan_air_pengecekan_fungsi_normal" id="preview_valve_pembuangan_air_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_valve_pembuangan_air_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_valve_pembuangan_air_pengecekan_fungsi_macet" id="preview_valve_pembuangan_air_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_valve_pembuangan_air_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_valve_pembuangan_air_pengecekan_fungsi_tidak_lancar" id="preview_valve_pembuangan_air_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_valve_pembuangan_air_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_valve_pembuangan_air_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">12</td>
                                    <td>PRESSURE GAUGE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_gauge_inspeksi_visual_normal" id="preview_pressure_gauge_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_pressure_gauge_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_gauge_inspeksi_visual_ada_deformasi" id="preview_pressure_gauge_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_pressure_gauge_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_gauge_inspeksi_visual_ada_retakan" id="preview_pressure_gauge_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_pressure_gauge_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_gauge_inspeksi_visual_ada_korosi" id="preview_pressure_gauge_inspeksi_visual_ada_korosi">
                                                    <label class="form-check-label" for="preview_pressure_gauge_inspeksi_visual_ada_korosi">
                                                        Ada Korosi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div>
                                                <span>Selisih pengukuran</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_pressure_gauge_selisih_pengukuran">
                                                <span>Bar dengan Gauge Lain</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_pressure_gauge_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">13</td>
                                    <td>PRESSURE SWITCH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_switch_pengecekan_fungsi_normal" id="preview_pressure_switch_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_pressure_switch_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_switch_pengecekan_fungsi_batas_bawah_bermasalah" id="preview_pressure_switch_pengecekan_fungsi_batas_bawah_bermasalah">
                                                    <label class="form-check-label" for="preview_pressure_switch_pengecekan_fungsi_batas_bawah_bermasalah">
                                                        Batas Bawah Bermasalah
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_switch_pengecekan_fungsi_batas_atas_bermasalah" id="preview_pressure_switch_pengecekan_fungsi_batas_atas_bermasalah">
                                                    <label class="form-check-label" for="preview_pressure_switch_pengecekan_fungsi_batas_atas_bermasalah">
                                                        Batas Atas Bermasalah
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_pressure_switch_pengecekan_fungsi_batas_differensial_bermasalah" id="preview_pressure_switch_pengecekan_fungsi_batas_differensial_bermasalah">
                                                    <label class="form-check-label" for="preview_pressure_switch_pengecekan_fungsi_batas_differensial_bermasalah">
                                                        Batas Differensial Bermasalah
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div>Tekanan Rendah:</div>
                                            <div>
                                                <span>Sesuai Settingan, Offset dari settingan sebesar</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_pressure_switch_tekanan_rendah">
                                                <span>bar</span>
                                            </div>
                                            <div>Tekanan Berlebih:</div>
                                            <div>
                                                <span>Sesuai Settingan, Offset dari settingan sebesar</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_pressure_switch_tekanan_tinggi">
                                                <span>bar</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_pressure_switch_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">14</td>
                                    <td>BALL VALVE</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>Pengencangan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_ball_valve_pengecekan_fungsi_normal" id="preview_ball_valve_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_ball_valve_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_ball_valve_pengecekan_fungsi_macet" id="preview_ball_valve_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_ball_valve_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_ball_valve_pengecekan_fungsi_tidak_lancar" id="preview_ball_valve_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_ball_valve_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_ball_valve_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">15</td>
                                    <td>BELT</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_belt_pengecekan_fungsi_normal" id="preview_belt_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_belt_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_belt_pengecekan_fungsi_ada_deformasi" id="preview_belt_pengecekan_fungsi_ada_deformasi">
                                                    <label class="form-check-label" for="preview_belt_pengecekan_fungsi_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_belt_pengecekan_fungsi_ada_retakan" id="preview_belt_pengecekan_fungsi_ada_retakan">
                                                    <label class="form-check-label" for="preview_belt_pengecekan_fungsi_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Inspeksi ketegangan</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_belt_inspeksi_ketegangan_kencang" id="preview_belt_inspeksi_ketegangan_kencang">
                                                    <label class="form-check-label" for="preview_belt_inspeksi_ketegangan_kencang">
                                                        Kencang
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_belt_inspeksi_ketegangan_kendur" id="preview_belt_inspeksi_ketegangan_kendur">
                                                    <label class="form-check-label" for="preview_belt_inspeksi_ketegangan_kendur">
                                                        Kendur
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_belt_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">16</td>
                                    <td>SELECTOR SWITCH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>PInspeksi visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_selector_switch_inspeksi_visual_normal" id="preview_selector_switch_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_selector_switch_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_selector_switch_inspeksi_visual_ada_deformasi" id="preview_selector_switch_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_selector_switch_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_selector_switch_inspeksi_visual_ada_retakan" id="preview_selector_switch_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_selector_switch_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_selector_switch_pengecekan_fungsi_normal" id="preview_selector_switch_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_selector_switch_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_selector_switch_pengecekan_fungsi_macet" id="preview_selector_switch_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_selector_switch_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_selector_switch_pengecekan_fungsi_tidak_lancar" id="preview_selector_switch_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_selector_switch_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_selector_switch_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">17</td>
                                    <td>EMERGENCY SWITCH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>PInspeksi visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_emergency_switch_inspeksi_visual_normal" id="preview_emergency_switch_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_emergency_switch_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_emergency_switch_inspeksi_visual_ada_deformasi" id="preview_emergency_switch_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_emergency_switch_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_emergency_switch_inspeksi_visual_ada_retakan" id="preview_emergency_switch_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_emergency_switch_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_emergency_switch_pengecekan_fungsi_normal" id="preview_emergency_switch_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_emergency_switch_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_emergency_switch_pengecekan_fungsi_macet" id="preview_emergency_switch_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_emergency_switch_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_emergency_switch_pengecekan_fungsi_tidak_lancar" id="preview_emergency_switch_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_emergency_switch_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_emergency_switch_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">18</td>
                                    <td>LAYAR SENTUH</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inspeksi visual</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_layar_sentuh_inspeksi_visual_normal" id="preview_layar_sentuh_inspeksi_visual_normal">
                                                    <label class="form-check-label" for="preview_layar_sentuh_inspeksi_visual_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_layar_sentuh_inspeksi_visual_ada_deformasi" id="preview_layar_sentuh_inspeksi_visual_ada_deformasi">
                                                    <label class="form-check-label" for="preview_layar_sentuh_inspeksi_visual_ada_deformasi">
                                                        Ada Deformasi
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_layar_sentuh_inspeksi_visual_ada_retakan" id="preview_layar_sentuh_inspeksi_visual_ada_retakan">
                                                    <label class="form-check-label" for="preview_layar_sentuh_inspeksi_visual_ada_retakan">
                                                        Ada Retakan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div>Pengecekan fungsi</div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_layar_sentuh_pengecekan_fungsi_normal" id="preview_layar_sentuh_pengecekan_fungsi_normal">
                                                    <label class="form-check-label" for="preview_layar_sentuh_pengecekan_fungsi_normal">
                                                        Normal
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_layar_sentuh_pengecekan_fungsi_macet" id="preview_layar_sentuh_pengecekan_fungsi_macet">
                                                    <label class="form-check-label" for="preview_layar_sentuh_pengecekan_fungsi_macet">
                                                        Macet
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" onclick="return false;" value="1" name="preview_layar_sentuh_pengecekan_fungsi_tidak_lancar" id="preview_layar_sentuh_pengecekan_fungsi_tidak_lancar">
                                                    <label class="form-check-label" for="preview_layar_sentuh_pengecekan_fungsi_tidak_lancar">
                                                        Tidak Lancar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_layar_sentuh_catatan"></textarea></td>
                                </tr>
                                <tr class="text-center">
                                    <td rowspan="2">19</td>
                                    <td>VALIDASI PENGUKURAN</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>Inpeksi Visual</div>
                                        <div>
                                            <div>Tekanan Rendah:</div>
                                            <div>
                                                <span>Tegangan DC Power Supply:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_tegangan_dc_psu">
                                                <span>Volt</span>
                                            </div>
                                            <br>
                                            <div>Tegangan AC Bus Bar</div>
                                            <div>
                                                <span>R to N:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_r_to_n">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>S to N:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_s_to_n">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>T to N:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_t_to_n">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>R to S:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_r_to_s">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>S to T:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_s_to_t">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>T to R:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_t_to_r">
                                                <span>Volt</span>
                                            </div>
                                            <br>
                                            <div>Tegangan AC Monitoring di Layar</div>
                                            <div>
                                                <span>Rail Voltage - R:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_rv_r">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Rail Voltage - S:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_rv_s">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Rail Voltage - T:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_rv_t">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Phase Voltage - R:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_pv_r">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Phase Voltage - S:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_pv_s">
                                                <span>Volt</span>
                                            </div>
                                            <div>
                                                <span>Phase Voltage - T:</span>
                                                <input type="text" readonly class="form-control" style="display: inline-block; width:70px;" name="preview_validasi_pengukuran_pv_t">
                                                <span>Volt</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><textarea readonly class="form-control" rows="6" name="preview_validasi_pengukuran_catatan"></textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/node_modules/print-js/dist/print.js"></script>
    <script src="/js/main.js"></script>
    <script src="/js/device_medical_vacuum_maintenance.js"></script>

</body>

</html>