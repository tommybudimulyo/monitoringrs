$(function () {
  var device_id = getParamValue("id");
  if (device_id == null) {
    document.location.href = "/";
    return;
  }
  var allow_edit = parseInt($("meta[name=level]").attr("content")) == 1;
  if (allow_edit) {
    $("#btnEditForm").css("display", "block");
  }

  var selectedFormId = "";
  var selected_preview_form;
  var serial_number = "";
  var pageTbFormMaintenance = 1;
  var maxPageTbFormMaintenance = 1;
  var pageTbLogFormMaintenance = 1;
  var maxPageTbLogFormMaintenance = 1;

  var form_structures = {
    Pompa: {
      "Bekerja?": {
        jawab: "",
        hint: "misal: normal, seret, tidak sama sekali",
      },
      "Output?": {
        jawab: "",
        hint: "misal: normal, seret, tidak sama sekali",
      },
      "Suhu?": {
        jawab: "",
        hint: "misal: 46 C",
      },
    },
    "Sensor suhu": {
      "Bekerja?": {
        jawab: "",
        hint: "misal: normal, seret, tidak sama sekali",
      },
      "Output?": {
        jawab: "",
        hint: "misal: normal, seret, tidak sama sekali",
      },
      "Suhu?": {
        jawab: "",
        hint: "misal: 46 C",
      },
    },
  };

  build_form_structure_edit();

  /*================FUNCTION================*/
  function get_form_structure_maintenance_edit() {
    $.post("/api/web/", {
      action: "device.get_form_structure_maintenance",
    })
      .done(function (res) {
        if (res.msg != "success") {
          return;
        }
        form_structures = JSON.parse(res.data);
        build_form_structure_edit();
      })
      .fail(failReqHandler);
  }
  function set_form_structure_maintenance() {
    $.post("/api/web/", {
      action: "device.set_form_structure_maintenance",
      form_structures: JSON.stringify(form_structures),
    })
      .done(function (res) {
        if (res.msg != "success") {
          fireToast("Gagal edit form", "danger");
          return;
        }
        fireToast("Berhasil edit form");
        $("#modalEditForm").modal("hide");
      })
      .fail(failReqHandler);
  }
  function get_form_structure_maintenance() {
    $("#formMaintenanceStruc").empty();
    $.post("/api/web/", {
      action: "device.get_form_structure_maintenance",
    })
      .done(function (res) {
        if (res.msg != "success") {
          return;
        }
        form_structures = JSON.parse(res.data);
        build_form_maintenance();
      })
      .fail(failReqHandler);
  }
  function build_form_maintenance() {
    $("#formMaintenanceStruc").empty();
    var body = ``;
    $.each(form_structures, function (judul, item_judul) {
      var jml_pertanyaan_judul = Object.keys(item_judul).length;
      var first = true;
      $.each(item_judul, function (pertanyaan, data_pertanyaan) {
        body += `<tr>`;
        if (first) {
          first = false;
          body += `<td rowspan="${jml_pertanyaan_judul}">${decodeURI(
            judul
          )}</td>`;
        }
        body += `<td>${decodeURI(pertanyaan)}</td>`;
        var name_ta = judul + "|" + pertanyaan;
        var placeholder_ta = data_pertanyaan["hint"];
        body += `<td><textarea class="form-control" name="${name_ta}" placeholder="cth : ${placeholder_ta}" rows="2"></textarea></td>`;
        body += `</tr>`;
      });
    });
    $("#formMaintenanceStruc").html(body);
  }
  function build_form_maintenance_preview(data) {
    $("#tbFormPreviewMaintenance").empty();
    var body = ``;
    $.each(data, function (judul, item_judul) {
      var jml_pertanyaan_judul = Object.keys(item_judul).length;
      var first = true;
      $.each(item_judul, function (pertanyaan, data_pertanyaan) {
        body += `<tr>`;
        if (first) {
          first = false;
          body += `<td rowspan="${jml_pertanyaan_judul}">${decodeURI(
            judul
          )}</td>`;
        }
        body += `<td>${decodeURI(pertanyaan)}</td>`;
        body += `<td>${data_pertanyaan["jawab"]}</td>`;
        body += `</tr>`;
      });
    });
    $("#tbFormPreviewMaintenance").html(body);
  }
  function build_form_structure_edit() {
    $("#previewBuildForm").empty();
    var body = ``;
    $.each(form_structures, function (judul, item_judul) {
      var jml_pertanyaan_judul = Object.keys(item_judul).length;
      var first = true;
      $.each(item_judul, function (pertanyaan, data_pertanyaan) {
        body += `<tr>`;
        if (first) {
          first = false;
          body += `<td rowspan="${jml_pertanyaan_judul}">${decodeURI(
            judul
          )}</td>`;
        }
        body += `<td>${decodeURI(pertanyaan)}</td>`;
        body += `<td>${data_pertanyaan["hint"]}</td>`;
        body += `<td><button data-judul="${judul}" data-pertanyaan="${pertanyaan}" type="button" class="btn btn-danger btn-edit-item-form"><i class="fa-solid fa-trash"></i></button></td>`;
        body += `</tr>`;
      });
    });
    $("#previewBuildForm").html(body);

    // Add action delete pertanyaan
    $("#previewBuildForm .btn-edit-item-form").on("click", function () {
      judul = $(this).data("judul");
      pertanyaan = $(this).data("pertanyaan");
      delete form_structures[judul][pertanyaan];
      // Delete judul if pertanyaan kosong
      if (Object.keys(form_structures[judul]).length <= 0) {
        delete form_structures[judul];
      }
      build_form_structure_edit();
    });
  }
  function get_model() {
    $.post("/api/web/", {
      action: "device.get_maintenance_model",
      id: device_id,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          serial_number = d["data"]["serial_number"];
          $("#inModel").val(serial_number);
          // initFormMaintenance();
        }
      })
      .fail(failReqHandler);
  }
  get_model();
  function init_preview_maintenance_form(id_form) {
    $("#preview_modalFormMaintenance").modal("show");
    $.post("/api/web/", {
      action: "device.get_maintenance_form",
      id: id_form,
    })
      .done(function (res) {
        if (res["msg"] != "success") {
          return;
        }
        // console.log(res);
        data = res.data.dataForm;
        $("#preview_tanggal").val(data.tanggal);
        $("#preview_model").val(data.model);
        $("#preview_nama_penanggung_jawab").val(data.nama_penanggung_jawab);

        build_form_maintenance_preview(data.pertanyaan);
      })
      .fail(failReqHandler);
  }
  /*================FUNCTION================*/

  $("#btnAddMaintenance").on("click", function () {
    get_form_structure_maintenance();
    $("#modalFormMaintenance").modal("show");
  });
  $("#btnEditForm").on("click", function () {
    get_form_structure_maintenance_edit();
    $("#modalEditForm").modal("show");
  });
  $("#formEditMaintenance").on("submit", function (e) {
    e.preventDefault();
    var data = getDataForm(this);
    var judul = encodeURI(data.judul);
    var pertanyaan = encodeURI(data.pertanyaan);
    if (form_structures[judul] == undefined) {
      form_structures[judul] = {};
    }
    form_structures[judul][pertanyaan] = {
      jawab: "",
      hint: escapeOutput(data.hint),
    };

    build_form_structure_edit();
  });
  $("#setFormStructure").on("click", set_form_structure_maintenance);

  $("#formMaintenance").on("submit", function (e) {
    e.preventDefault();
    var data = getDataForm(this);
    var form = {
      tanggal: null,
      model: null,
      nama_penanggung_jawab: null,
      pertanyaan: form_structures,
    };
    $.each(data, function (i, jawab) {
      if (!i.includes("|")) {
        switch (i) {
          case "tanggal":
            form.tanggal = jawab;
            break;
          case "model":
            form.model = jawab;
            break;
          case "nama_penanggung_jawab":
            form.nama_penanggung_jawab = jawab;
            break;
        }
        return;
      }
      var arr = i.split("|");
      if (arr.length != 2) {
        console.error("invalid arr length");
        return;
      }

      var judul = arr[0];
      var pertanyaan = arr[1];
      form["pertanyaan"][judul][pertanyaan].jawab = escapeOutput(jawab);
    });
    $.post("/api/web/", {
      action: "device.add_form_maintenance",
      id: device_id,
      dataForm: form,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#modalFormMaintenance").modal("hide");
          initFormMaintenance();
          initTbLogMaintenance();
        }
      })
      .fail(failReqHandler);
  });

  // Remove char " on hint
  // $("#hintInputEditForm").on("keyup", function () {
  //   var val = $(this).val().replaceAll('"', "");
  //   $(this).val(val);
  // });

  /*================TABLE STATUS================*/
  initFormMaintenance();
  function initFormMaintenance() {
    $("#tbBodyMainForm").empty();
    $("#tbBodyMainForm").html(tbRowLoading(3));
    $.post("/api/web/", {
      action: "device.get_maintenance_form_list",
      id: device_id,
      page: pageTbFormMaintenance,
    })
      .done(function (d) {
        $("#tbBodyMainForm").empty();
        if (d["msg"] == "success") {
          maxPageTbFormMaintenance = d["max_page"];

          if (pageTbFormMaintenance == maxPageTbFormMaintenance) {
            $("#btnPageMainFormRight").prop("disabled", true);
          } else {
            $("#btnPageMainFormRight").prop("disabled", false);
          }

          if (pageTbFormMaintenance == 1) {
            $("#btnPageMainFormLeft").prop("disabled", true);
          } else {
            $("#btnPageMainFormLeft").prop("disabled", false);
          }

          if (Array.isArray(d["data"])) {
            d["data"].forEach((e) => {
              $("#tbBodyMainForm").append(
                tbRowBuilder(
                  [e["id"], e["created"], e["nama_penanggung_jawab"]],
                  encodeURI(JSON.stringify(e))
                )
              );
            });
          } else {
            $("#tbBodyMainForm").append(
              tbRowBuilder(
                [
                  d["data"]["id"],
                  d["data"]["created"],
                  d["data"]["nama_penanggung_jawab"],
                ],
                encodeURI(JSON.stringify(d["data"]))
              )
            );
          }
          var i1 = d["page_number"] * d["page_size"] - d["page_size"] + 1;
          var i2 =
            d["page_number"] * d["page_size"] < d["total_data"]
              ? d["page_number"] * d["page_size"]
              : d["total_data"];
          var i3 = d["total_data"];
          $("#fi_main_form").html(i1);
          $("#la_main_form").html(i2);
          $("#tt_main_form").html(i3);

          $("#tbBodyMainForm").on("click", "tr", function () {
            var data = JSON.parse(decodeURI($(this).data("data")));
            selectedFormId = data["id"];
            init_preview_maintenance_form(selectedFormId);
            // console.log(data);
          });
        } else if (d["msg"] == "empty") {
          $("#btnPageMainFormRight").prop("disabled", true);
          $("#btnPageMainFormLeft").prop("disabled", true);
          $("#fi_main_form").html(0);
          $("#la_main_form").html(0);
          $("#tt_main_form").html(0);
        }
      })
      .fail(failReqHandler);
  }
  $("#btnPageMainFormLeft").on("click", function () {
    pageTbFormMaintenance--;
    initFormMaintenance();
  });
  $("#btnPageMainFormRight").on("click", function () {
    pageTbFormMaintenance++;
    initFormMaintenance();
  });
  /*================TABLE STATUS================*/
  /*================TABLE LOG================*/
  initTbLogMaintenance();
  function initTbLogMaintenance() {
    $("#tbBodyLogMainForm").empty();
    $("#tbBodyLogMainForm").html(tbRowLoading(5));
    $.post("/api/web/", {
      action: "device.get_maintenance_log_form_list",
      id: device_id,
      page: pageTbLogFormMaintenance,
    })
      .done(function (d) {
        $("#tbBodyLogMainForm").empty();
        if (d["msg"] == "success") {
          maxPageTbLogFormMaintenance = d["max_page"];

          if (pageTbLogFormMaintenance == maxPageTbLogFormMaintenance) {
            $("#btnLogUserMaintenanceRight").prop("disabled", true);
          } else {
            $("#btnLogUserMaintenanceRight").prop("disabled", false);
          }

          if (pageTbLogFormMaintenance == 1) {
            $("#btnLogUserMaintenanceLeft").prop("disabled", true);
          } else {
            $("#btnLogUserMaintenanceLeft").prop("disabled", false);
          }

          if (Array.isArray(d["data"])) {
            d["data"].forEach((e) => {
              $("#tbBodyLogMainForm").append(
                tbRowBuilder(
                  [
                    e["id"],
                    e["created"],
                    e["username"],
                    e["catatan"],
                    e["ipaddress"],
                  ],
                  encodeURI(JSON.stringify(e))
                )
              );
            });
          } else {
            $("#tbBodyLogMainForm").append(
              tbRowBuilder(
                [
                  d["data"]["id"],
                  d["data"]["created"],
                  d["data"]["username"],
                  d["data"]["catatan"],
                  d["data"]["ipaddress"],
                ],
                encodeURI(JSON.stringify(d["data"]))
              )
            );
          }
          var i1 = d["page_number"] * d["page_size"] - d["page_size"] + 1;
          var i2 =
            d["page_number"] * d["page_size"] < d["total_data"]
              ? d["page_number"] * d["page_size"]
              : d["total_data"];
          var i3 = d["total_data"];
          $("#fi_main_lform").html(i1);
          $("#la_main_lform").html(i2);
          $("#tt_main_lform").html(i3);

          $("#tbBodyLogMainForm").on("click", "tr", function () {
            var data = JSON.parse(decodeURI($(this).data("data")));
            selectedFormId = data["id_maintenance_form"];
            init_preview_maintenance_form(selectedFormId);
            // console.log(data);
          });
        } else if (d["msg"] == "empty") {
          $("#btnLogUserMaintenanceRight").prop("disabled", true);
          $("#btnLogUserMaintenanceLeft").prop("disabled", true);
          $("#fi_main_lform").html(0);
          $("#la_main_lform").html(0);
          $("#tt_main_lform").html(0);
        }
      })
      .fail(failReqHandler);
  }
  $("#btnLogUserMaintenanceLeft").on("click", function () {
    pageTbLogFormMaintenance--;
    initTbLogMaintenance();
  });
  $("#btnLogUserMaintenanceRight").on("click", function () {
    pageTbLogFormMaintenance++;
    initTbLogMaintenance();
  });
  /*================TABLE LOG================*/
  $("#btnPrint").on("click", function () {
    printJS({
      printable: "targetExportPrint",
      type: "html",
      scanStyles: true,
      css: "/node_modules/bootstrap/dist/css/bootstrap.min.css",
    });
  });
});
