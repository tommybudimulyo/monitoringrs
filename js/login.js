$(function () {
  $("#formLogin").on("submit", function (event) {
    event.preventDefault();
    var data = getDataForm(this);
    $.post("/api/web/", {
      action: "login.login",
      username: data["username"],
      password: data["password"]
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          document.location = "/";
        } else if (data["msg"] == "fail") {
          // Login gagal
        }
      })
      .fail(failReqHandler);
  });
});
