<?php
require_once __DIR__ . "/../../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="level" content="<?php echo $_SESSION['level']; ?>" />
    <title>Replacement</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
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

        #tbBodyReplaceForm tr,
        #tbBodyLogReplaceForm tr,
        {
        cursor: pointer;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/../../sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Replacement</div>
        <div class="card-main card mb-4">
            <div class="card-header card-main-header p-3">Replacement Form</div>
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-primary btn-main mb-2" data-bs-toggle="modal"
                        data-bs-target="#modalAddReplacement">Add Replacement</button>

                    <button type="button" id="btnEditReplacementPart" class="btn btn-primary btn-main mb-2" data-bs-toggle="modal"
                        data-bs-target="#modalEditReplacementPart">Edit Replacement</button>
                </div>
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
                    <tbody id="tbBodyReplaceForm"></tbody>
                </table>
                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnPageReplaceFormLeft" disabled><i
                                class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnPageReplaceFormRight" disabled><i
                                class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_rep_form">0</span> to <span
                                id="la_rep_form">0</span> of <span id="tt_rep_form">0</span> entries</div>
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
                    </tbody>
                </table>

                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnPageLogMainFormLeft" disabled><i
                                class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnPageLogMainFormRight" disabled><i
                                class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_rep_lform">0</span> to <span
                                id="la_rep_lform">0</span> of <span id="tt_rep_lform">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalAddReplacement" tabindex="-1" aria-labelledby="modalAddReplacementLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalAddReplacementLabel">Add Replacement</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formAddReplacement">
                        <div class="mb-3">
                            <label for="inAddReplaceNamaPenanggungJawab" class="form-label">Nama Penanggung
                                Jawab</label>
                            <input type="text" class="form-control" id="inAddReplaceNamaPenanggungJawab"
                                name="nama_penanggung_jawab" required>
                        </div>
                        <div class="mb-3">
                            <label for="inAddReplaceNamaSukuCadang" class="form-label">Pilih Suku Cadang</label>
                            <select class="form-select" id="inAddReplaceNamaSukuCadang" name="nomor_suku_cadang"
                                required>
                                <option value="V020">V020 Valve</option>
                                <option value="M100">M100 Air Tank</option>
                                <option value="M95G">M95G Air Pump</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="inAddReplaceCatatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="inAddReplaceCatatan" rows="3" name="catatan"
                                required></textarea>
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
    <div class="modal fade" id="modalViewReplacement" tabindex="-1" aria-labelledby="modalViewReplacementLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalViewReplacementLabel">Log Replacement</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formAddReplacement">
                        <div class="mb-3">
                            <label for="inViewReplaceNamaPenanggungJawab" class="form-label">Nama Penanggung
                                Jawab</label>
                            <input type="text" class="form-control" id="inViewReplaceNamaPenanggungJawab"
                                name="nama_penanggung_jawab" required>
                        </div>
                        <div class="mb-3">
                            <label for="inViewReplaceNamaSukuCadang" class="form-label">Suku Cadang</label>
                            <!-- <select class="form-select" id="inViewReplaceNamaSukuCadang" name="nomor_suku_cadang" required>
                            <option value="V020">V020 Valve</option>
                            <option value="M100">M100 Air Tank</option>
                            <option value="M95G">M95G Air Pump</option>
                        </select> -->
                            <input type="text" class="form-control" name="nomor_suku_cadang"
                                id="inViewReplaceNamaSukuCadang" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="inViewReplaceCatatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="inViewReplaceCatatan" rows="3" name="catatan"
                                required></textarea>
                        </div>
                    </form>
                </div>
                <!-- <div class="modal-footer" id="containerControlEdit">
                    <div class="float-end"><button type="button" class="btn btn-primary" id="btnEditLog">Edit</button></div>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Replacement Modal -->
    <!-- <div class="modal fade" id="modalEditReplacement" tabindex="-1" aria-labelledby="modalEditReplacementLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalEditReplacementLabel">Edit Replacement</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditReplacement">
                        <input type="hidden" name="form_id" id="inEditReplaceDeviceId">
                        <div class="mb-3">
                            <label for="inEditReplaceNamaPenanggungJawab" class="form-label">Nama Penanggung
                                Jawab</label>
                            <input type="text" class="form-control" id="inEditReplaceNamaPenanggungJawab"
                                name="nama_penanggung_jawab" required>
                        </div>
                        <div class="mb-3">
                            <label for="inEditReplaceNamaSukuCadang" class="form-label">Pilih Suku Cadang</label>
                            <select class="form-select" id="inEditReplaceNamaSukuCadang" name="nomor_suku_cadang"
                                required>
                                <option value="V020">V020 Valve</option>
                                <option value="M100">M100 Air Tank</option>
                                <option value="M95G">M95G Air Pump</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="inEditReplaceCatatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="inEditReplaceCatatan" rows="3" name="catatan"
                                required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="formEditReplacement">Simpan</button>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal Edit Replacement Part -->
    <div class="modal fade" id="modalEditReplacementPart" tabindex="-1" aria-labelledby="modalEditReplacementPartLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalEditReplacementPartLabel">Edit Replacement Part
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-sm w-100">
                        <thead>
                            <tr>
                                <form id="formAddReplacementPart">
                                    <th><input type="text" class="form-control" name="nomor_suku_cadang"
                                            placeholder="Masukan nomor suku cadang" maxlength="254" required></th>
                                    <th><input type="text" class="form-control" name="nama_suku_cadang"
                                            placeholder="Masukan nama suku cadang" maxlength="254" required></th>
                                    <th>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa-solid fa-plus"></i></button>
                                    </th>
                                </form>
                            </tr>
                        </thead>
                        <tbody id="tbBodyReplacementPart"></tbody>
                    </table>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="formEditReplacement">Simpan</button>
                </div> -->
            </div>
        </div>
    </div>

    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/device_medical_vacuum_suction_replacement.js"></script>
</body>

</html>