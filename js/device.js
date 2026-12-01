$(function () {
  var enable_card = [0, 0, 0, 0, 0, 0];

  function get_available_jenis_devices() {
    $.post("/api/web/", { action: "device.get_available_jenis_devices" })
      .done(function (res) {
        if (res["msg"] == "success") {
          const data = res["data"];
          data.forEach((e) => {
            switch (e.jenis) {
              case "master_alarm":
              case "area_alarm":
                enable_card[0] = 1;
                break;
              case "automatic_manifold":
                enable_card[1] = 1;
                break;
              case "medical_vacuum":
                enable_card[2] = 1;
                break;
              case "compressed_air":
                enable_card[3] = 1;
                break;
              case "modular_operating_theater":
                enable_card[4] = 1;
                break;
              case "nurse_call_system":
                enable_card[5] = 1;
                break;
            }
          });
          parse_available_card();
        } else if (res["msg"] == "empty") {
          parse_available_card();
        }
      })
      .fail(failReqHandler);
  }

  parse_available_card();

  function parse_available_card() {
    // Medical Gas Alarm
    $("#card-mga").removeClass();
    $("#card-mga").addClass("card-select-device");
    if (enable_card[0] == 0) {
      $("#card-mga").addClass("card-select-device-disabled");
    }

    // Automatic Manifold
    $("#card-am").removeClass();
    $("#card-am").addClass("card-select-device");
    if (enable_card[1] == 0) {
      $("#card-am").addClass("card-select-device-disabled");
    }

    // Medical Vacuum Suction
    $("#card-mvs").removeClass();
    $("#card-mvs").addClass("card-select-device");
    if (enable_card[2] == 0) {
      $("#card-mvs").addClass("card-select-device-disabled");
    }

    // Medical Compressed Air
    $("#card-mca").removeClass();
    $("#card-mca").addClass("card-select-device");
    if (enable_card[3] == 0) {
      $("#card-mca").addClass("card-select-device-disabled");
    }

    // Modular Operating Theater
    $("#card-mot").removeClass();
    $("#card-mot").addClass("card-select-device");
    if (enable_card[4] == 0) {
      $("#card-mot").addClass("card-select-device-disabled");
    }

    // Nurse Call System
    $("#card-ncs").removeClass();
    $("#card-ncs").addClass("card-select-device");
    if (enable_card[5] == 0) {
      $("#card-ncs").addClass("card-select-device-disabled");
    }
  }

  get_available_jenis_devices();
});
