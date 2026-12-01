<?php
require_once __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="level" content="<?php echo $_SESSION['level']; ?>">
    <title>Pressure Setting</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/main.css">

    <style>
        .card-form {
            background: #FFFFFF;
            border-radius: 15px;
        }

        .text-variables {
            font-family: 'Inter';
            font-style: normal;
            font-weight: 400;
            font-size: 16px;
            width: 150px;
        }

        .input-form {
            border: 1px solid #000000;
            border-radius: 5px;
        }

        .input-variables {
            border: 1px solid #000000;
            border-radius: 5px;
            padding-left: 5px;
            padding-right: 5px;
            width: 100px;
        }

        .input-variables-pos-1 {
            margin-left: 110px;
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
            margin-left: 220px;
            text-align: center;
        }

        .input-variables-pos-6 {
            margin-left: 165px;
            text-align: center;
        }

        .input-variables-pos-7 {
            margin-left: 10px;
            padding-left: 10px;
            <?php echo $_SESSION['level'] == 2 ? 'display: none;' : ''; ?>
        }

        .input-variables-pos-8 {
            margin-left: 10px;
            padding-left: 10px;
            <?php echo $_SESSION['level'] == 2 ? 'display: none;' : ''; ?>
        }

        .btn-simpan {
            background: #548CD8;
            border-radius: 7px;
            color: #000000;
        }

        #show-settings {
            margin: 0;
            padding: 0;
        }

        .col-gas {
            padding: 0;
            margin: 0;
            display: flex !important;
            align-items: center !important;
            flex-direction: row !important;
        }
    </style>
</head>

<body>
    <?php include_once __DIR__ . "/sideNav.php"; ?>
    <div class="p-4" id="contentBody">
        <div class="fs-2 mb-3 fw-bolder">Pressure Setting</div>
        <div class="card-form p-4" style="width: 900px;">
            <form id="formDevice">
                <input type="hidden" name="action" value="pressure_setting.set_setting_device" hidden>
                <div class="row mb-2">
                    <div class="col-lg-3"><label for="inputRumahSakit">Rumah Sakit</label></div>
                    <div class="col-lg-9">
                        <select class="form-select input-form" id="inputRumahSakit">
                            <option value="-1" selected>-- Pilih rumah sakit --</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-lg-3"><label for="inputJenisAlat">Jenis Alat</label></div>
                    <div class="col-lg-9">
                        <select class="form-select input-form" id="inputJenisAlat">
                            <option value="-1" selected>-- Pilih jenis Alat --</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-lg-3"><label for="inputSerialNumber">Serial Number</label></div>
                    <div class="col-lg-9">
                        <!-- <input type="text" class="form-control input-form" id="inputSerialNumber" name="serial_number"
                            readonly> -->
                        <select class="form-select input-form" id="inputSerialNumber">
                            <option value="-1" selected>-- Pilih serial Number --</option>
                        </select>
                    </div>
                </div>
                <div id="show-settings">
                    <div class="row mb-2">
                        <div class="col-lg-3"><label for="inputNamaRuang">Nama Ruang</label></div>
                        <div class="col-lg-9">
                            <input type="text" class="form-control input-form" id="inputNamaRuang" name="nama_ruang">
                        </div>
                    </div>

                    <div class="mb-4 mt-4">
                        <div class="text-center mb-2">
                            <img src="/img/pressure_bar_v2.png" width="543" alt="Pressure Gas Meter">
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="col-gas" id="col_oxy">
                                <div class="text-variables">OXYGEN</div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-1"
                                        step="0.1" id="input_oxy_vl_l" name="oxy_vl_l"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-2"
                                        step="0.1" id="input_oxy_l_n" name="oxy_l_n"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-3"
                                        step="0.1" id="input_oxy_n_h" name="oxy_n_h"></div>
                                <div>
                                    <select class="form-select input-variables input-variables-pos-4">
                                        <option value="Bar">Bar</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-7" name="enable_oxy"
                                    id="input_enable_oxy">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="col-gas" id="col_nit_oxi">
                                <div class="text-variables">NITROUS OXIDE</div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-1"
                                        step="0.1" id="input_nit_oxi_vl_l" name="nit_oxi_vl_l"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-2"
                                        step="0.1" id="input_nit_oxi_l_n" name="nit_oxi_l_n"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-3"
                                        step="0.1" id="input_nit_oxi_n_h" name="nit_oxi_n_h"></div>
                                <div>
                                    <select class="form-select input-variables input-variables-pos-4">
                                        <option value="Bar">Bar</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-7" name="enable_nit_oxi"
                                    id="input_enable_nit_oxi">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="col-gas" id="col_med_air">
                                <div class="text-variables">MEDICAL AIR</div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-1"
                                        step="0.1" id="input_med_air_vl_l" name="med_air_vl_l"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-2"
                                        step="0.1" id="input_med_air_l_n" name="med_air_l_n"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-3"
                                        step="0.1" id="input_med_air_n_h" name="med_air_n_h"></div>
                                <div>
                                    <select class="form-select input-variables input-variables-pos-4">
                                        <option value="Bar">Bar</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-7" name="enable_med_air"
                                    id="input_enable_med_air">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="col-gas" id="col_ins_air">
                                <div class="text-variables">INSTRUMENTS AIR</div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-1"
                                        step="0.1" id="input_ins_air_vl_l" name="ins_air_vl_l"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-2"
                                        step="0.1" id="input_ins_air_l_n" name="ins_air_l_n"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-3"
                                        step="0.1" id="input_ins_air_n_h" name="ins_air_n_h"></div>
                                <div>
                                    <select class="form-select input-variables input-variables-pos-4">
                                        <option value="Bar">Bar</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-7" name="enable_ins_air"
                                    id="input_enable_ins_air">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="col-gas" id="col_cb_dio">
                                <div class="text-variables">CARBON DIOXIDE</div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-1"
                                        step="0.1" id="input_cb_dio_vl_l" name="cb_dio_vl_l"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-2"
                                        step="0.1" id="input_cb_dio_l_n" name="cb_dio_l_n"></div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-3"
                                        step="0.1" id="input_cb_dio_n_h" name="cb_dio_n_h"></div>
                                <div>
                                    <select class="form-select input-variables input-variables-pos-4">
                                        <option value="Bar">Bar</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-7" name="enable_cb_dio"
                                    id="input_enable_cb_dio">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="text-center mb-2">
                            <img src="/img/pressure_setting_vacuum_set.svg">
                        </div>
                        <div class="d-flex flex-row align-items-center mb-2">
                            <div class="col-gas" id="col_vac">
                                <div class="text-variables">VACUUM</div>
                                <div><input type="number" class="input-variables form-control input-variables-pos-5"
                                        step="0.1" id="input_vac_vl_n" name="vac_vl_n"></div>
                                <div>
                                    <select class="form-select input-variables input-variables-pos-6">
                                        <option value="inHg">inHg</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <select class="form-select input-variables input-variables-pos-8" name="enable_vac"
                                    id="input_enable_vac">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script src="/js/main.js"></script>
    <script src="/js/pressure_setting.js"></script>
</body>

</html>