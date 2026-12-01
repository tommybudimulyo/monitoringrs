$(function () {
  var selected_id = 0;
  var confirm_action = "";

  var pageTbUser = 1,
    maxPageTbUser = 1;
  var pageTbLogUser = 1,
    maxPageTbLogUser = 1;

  $("#inputPicture").on("change", function () {
    if (this.files[0].size > 1048576) {
      alert("File terlalu besar.");
      this.value = "";
      return;
    }
    const file = this.files[0];
    if (file) {
      let reader = new FileReader();
      reader.onload = function (event) {
        $("#previewPict").attr("src", event.target.result);
      };
      reader.readAsDataURL(file);
      $("#previewPict").css("display", "block");
    }
  });

  $("#inputEditPicture").on("change", function () {
    if (this.files[0].size > 1048576) {
      alert("File terlalu besar.");
      this.value = "";
      return;
    }
    const file = this.files[0];
    if (file) {
      let reader = new FileReader();
      reader.onload = function (event) {
        $("#previewEditPict").attr("src", event.target.result);
      };
      reader.readAsDataURL(file);
      $("#previewEditPict").css("display", "block");
    }
  });

  function initTableUser() {
    $("#bodyTbUser").empty();
    $("#btnUserLeft").prop("disabled", true);
    $("#btnUserRight").prop("disabled", true);
    $.post("/api/web/", { action: "user.get_list_user", page: pageTbUser })
      .done(function (data) {
        $("#bodyTbUser").empty();
        if (data["msg"] == "success") {
          pageTbUser = data["page_number"];
          maxPageTbUser = data["max_page"];
          refreshNavBtnTbUser();
          if (Array.isArray(data["data"])) {
            data["data"].forEach((e) => {
              $("#bodyTbUser").append(
                tbRowBuilder(
                  [
                    e["id"],
                    e["nama_rs"],
                    e["alamat_rs"].length > 20
                      ? e["alamat_rs"].substring(0, 20) + "..."
                      : e["alamat_rs"],
                    e["latitude"],
                    e["longitude"],
                    e["email"]
                  ],
                  encodeURI(JSON.stringify(e))
                )
              );
            });
          } else {
            $("#bodyTbUser").append(
              tbRowBuilder(
                [
                  data["data"]["id"],
                  data["data"]["nama_rs"],
                  data["data"]["alamat_rs"].length > 20
                    ? data["data"]["alamat_rs"].substring(0, 20) + "..."
                    : data["data"]["alamat_rs"],
                  data["data"]["latitude"],
                  data["data"]["longitude"],
                  data["data"]["email"]
                ],
                encodeURI(JSON.stringify(data["data"]))
              )
            );
          }
          var i1 =
            data["page_number"] * data["page_size"] - data["page_size"] + 1;
          var i2 =
            data["page_number"] * data["page_size"] < data["total_data"]
              ? data["page_number"] * data["page_size"]
              : data["total_data"];
          var i3 = data["total_data"];
          $("#fi_user").html(i1);
          $("#la_user").html(i2);
          $("#tt_user").html(i3);
          // add table row listener
          $("#bodyTbUser").on("click", "tr", function () {
            var data = JSON.parse(decodeURI($(this).data("data")));
            selected_id = data["id"];
            $("#inputEditId").val(data["id"]);
            $("#modalActionUser").modal("show");
            $("#btnActUserDevice").attr(
              "href",
              "/user_management/device.php?id=" + data["id"]
            );
          });
        } else if (data["msg"] == "empty") {
          $("#fi_user").html(0);
          $("#la_user").html(0);
          $("#tt_user").html(0);
        }
      })
      .fail(failReqHandler);
  }

  function refreshNavBtnTbUser() {
    if (pageTbUser <= 1) {
      $("#btnUserLeft").prop("disabled", true);
    } else {
      $("#btnUserLeft").prop("disabled", false);
    }
    if (pageTbUser >= maxPageTbUser) {
      $("#btnUserRight").prop("disabled", true);
    } else {
      $("#btnUserRight").prop("disabled", false);
    }
  }

  function refreshNavBtnTbUserLog() {
    if (pageTbLogUser <= 1) {
      $("#btnLogUserLeft").prop("disabled", true);
    } else {
      $("#btnLogUserLeft").prop("disabled", false);
    }
    if (pageTbLogUser >= maxPageTbLogUser) {
      $("#btnLogUserRight").prop("disabled", true);
    } else {
      $("#btnLogUserRight").prop("disabled", false);
    }
  }

  function initTableUserLog() {
    $("#btnLogUserLeft").prop("disabled", true);
    $("#btnLogUserRight").prop("disabled", true);
    $("#bodyTbLogUser").empty();
    $.post("/api/web/", {
      action: "user.get_list_log_user",
      page: pageTbLogUser
    })
      .done(function (data) {
        $("#bodyTbLogUser").empty();
        if (data["msg"] == "success") {
          pageTbLogUser = data["page_number"];
          maxPageTbLogUser = data["max_page"];
          refreshNavBtnTbUserLog();
          if (Array.isArray(data["data"])) {
            data["data"].forEach((e) => {
              $("#bodyTbLogUser").append(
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
            $("#bodyTbLogUser").append(
              tbRowBuilder(
                [
                  data["data"]["id"],
                  data["data"]["created"],
                  data["data"]["username"],
                  data["data"]["catatan"],
                  data["data"]["ipaddress"]
                ],
                encodeURI(JSON.stringify(data["data"]))
              )
            );
          }

          var i1 =
            data["page_number"] * data["page_size"] - data["page_size"] + 1;
          var i2 =
            data["page_number"] * data["page_size"] < data["total_data"]
              ? data["page_number"] * data["page_size"]
              : data["total_data"];
          var i3 = data["total_data"];
          $("#fi_log").html(i1);
          $("#la_log").html(i2);
          $("#tt_log").html(i3);

          // add table row listener
          $("#bodyTbLogUser").on("click", "tr", function () {
            var data = JSON.parse(decodeURI($(this).data("data")));
            // console.log(data);
            initDetailLog(data["id"]);
            $("#modalDetailLog").modal("show");
          });
        } else if (data["msg"] == "empty") {
          $("#fi_log").html(0);
          $("#la_log").html(0);
          $("#tt_log").html(0);
        }
      })
      .fail(failReqHandler);
  }

  function initDetailLog(id_log) {
    $("#modalDetailLogLabelId").html(textLoading());
    $.post("/api/web/", {
      action: "user.get_pressure_setting_changelog",
      id: id_log
    })
      .done(function (data) {
        $("#modalDetailLogLabelId").html(id_log);
        if (data["msg"] == "success") {
          $.each(data["data"], function (i, v) {
            if (i == "serial_number" && v == "" || v == null) {
                $("#detail_serial_number").val("Device sudah tidak terdaftar");
                return;
            } else if (i == "nama_ruang" && v == "" || v == null) {
                $("#detail_nama_ruang").val("Device sudah tidak terdaftar");
                return;
            }
            $("#detail_" + i).val(v);
          });
        }
      })
      .fail(failReqHandler);
  }

  function initFormEditUser() {
    $("#inputEditId").val(selected_id);
    $("#inputEditUsername").val("");
    $("#inputEditNamaRS").val("");
    $("#inputEditAlamatRS").val("");
    $("#inputEditEmail").val("");
    $("#inputEditLatitude").val("");
    $("#inputEditLongitude").val("");
    $("#inputEditPicture").val("");

    $.post("/api/web/", { action: "user.get_user_info", id: selected_id })
      .done(function (data) {
        if (data["msg"] == "success") {
          $("#inputEditUsername").val(data["data"]["username"]);
          $("#inputEditNamaRS").val(data["data"]["nama_rs"]);
          $("#inputEditAlamatRS").val(data["data"]["alamat_rs"]);
          $("#inputEditEmail").val(data["data"]["email"]);
          $("#inputEditLatitude").val(data["data"]["latitude"]);
          $("#inputEditLongitude").val(data["data"]["longitude"]);
        }
      })
      .fail(failReqHandler);
  }

  $("#formAddUser").on("submit", function (event) {
    event.preventDefault();

    // To prevent double click, disable submit btn
    $(".btn-simpan").prop("disabled", true);

    $.ajax({
      url: "/api/web/",
      type: "POST",
      data: new FormData($(this)[0]), // The form with the file inputs.
      processData: false,
      contentType: false // Using FormData, no need to process data.
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          initTableUser();
          initTableUserLog();
          $("#modalAddUser").modal("hide");
          $("#alertAddUser").css("display", "none");
        } else if (data["msg"] == "already_exist") {
          // fireToast("User sudah digunakan");
          $("#alertAddUser").html("Username atau email sudah digunakan");
          $("#alertAddUser").css("display", "block");
        }
      })
      .fail(failReqHandler)
      .always(function () {
        // Enable submit btn
        $(".btn-simpan").prop("disabled", false);
      });
  });

  $("#formEditUser").on("submit", function (event) {
    event.preventDefault();

    // To prevent double click, disable submit btn
    $(".btn-simpan").prop("disabled", true);

    $.ajax({
      url: "/api/web/",
      type: "POST",
      data: new FormData($(this)[0]), // The form with the file inputs.
      processData: false,
      contentType: false // Using FormData, no need to process data.
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          initTableUser();
          initTableUserLog();
          $("#modalEditUser").modal("hide");
        }
      })
      .fail(failReqHandler)
      .always(function () {
        // Enable submit btn
        $(".btn-simpan").prop("disabled", false);
      });
  });

  $("#btnActUbahInfoUser").on("click", function () {
    $("#modalActionUser").modal("hide");
    initFormEditUser();
    $("#previewEditPict").css("display", "none");
    $("#modalEditUser").modal("show");
  });

  $("#btnActHpsUser").on("click", function () {
    $("#modalActionUser").modal("hide");
    confirm_action = "delete_user";
    $("#modalConfirmText").html("Data yang terhapus tidak akan kembali.");
    $("#modalConfirm").modal("show");
  });

  $("#btnConfirmYes").on("click", function () {
    if (confirm_action == "delete_user") {
      confirm_action = "";
      $.post("/api/web/", { action: "user.delete_user", id: selected_id })
        .done(function (data) {
          if (data["msg"] == "success") {
            initTableUser();
            initTableUserLog();
            $("#modalConfirm").modal("hide");
          }
        })
        .fail(failReqHandler);
    }
  });

  $("#btnUserLeft").on("click", function () {
    pageTbUser--;
    initTableUser();
  });
  $("#btnUserRight").on("click", function () {
    pageTbUser++;
    initTableUser();
  });

  $("#btnLogUserLeft").on("click", function () {
    pageTbLogUser--;
    initTableUserLog();
  });
  $("#btnLogUserRight").on("click", function () {
    pageTbLogUser++;
    initTableUserLog();
  });

  initTableUser();
  initTableUserLog();
});
