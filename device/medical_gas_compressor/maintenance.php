<?php
require_once __DIR__ . "/../../auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="level" content="<?php echo $_SESSION['level']; ?>" />
    <title>Maintenance</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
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

        .btn-edit-item-form {
            /* width: 100%;
            height: 100%; */
        }

        #formMaintenanceStruc textarea::-webkit-input-placeholder {
            opacity: 0.4;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/../../sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Maintenance</div>
        <div class="card-main card mb-4">
            <div class="card-header card-main-header p-3">Maintenance Form</div>
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-primary btn-main mb-2" id="btnAddMaintenance">Add
                        Maintenance</button>
                    <button type="button" class="btn btn-primary btn-main mb-2" id="btnEditForm"
                        style="display: none;">Edit Form</button>

                </div>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Created</th>
                            <th>Nama Penanggung Jawab</th>
                        </tr>
                    </thead>
                    <tbody id="tbBodyMainForm">
                    </tbody>
                </table>

                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnPageMainFormLeft" disabled><i
                                class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnPageMainFormRight" disabled><i
                                class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_main_form">0</span> to <span
                                id="la_main_form">0</span> of <span id="tt_main_form">0</span> entries</div>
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
                    </tbody>
                </table>

                <div class="row">
                    <div class="col-auto">
                        <button class="btn btn-pagination" id="btnLogUserMaintenanceLeft" disabled><i
                                class="fa-solid fa-arrow-left"></i></button>
                        <button class="btn btn-pagination" id="btnLogUserMaintenanceRight" disabled><i
                                class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="col d-flex align-items-center justify-content-center">
                        <div class="text-center">Showing <span id="fi_main_lform">0</span> to <span
                                id="la_main_lform">0</span> of <span id="tt_main_lform">0</span> entries</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal form maintenance -->
    <div class="modal fade" id="modalFormMaintenance" tabindex="-1" aria-labelledby="modalFormMaintenanceLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalFormMaintenanceLabel">Form Maintenance</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center fw-bold">LAPORAN MAINTENANCE CENTRAL COMPRESSOR SYSTEM</div>
                    <form id="formMaintenance">
                        <div class="mb-2">
                            <label for="inDate" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="inDate" name="tanggal" required>
                        </div>
                        <div class="mb-2">
                            <label for="inModel" class="form-label">Serial Number</label>
                            <input type="text" class="form-control" id="inModel" name="model" readonly required>
                        </div>
                        <div class="mb-3">
                            <label for="inPetugas" class="form-label">Petugas</label>
                            <input type="text" class="form-control" id="inPetugas" name="nama_penanggung_jawab"
                                required>
                        </div>

                        <table class="table table-bordered w-100">
                            <thead class="text-center">
                                <tr>
                                    <th>JUDUL</th>
                                    <th>PERTANYAAN</th>
                                    <th>JAWABAN</th>
                                </tr>
                            </thead>
                            <tbody id="formMaintenanceStruc">
                                <tr>
                                    <td rowspan="3">Pompa</td>
                                    <td>Bekerja?</td>
                                    <td>
                                        <textarea class="form-control" name="Pompa|Bekerja?"
                                            placeholder="hint: normal, abnormal, mati" rows="2"></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Output?</td>
                                    <td>
                                        <textarea class="form-control" name="Pompa|Bekerja?"
                                            placeholder="hint: normal, abnormal, mati" rows="2"></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Suhu?</td>
                                    <td>
                                        <textarea class="form-control" name="Pompa|Bekerja?" placeholder="hint: 44 C"
                                            rows="2"></textarea>
                                    </td>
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

    <!-- Modal form maintenance -->
    <div class="modal fade" id="modalEditForm" tabindex="-1" aria-labelledby="modalFormMaintenanceLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="modalEditFormlabel">Form Maintenance
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center fw-bold">LAPORAN MAINTENANCE CENTRAL COMPRESSOR SYSTEM</div>

                    <table class="table table-bordered w-100">
                        <thead>
                            <form id="formEditMaintenance">
                                <tr>
                                    <th><textarea class="form-control" name="judul" rows="2"
                                            placeholder="Judul"></textarea></th>
                                    <th><textarea class="form-control" name="pertanyaan" rows="2"
                                            placeholder="Pertanyaan"></textarea></th>
                                    <th><textarea class="form-control" name="hint" rows="2" placeholder="Hint"
                                            id="hintInputEditForm"></textarea></th>
                                    <th><button type="submit" class="btn btn-primary">
                                            <i class="fa-solid fa-plus"></i></button></th>
                                </tr>
                            </form>
                        </thead>
                        <tbody id="previewBuildForm">
                            <!-- <tr>
                                <td rowspan="3">Pompa</td>
                                <td>Bekerja?</td>
                                <td>misal: normal, seret, tidak sama sekali</td>
                                <td><button type="button" class="btn btn-primary">
                                        <i class="fa-solid fa-minus"></i></button></td>
                            </tr>
                            <tr>
                                <td>Output?</td>
                                <td>misal: normal, seret, tidak sama sekali</td>
                                <td><button type="button" class="btn btn-primary">
                                        <i class="fa-solid fa-minus"></i></button></td>
                            </tr>
                            <tr>
                                <td>Suhu?</td>
                                <td>misal: 46 C</td>
                                <td><button type="button" class="btn btn-primary">
                                        <i class="fa-solid fa-minus"></i></button></td>
                            </tr>
                            <tr>
                                <td rowspan="3">Pompa</td>
                                <td>Bekerja?</td>
                                <td>misal: normal, seret, tidak sama sekali</td>
                                <td><button type="button" class="btn btn-primary">
                                        <i class="fa-solid fa-minus"></i></button></td>
                            </tr>
                            <tr>
                                <td>Output?</td>
                                <td>misal: normal, seret, tidak sama sekali</td>
                                <td><button type="button" class="btn btn-primary">
                                        <i class="fa-solid fa-minus"></i></button></td>
                            </tr>
                            <tr>
                                <td>Suhu?</td>
                                <td>misal: 46 C</td>
                                <td><button type="button" class="btn btn-primary">
                                        <i class="fa-solid fa-minus"></i></button></td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="setFormStructure">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal preview maintenance form -->
    <div class="modal fade" id="preview_modalFormMaintenance" tabindex="-1"
        aria-labelledby="preview_modalFormMaintenanceLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content card-modal">
                <div class="modal-header">
                    <h1 class="modal-title text-modal-title" id="preview_modalFormMaintenanceLabel">Form Maintenance
                    </h1>
                    <div>
                        <button type="button" class="btn" id="btnPrint"><i class="fa-solid fa-print"></i></button>
                        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>
                <div class="modal-body" id="targetExportPrint">
                    <div class="text-center fw-bold">LAPORAN MAINTENANCE CENTRAL COMPRESSOR SYSTEM</div>
                    <div id="preview_formMaintenance">
                        <div class="mb-2">
                            <label for="preview_tanggal" class="form-label">Tanggal</label>
                            <input type="date" readonly class="form-control" id="preview_tanggal"
                                name="preview_tanggal">
                        </div>
                        <div class="mb-2">
                            <label for="preview_model" class="form-label">Serial Number</label>
                            <input type="text" readonly class="form-control" id="preview_model" name="preview_model">
                        </div>
                        <div class="mb-3">
                            <label for="preview_nama_penanggung_jawab" class="form-label">Petugas</label>
                            <input type="text" readonly class="form-control" id="preview_nama_penanggung_jawab"
                                name="preview_nama_penanggung_jawab">
                        </div>

                        <table class="table table-bordered w-100">
                            <thead class="text-center">
                                <tr>
                                    <th>JUDUL</th>
                                    <th>PERTANYAAN</th>
                                    <th>JAWABAN</th>
                                </tr>
                            </thead>
                            <tbody id="tbFormPreviewMaintenance"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer" id="footerModalEdit" style="display: none;">
                    <div class="float-end">
                        <button type="butto" class="btn btn-primary" id="btnSaveEdit">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/node_modules/print-js/dist/print.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/device_medical_vacuum_suction_maintenance.js"></script>
</body>

</html>