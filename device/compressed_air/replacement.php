<?php require_once  __DIR__ . "/../../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device: Medical Compressed Air Replacement</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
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
    </style>
</head>

<body class="d-flex align-items-stretch">
    <?php include "../../sideNav.php"; ?>
    <div class="flex-fill ps-5 py-5 overflow-x-auto" id="contentBody">
        <div class="text-title mb-4">Replacement</div>

        <div class="card-main card mb-4">
            <div class="card-header card-main-header p-3">Replacement Form</div>
            <div class="card-body">
                <button type="button" class="btn btn-primary btn-main mb-2" data-bs-toggle="modal" data-bs-target="#modalAddReplacement">Add Replacement</button>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Created</th>
                            <th>Nama Penanggung Jawab</th>
                            <th>Nomor Suku Cadang</th>
                            <th>Nama Suku Cadang</th>
                        </tr>
                    </thead>
                    <tbody id="tbBodyReplaceForm">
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
                        <button class="btn btn-pagination" id="btnPageReplaceFormLeft" disabled><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnPageReplaceFormRight" disabled><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_rep_form">0</span> to <span id="la_rep_form">0</span> of <span id="tt_rep_form">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-main card">
            <div class="card-header card-main-header p-3">Log User Replacement</div>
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
                    <tbody id="tbBodyLogReplaceForm">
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
                            <td>Set Replacement Compressed Air</td>
                            <td>180.242.119.13</td>
                        </tr> -->
                    </tbody>
                </table>
                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnPageLogMainFormLeft" disabled><i class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnPageLogMainFormRight" disabled><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_rep_lform">0</span> to <span id="la_rep_lform">0</span> of <span id="tt_rep_lform">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalAddReplacement" tabindex="-1" aria-labelledby="modalAddReplacementLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalAddReplacementLabel">Add Replacement</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formAddReplacement">
                        <div class="mb-3">
                            <label for="inAddReplaceNamaPenanggungJawab" class="form-label">Nama Penanggung Jawab</label>
                            <input type="text" class="form-control" id="inAddReplaceNamaPenanggungJawab" name="nama_penanggung_jawab" required>
                        </div>
                        <div class="mb-3">
                            <label for="inAddReplaceNamaSukuCadang" class="form-label">Pilih Suku Cadang</label>
                            <select class="form-select" id="inAddReplaceNamaSukuCadang" name="nomor_suku_cadang" required>
                                <option value="V020">V020 Valve</option>
                                <option value="M100">M100 Air Tank</option>
                                <option value="M95G">M95G Air Pump</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="inAddReplaceCatatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="inAddReplaceCatatan" rows="3" name="catatan" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="formAddReplacement">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal View Replacement -->
    <div class="modal fade" id="modalViewReplacement" tabindex="-1" aria-labelledby="modalViewReplacementLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalViewReplacementLabel">Log Replacement</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formAddReplacement">
                        <div class="mb-3">
                            <label for="inViewReplaceNamaPenanggungJawab" class="form-label">Nama Penanggung Jawab</label>
                            <input type="text" class="form-control" id="inViewReplaceNamaPenanggungJawab" name="nama_penanggung_jawab" required>
                        </div>
                        <div class="mb-3">
                            <label for="inViewReplaceNamaSukuCadang" class="form-label">Suku Cadang</label>
                            <!-- <select class="form-select" id="inViewReplaceNamaSukuCadang" name="nomor_suku_cadang" required>
                                <option value="V020">V020 Valve</option>
                                <option value="M100">M100 Air Tank</option>
                                <option value="M95G">M95G Air Pump</option>
                            </select> -->
                            <input type="text" class="form-control" name="nomor_suku_cadang" id="inViewReplaceNamaSukuCadang" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="inViewReplaceCatatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="inViewReplaceCatatan" rows="3" name="catatan" required></textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/js/main.js"></script>
    <script src="/js/device_medical_vacuum_replacement.js"></script>

</body>

</html>