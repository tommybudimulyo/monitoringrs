$(function () {
  var device_id = getParamValue("id");
  if (device_id == null) {
    document.location.href = "/";
    return;
  }

  var data_part_replacement = {};

  var pageTbFormReplacement = 1;
  var maxPageTbFormReplacement = 1;
  var pageTbLogFormReplacement = 1;
  var maxPageTbLogFormReplacement = 1;

  function initFormReplacement() {
    $("#tbBodyReplaceForm").empty();
    $("#tbBodyReplaceForm").html(tbRowLoading(3));
    $.post("/api/web/", {
      action: "device.get_replacement_form_list",
      id: device_id,
      page: pageTbFormReplacement
    })
      .done(function (d) {
        $("#tbBodyReplaceForm").empty();
        if (d["msg"] == "success") {
          maxPageTbFormReplacement = d["max_page"];

          if (pageTbFormReplacement == maxPageTbFormReplacement) {
            $("#btnPageReplaceFormRight").prop("disabled", true);
          } else {
            $("#btnPageReplaceFormRight").prop("disabled", false);
          }

          if (pageTbFormReplacement == 1) {
            $("#btnPageReplaceFormLeft").prop("disabled", true);
          } else {
            $("#btnPageReplaceFormLeft").prop("disabled", false);
          }

          if (Array.isArray(d["data"])) {
            d["data"].forEach((e) => {
              $("#tbBodyReplaceForm").append(
                tbRowBuilder(
                  [
                    e["id"],
                    e["created"],
                    e["nama_penanggung_jawab"],
                    e["nomor_suku_cadang"],
                    e["nama_suku_cadang"]
                  ],
                  encodeURI(JSON.stringify(e))
                )
              );
            });
          } else {
            $("#tbBodyReplaceForm").append(
              tbRowBuilder(
                [
                  d["data"]["id"],
                  d["data"]["created"],
                  d["data"]["nama_penanggung_jawab"],
                  d["data"]["nomor_suku_cadang"],
                  d["data"]["nama_suku_cadang"]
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
          $("#fi_rep_form").html(i1);
          $("#la_rep_form").html(i2);
          $("#tt_rep_form").html(i3);
        } else if (d["msg"] == "empty") {
          $("#btnPageReplaceFormRight").prop("disabled", true);
          $("#btnPageReplaceFormLeft").prop("disabled", true);
          $("#fi_rep_form").html(0);
          $("#la_rep_form").html(0);
          $("#tt_rep_form").html(0);
        }

        $("#tbBodyReplaceForm").on("click", "tr", function () {
          var data = JSON.parse(decodeURI($(this).data("data")));
          selectedFormId = data["id"];
          init_preview_replacement_form(selectedFormId);
          // console.log(data);
        });
      })
      .fail(failReqHandler);
  }

  function get_replacement_part() {
    $("#inAddReplaceNamaSukuCadang").empty();
    $.post("/api/web/", {
      action: "device.get_replacement_part_list"
    })
      .done(function (d) {
        $("#inAddReplaceNamaSukuCadang").empty();
        if (d["msg"] == "success") {
          if (Array.isArray(d["data"])) {
            var first = true;
            $.each(d["data"], function (i, v) {
              $("#inAddReplaceNamaSukuCadang").append(
                optionBuilder(
                  v["nomor_suku_cadang"],
                  v["nomor_suku_cadang"] + " " + v["nama_suku_cadang"],
                  first
                )
              );
              first = false;
            });
          } else {
            $("#inAddReplaceNamaSukuCadang").append(
              optionBuilder(
                d["data"]["nomor_suku_cadang"],
                d["data"]["nomor_suku_cadang"] +
                  " " +
                  d["data"]["nama_suku_cadang"],
                true
              )
            );
          }
        }
      })
      .fail(failReqHandler);
  }

  function initLogFormReplacement() {
    $("#tbBodyLogReplaceForm").empty();
    $("#tbBodyLogReplaceForm").html(tbRowLoading(5));
    $.post("/api/web/", {
      action: "device.get_replacement_log_form_list",
      id: device_id,
      page: pageTbLogFormReplacement
    })
      .done(function (d) {
        $("#tbBodyLogReplaceForm").empty();
        if (d["msg"] == "success") {
          maxPageTbLogFormReplacement = d["max_page"];

          if (pageTbLogFormReplacement == maxPageTbLogFormReplacement) {
            $("#btnPageLogMainFormRight").prop("disabled", true);
          } else {
            $("#btnPageLogMainFormRight").prop("disabled", false);
          }

          if (pageTbLogFormReplacement == 1) {
            $("#btnPageLogMainFormLeft").prop("disabled", true);
          } else {
            $("#btnPageLogMainFormLeft").prop("disabled", false);
          }

          if (Array.isArray(d["data"])) {
            d["data"].forEach((e) => {
              $("#tbBodyLogReplaceForm").append(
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
            $("#tbBodyLogReplaceForm").append(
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
          $("#fi_rep_lform").html(i1);
          $("#la_rep_lform").html(i2);
          $("#tt_rep_lform").html(i3);
          $("#tbBodyLogReplaceForm").on("click", "tr", function () {
            var data = JSON.parse(decodeURI($(this).data("data")));
            selectedFormId = data["id_replacement_form"];
            init_preview_replacement_form(selectedFormId);
            // console.log(data);
          });
        } else if (d["msg"] == "empty") {
          $("#btnPageLogMainFormRight").prop("disabled", true);
          $("#btnPageLogMainFormLeft").prop("disabled", true);
          $("#fi_rep_lform").html(0);
          $("#la_rep_lform").html(0);
          $("#tt_rep_lform").html(0);
        }
      })
      .fail(failReqHandler);
  }

  function init_preview_replacement_form(id_form) {
    $("#modalViewReplacement").modal("show");
    $.post("/api/web/", {
      action: "device.get_replacement_detail",
      id: id_form
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#inViewReplaceNamaPenanggungJawab").val(
            d["data"]["nama_penanggung_jawab"]
          );
          $("#inViewReplaceNamaSukuCadang").val(
            `${d["data"]["nomor_suku_cadang"]} ${d["data"]["nama_suku_cadang"]}`
          );
          $("#inViewReplaceCatatan").val(d["data"]["catatan"]);
        }
      })
      .fail(failReqHandler);
  }

  $("#btnPageReplaceFormLeft").on("click", function () {
    pageTbFormReplacement--;
    initFormReplacement();
  });

  $("#btnPageReplaceFormRight").on("click", function () {
    pageTbFormReplacement++;
    initFormReplacement();
  });

  $("#btnPageLogMainFormLeft").on("click", function () {
    pageTbLogFormReplacement--;
    initLogFormReplacement();
  });

  $("#btnPageLogMainFormRight").on("click", function () {
    pageTbLogFormReplacement++;
    initLogFormReplacement();
  });

  $("#formAddReplacement").on("submit", function (event) {
    event.preventDefault();
    var dataForm = getDataForm(this);
    dataForm["id"] = device_id;
    dataForm["action"] = "device.add_form_replacement";
    $.post("/api/web/", dataForm)
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#modalAddReplacement").modal("hide");
          initFormReplacement();
          initLogFormReplacement();
        }
      })
      .fail(failReqHandler);
  });

  initFormReplacement();
  initLogFormReplacement();
  get_replacement_part();
});
