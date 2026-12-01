$(function () {
  var level = $("meta[name=level]").attr("content");
  var id_device = getParamValue("id");

  var selected_rs;
  var selected_jenis_devices;
  var selected_devices_id;

  if (id_device != null) {
    selected_devices_id = id_device;
    initDeviceSettings();
  }

  function get_list_rs_user_has_alarm() {
    $("#inputRumahSakit").empty();
    $.post("/api/web/", {
      action: "pressure_setting.get_list_rs_user_has_alarm",
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#inputRumahSakit").append(
            selectOptionBuilder("-1", "-- Pilih rumah sakit --", true)
          );
          d["data"].forEach((e) => {
            $("#inputRumahSakit").append(
              selectOptionBuilder(e["id"], e["nama_rs"])
            );
          });
        }
      })
      .fail(failReqHandler);
  }

  $("#inputRumahSakit").on("change", function () {
    show_settings(false);
    selected_rs = $(this).val();
    if (selected_rs == -1) {
      $("#inputJenisAlat").empty();
      $("#inputSerialNumber").empty();
      return;
    }
    get_list_jenis_by_rs();
  });

  function get_list_jenis_by_rs() {
    $("#inputJenisAlat").empty();
    $.post("/api/web/", {
      action: "pressure_setting.get_list_jenis_by_rs",
      id: selected_rs,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#inputJenisAlat").append(
            selectOptionBuilder("-1", "-- Pilih jenis Alat --", true)
          );
          d["data"].forEach((e) => {
            $("#inputJenisAlat").append(
              selectOptionBuilder(
                e["jenis"],
                e["jenis"] == "master_alarm" ? "Master Alarm" : "Area Alarm"
              )
            );
          });
        }
      })
      .fail(failReqHandler);
  }

  $("#inputJenisAlat").on("change", function () {
    show_settings(false);
    selected_jenis_devices = $(this).val();
    if (selected_jenis_devices == -1) {
      $("#inputSerialNumber").empty();
      return;
    }
    get_list_devices_by_rs_jenis();
  });

  function get_list_devices_by_rs_jenis() {
    $("#inputSerialNumber").empty();
    $.post("/api/web/", {
      action: "pressure_setting.get_list_devices_by_rs_jenis",
      id: selected_rs,
      jenis: selected_jenis_devices,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#inputSerialNumber").append(
            selectOptionBuilder("-1", "-- Pilih serial Number --", true)
          );
          d["data"].forEach((e) => {
            $("#inputSerialNumber").append(
              selectOptionBuilder(e["id"], e["serial_number"])
            );
          });
        }
      })
      .fail(failReqHandler);
  }

  $("#inputSerialNumber").on("change", function () {
    selected_devices_id = $(this).val();
    if (selected_devices_id == -1) {
      return;
    }
    // console.log(selected_devices_id);
    initDeviceSettings();
  });

  //   function initSelectJenisAlat() {
  //     $("#inputJenisAlat").empty();
  //     $("#inputSerialNumber").val("");
  //     $("#inputNamaRuang").val("");
  //     $("#formDevice input[type=number]").val("");
  //     $.post("/api/web/", {
  //       action: "pressure_setting.get_list_device_by_rs_user",
  //       id: $("#inputRumahSakit").val()
  //     })
  //       .done(function (d) {
  //         if (d["msg"] == "success") {
  //           if (Array.isArray(d["data"])) {
  //             var first = true;
  //             d["data"].forEach((e) => {
  //               $("#inputJenisAlat").append(
  //                 selectOptionBuilder(
  //                   e["id"],
  //                   jenis_device_to_full_name_device(e["jenis"]),
  //                   first
  //                 )
  //               );
  //               if (first) id_device = e["id"];
  //               first = false;
  //             });
  //           } else {
  //             $("#inputJenisAlat").append(
  //               selectOptionBuilder(
  //                 d["data"]["id"],
  //                 jenis_device_to_full_name_device(d["data"]["jenis"]),
  //                 true
  //               )
  //             );
  //             id_device = d["data"]["id"];
  //           }
  //           initDeviceSettings();
  //         } else if (d["msg"] == "empty") {
  //         }
  //       })
  //       .fail(failReqHandler);
  //   }

  function initDeviceSettings() {
    //   $("#inputSerialNumber").val("");
    $("#inputNamaRuang").val("");
    $("#formDevice input[type=number]").val("");
    $.post("/api/web/", {
      action: "pressure_setting.get_device_settings_info",
      id: selected_devices_id,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          var header_text = d["data"]["serial_number"];
          header_text += " ";
          header_text += jenis_device_to_full_name_device(d["data"]["jenis"]);
          $("#titleHeader").html(header_text);

          // $("#inputSerialNumber").val(d["data"]["serial_number"]);
          $("#inputNamaRuang").val(d["data"]["nama_ruang"]);
          $("#input_oxy_vl_l").val(d["data"]["oxy_vl_l"]);
          $("#input_oxy_l_n").val(d["data"]["oxy_l_n"]);
          $("#input_oxy_n_h").val(d["data"]["oxy_n_h"]);
          $("#input_nit_oxi_vl_l").val(d["data"]["nit_oxi_vl_l"]);
          $("#input_nit_oxi_l_n").val(d["data"]["nit_oxi_l_n"]);
          $("#input_nit_oxi_n_h").val(d["data"]["nit_oxi_n_h"]);
          $("#input_med_air_vl_l").val(d["data"]["med_air_vl_l"]);
          $("#input_med_air_l_n").val(d["data"]["med_air_l_n"]);
          $("#input_med_air_n_h").val(d["data"]["med_air_n_h"]);
          $("#input_ins_air_vl_l").val(d["data"]["ins_air_vl_l"]);
          $("#input_ins_air_l_n").val(d["data"]["ins_air_l_n"]);
          $("#input_ins_air_n_h").val(d["data"]["ins_air_n_h"]);
          $("#input_cb_dio_vl_l").val(d["data"]["cb_dio_vl_l"]);
          $("#input_cb_dio_l_n").val(d["data"]["cb_dio_l_n"]);
          $("#input_cb_dio_n_h").val(d["data"]["cb_dio_n_h"]);
          $("#input_vac_vl_n").val(d["data"]["vac_vl_n"]);

          $("#input_enable_oxy").val(d["data"]["enable_oxy"]);
          $("#input_enable_nit_oxi").val(d["data"]["enable_nit_oxi"]);
          $("#input_enable_med_air").val(d["data"]["enable_med_air"]);
          $("#input_enable_ins_air").val(d["data"]["enable_ins_air"]);
          $("#input_enable_cb_dio").val(d["data"]["enable_cb_dio"]);
          $("#input_enable_vac").val(d["data"]["enable_vac"]);

          show_settings();

          render_disabled_enabled("oxy", d["data"]["enable_oxy"]);
          render_disabled_enabled("nit_oxi", d["data"]["enable_nit_oxi"]);
          render_disabled_enabled("med_air", d["data"]["enable_med_air"]);
          render_disabled_enabled("ins_air", d["data"]["enable_ins_air"]);
          render_disabled_enabled("cb_dio", d["data"]["enable_cb_dio"]);
          render_disabled_enabled("vac", d["data"]["enable_vac"]);

          $("input.number").on("focusout", function (event) {
            $(this).val($(this).val().replace(/,/g, "."));
          });
        } else if (d["msg"] == "empty") {
        }
      })
      .fail(failReqHandler);
  }

  $("#formDevice").on("submit", function (event) {
    event.preventDefault();
    var data = getDataForm(this);
    data.id = selected_devices_id;
    // console.log(data);
    $.post("/api/web/", data)
      .done(function (res) {
        if (res["msg"] == "success") {
          fireToast("Berhasil di simpan");
        }
      })
      .fail(failReqHandler);
  });

  function show_settings(val = true) {
    if (!val) {
      $("#show-settings input").prop("disabled", true);
      $("#show-settings select").prop("disabled", true);
      $("#show-settings button").prop("disabled", true);
    } else {
      $("#show-settings input").prop("disabled", false);
      $("#show-settings select").prop("disabled", false);
      $("#show-settings button").prop("disabled", false);
    }
  }

  function render_disabled_enabled(gas, enable) {
    if (enable) {
      $(`#col_${gas}`).css("background-color", "transparent");
      $(`#col_${gas} input`).prop("disabled", false);
      $(`#col_${gas} select`).prop("disabled", false);
    } else {
      $(`#col_${gas}`).css("background-color", "lightgrey");
      $(`#col_${gas} input`).prop("disabled", true);
      $(`#col_${gas} select`).prop("disabled", true);
    }
  }

  $(".input-variables-pos-7").on("change", function () {
    const gas = $(this).attr("name").replaceAll("enable_", "");
    const val = parseInt($(this).val());

    render_disabled_enabled(gas, val);
  });

  $(".input-variables-pos-7,.input-variables-pos-8").on("change", function () {
    const gas = $(this).attr("name").replaceAll("enable_", "");
    const val = parseInt($(this).val());
    render_disabled_enabled(gas, val);
  });

  show_settings(false);

  // $("#inputRumahSakit").on("change", initSelectJenisAlat);
  //   $("#inputJenisAlat").on("change", initDeviceSettings);
  get_list_rs_user_has_alarm();
});
