$(function () {
  var device_id = getParamValue("id");
  if (device_id == null) {
    document.location.href = "/";
    return;
  }
  document.getElementById("inDate").valueAsDate = new Date();
  var selectedFormId = "";
  var serial_number = "";
  var pageTbFormMaintenance = 1;
  var maxPageTbFormMaintenance = 1;
  var pageTbLogFormMaintenance = 1;
  var maxPageTbLogFormMaintenance = 1;

  function initFormMaintenance() {
    $("#tbBodyMainForm").empty();
    $("#tbBodyMainForm").html(tbRowLoading(3));
    $.post("/api/web/", {
      action: "device.get_maintenance_form_list",
      id: device_id,
      page: pageTbFormMaintenance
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
                  d["data"]["nama_penanggung_jawab"]
                ],
                encodeURI(JSON.stringify(d["data"]))
              )
            );
          }
          var i1 =
            d["page_number"] * d["page_size"] - d["page_size"] + 1;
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

  function initTbLogMaintenance() {
    $("#tbBodyLogMainForm").empty();
    $("#tbBodyLogMainForm").html(tbRowLoading(5));
    $.post("/api/web/", {
      action: "device.get_maintenance_log_form_list",
      id: device_id,
      page: pageTbLogFormMaintenance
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
                    e["ipaddress"]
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
                  d["data"]["ipaddress"]
                ],
                encodeURI(JSON.stringify(d["data"]))
              )
            );
          }
          var i1 =
            d["page_number"] * d["page_size"] - d["page_size"] + 1;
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

  function get_model() {
    $.post("/api/web/", {
      action: "device.get_maintenance_model",
      id: device_id
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          serial_number = d["data"]["serial_number"];
          $("#inModel").val(serial_number);
          initFormMaintenance();
        }
      })
      .fail(failReqHandler);
  }

  function init_preview_maintenance_form(id_form) {
    $("#preview_formMaintenance")
      .find('input[type="checkbox"]')
      .prop("checked", false);
    $("#preview_formMaintenance").find("textarea").html("");
    $("#preview_formMaintenance").find('input[type="text"]').val("");
    $.post("/api/web/", {
      action: "device.get_maintenance_form",
      id: id_form
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $.each(d["data"]["dataForm"], function (i, v) {
            var target = "input[name=preview_" + i + "]";
            if ($(target).is(":input")) {
              if ($(target).prop("type") == "checkbox") {
                $(target).prop("checked", true);
              } else {
                $(target).val(v);
              }
              return;
            }
            $("textarea[name=preview_" + i + "]").html(v);
          });
          $("#preview_modalFormMaintenance").modal("show");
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

  $("#btnLogUserMaintenanceLeft").on("click", function () {
    pageTbLogFormMaintenance--;
    initTbLogMaintenance();
  });
  $("#btnLogUserMaintenanceRight").on("click", function () {
    pageTbLogFormMaintenance++;
    initTbLogMaintenance();
  });

  $("#btnAddMaintenance").on("click", function () {
    $("#modalFormMaintenance").modal("show");
  });

  $("#formMaintenance").on("submit", function (event) {
    event.preventDefault();
    var dataForm = getDataForm(this);
    $.post("/api/web/", {
      action: "device.add_form_maintenance",
      id: device_id,
      dataForm: dataForm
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

  $("#btnPrint").on("click", function () {
    printJS({
      printable: "targetExportPrint",
      type: "html",
      scanStyles: true,
      css: "/node_modules/bootstrap/dist/css/bootstrap.min.css"
    });
  });

  // initFormMaintenance();
  get_model();
  initTbLogMaintenance();
});
