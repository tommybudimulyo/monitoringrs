$(function () {
  function get_my_user_settings() {
    $.post("/api/web/", { action: "profile.get_my_user_settings" })
      .done(function (res) {
        if (res["msg"] == "success") {
          $("#inputUsername").val("");
          $("#inputPassword").val("");
          $("#img_photo").attr("src", res.data.path_img);
          $("#inputNamaRs").val(res.data.nama_rs);
          $("#inputEmail").val(res.data.email);
          $("#inputAlamat").val(res.data.alamat_rs);
        }
      })
      .fail(failReqHandler);
  }
  get_my_user_settings();

  $("#img_photo").on("click", function () {
    $("#inputNewPhoto").click();
  });

  $("#inputNewPhoto").on("change", function () {
    if (this.files[0].size > 1048576) {
      alert("File terlalu besar.");
      this.value = "";
      return;
    }
    const file = this.files[0];
    if (file) {
      let reader = new FileReader();
      reader.onload = function (event) {
        $("#img_photo").attr("src", event.target.result);
      };
      reader.readAsDataURL(file);
    }
  });

  $("#formProfile").on("submit", function (e) {
    e.preventDefault();

    // To prevent double click, disable submit btn
    $(".btn-simpan").prop("disabled", true);

    $.ajax({
      url: "/api/web/",
      type: "POST",
      data: new FormData($(this)[0]), // The form with the file inputs.
      processData: false,
      contentType: false, // Using FormData, no need to process data.
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          //   window.location.reload();
          window.location.replace("/profile?msg=success");
        } else if (data["msg"] == "username_already_exist") {
          fireToast("Username sudah digunakan", "danger");
        }
      })
      .fail(failReqHandler)
      .always(function () {
        // Enable submit btn
        $(".btn-simpan").prop("disabled", false);
      });
  });

  if (getParamValue("msg") == "success") {
    fireToast("Berhasil mengganti profile", "success");
  }
});
