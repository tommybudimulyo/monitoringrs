$(function () {
  var id_user = getParamValue("id");
  if (id_user == null) {
    window.location.replace("/");
    return;
  }
  var selected_id;
  var selected_data = {};
  var mode_confirm = "";

  function initTableDevice() {
    $("#bodyTbDevice").empty();
    $.post("/api/web/", { action: "user.get_list_device", id: id_user })
      .done(function (data) {
        $("#bodyTbDevice").empty();
        if (data["msg"] == "success") {
          if (Array.isArray(data["data"])) {
            data["data"].forEach((e) => {
              $("#bodyTbDevice").append(
                tbRowBuilder(
                  [
                    e["id"],
                    jenis_device_to_full_name_device(e["jenis"]),
                    e["serial_number"],
                    e["tanggal_dipasang"],
                    e["nama_penanggung_jawab"],
                  ],
                  encodeURI(JSON.stringify(e))
                )
              );
            });
          } else {
            $("#bodyTbDevice").append(
              tbRowBuilder(
                [
                  data["data"]["id"],
                  jenis_device_to_full_name_device(data["data"]["jenis"]),
                  data["data"]["serial_number"],
                  data["data"]["tanggal_dipasang"],
                  data["data"]["nama_penanggung_jawab"],
                ],
                encodeURI(JSON.stringify(data["data"]))
              )
            );
          }
          // add table row listener
          $("#bodyTbDevice").on("click", "tr", function () {
            var data = JSON.parse(decodeURI($(this).data("data")));
            selected_id = data["id"];
            selected_data = data;
            $("#modalActionDevice").modal("show");
            if (
              data["jenis"] == "master_alarm" ||
              data["jenis"] == "area_alarm"
            ) {
              $("#btnLihatStatusDevice").attr(
                "href",
                "/device/medical_gas_alarm/?id=" + selected_id
              );
              $("#btnLihatPressureSetting").attr(
                "href",
                "/pressure_setting?id=" + selected_id
              );
              $("#btnLihatPressureSetting").css("display", "block");
            } else if (data["jenis"] == "medical_vacuum") {
              $("#btnLihatStatusDevice").attr(
                "href",
                "/device/medical_vacuum_suction/?id=" + selected_id
              );
              $("#btnLihatPressureSetting").css("display", "none");
            } else if (data["jenis"] == "compressed_air") {
              $("#btnLihatStatusDevice").attr(
                "href",
                "/device/medical_gas_compressor/?id=" + selected_id
              );
              $("#btnLihatPressureSetting").css("display", "none");
            }
          });
        }
      })
      .fail(failReqHandler);
  }

  $("#btnActUbahInfoDevice").on("click", function () {
    $("#InputEditId").val(selected_data["id"]);
    $("#inputEditJenisDevice").val(selected_data["jenis"]);
    $("#InputEditSerialNumber").val(selected_data["serial_number"]);
    $("#inputEditTanggalDipasang").val(selected_data["tanggal_dipasang"]);
    $("#inputEditNamaPenanggungJawab").val(
      selected_data["nama_penanggung_jawab"]
    );
    $("#modalEditDevice").modal("show");
  });

  $("#btnActHpsDevice").on("click", function () {
    mode_confirm = "delete_device";
    $("#modalActionDevice").modal("hide");
    $("#modalConfirm").modal("show");
    $("#modalConfirmText").html("Data yang terhapus tidak dapat dikembalikan.");
  });

  $("#btnConfirmYes").on("click", function () {
    $("#btnConfirmYes").prop("disabled", true);
    if (mode_confirm == "delete_device") {
      $.post("/api/web/", {
        action: "user.delete_device",
        id: selected_data["id"],
      })
        .done(function (data) {
          if (data["msg"] == "success") {
            $("#modalConfirm").modal("hide");
            initTableDevice();
          }
        })
        .fail(failReqHandler)
        .always(function () {
          $("#btnConfirmYes").prop("disabled", false);
        });
    }
    // mode_confirm = "";
  });

  function initDeviceRsName() {
    $.post("/api/web/", { action: "user.get_user_rs_name", id: id_user })
      .done(function (data) {
        if (data["msg"] == "success") {
          $("#headerName").html(data["data"]);
        }
      })
      .fail(failReqHandler);
  }

  $("#formAddDevice").on("submit", function (event) {
    event.preventDefault();
    var dataForm = getDataForm(this);
    dataForm["action"] = "user.add_device";
    dataForm["id"] = id_user;
    // To prevent double click, disable submit btn
    $(".btn-simpan").prop("disabled", true);

    $.post("/api/web/", dataForm)
      .done(function (data) {
        if (data["msg"] == "success") {
          $("#modalAddDevice").modal("hide");
          initTableDevice();
        }
      })
      .fail(failReqHandler)
      .always(function () {
        $(".btn-simpan").prop("disabled", false);
      });
  });

  $("#formEditDevice").on("submit", function (event) {
    event.preventDefault();
    var dataForm = getDataForm(this);
    dataForm["action"] = "user.edit_device";
    dataForm["id"] = id_user;
    // To prevent double click, disable submit btn
    $(".btn-simpan").prop("disabled", true);

    $.post("/api/web/", dataForm)
      .done(function (data) {
        if (data["msg"] == "success") {
          $("#modalEditDevice").modal("hide");
          initTableDevice();
        }
      })
      .fail(failReqHandler)
      .always(function () {
        $(".btn-simpan").prop("disabled", false);
      });
  });

  initDeviceRsName();
  initTableDevice();
});
