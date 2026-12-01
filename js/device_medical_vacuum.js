$(function() {
  var device_id = getParamValue("id");
  var online_engine_1 = 0;
  var online_engine_2 = 0;
  var sign_beep_level = 0;
  function initSelectDevice() {
    $.post("/api/web/", { action: "device.get_list_medical_vacuum" })
      .done(function(data) {
        if (data["msg"] == "success") {
          $("#selectDevice").empty();
          if (Array.isArray(data["data"])) {
            var first = true;
            $.each(data["data"], function(i, v) {
              if (first && device_id == null) {
                device_id = v["id"];
              }
              $("#selectDevice").append(
                selectOptionBuilder(
                  v["id"],
                  `${v["serial_number"]} ${v["nama_rs"]}`,
                  device_id == null ? first : v["id"] == device_id
                )
              );
              first = false;
            });
          } else {
            device_id = data["data"]["id"];
            $("#selectDevice").append(
              selectOptionBuilder(
                data["data"]["id"],
                `${data["data"]["serial_number"]} ${data["data"]["nama_rs"]}`,
                true
              )
            );
          }
        }
      })
      .fail(failReqHandler);
  }
  initSelectDevice();
  $("#selectDevice").on("change", function() {
    var value = $(this).val();
    window.location.href = "/device/medical_vacuum/?id=" + value;
  });

  function initEngines() {
    setStatusOnline();
    $.post("/api/web/", {
      action: "device.get_status_engine",
      jenis: "medical_vacuum",
      id: device_id
    })
      .done(function(d) {
        if (d["msg"] == "success") {
          device_id = d["data"]["id"];
          sign_beep_level = 0;
          set_engine("1", d["data"]["engine1"]);
          set_engine("2", d["data"]["engine2"]);

          if (sign_beep_level > 0) {
            if (audioplayer.paused) {
              if (sign_beep_level == 1) {
                $("#audio_beep").attr("src", "/sound/warning.mp3");
              } else if (sign_beep_level == 2) {
                $("#audio_beep").attr("src", "/sound/emergency.mp3");
              }
              audioplayer.play();
              console.log("play", sign_beep_level);
            }
          } else {
            audioplayer.pause();
          }
          // $("#headerTitle").html(
          //   `${d["data"]["serial_number"]} Medical Gas Vacuum Suction`
          // );
          $("#btnMaintenance").attr("href", "maintenance.php?id=" + device_id);
          $("#btnReplacement").attr("href", "replacement.php?id=" + device_id);
        }
      })
      .fail(failReqHandler);
  }

  function set_engine(engine, data) {
    switch (engine) {
      case "1":
        online_engine_1 = data["online"];
        break;
      case "2":
        online_engine_2 = data["online"];
        break;
    }
    if (data["on_off"] == "1") {
      $("#" + engine + "en_on").attr("src", "/img/device_engine_on.svg");
      $("#" + engine + "en_off").attr("src", "/img/device_engine_off_grey.svg");
    } else {
      $("#" + engine + "en_on").attr("src", "/img/device_engine_on_grey.svg");
      $("#" + engine + "en_off").attr("src", "/img/device_engine_off.svg");
    }

    if (data["emergency"] == "1") {
      // if (data["on_off"] == "1") {
      sign_beep_level = 2;
      // }
      $("#" + engine + "en_emergency").attr(
        "src",
        "/img/device_engine_emergency.svg"
      );
    } else {
      $("#" + engine + "en_emergency").attr(
        "src",
        "/img/device_engine_emergency_grey.svg"
      );
    }

    if (data["warning"] == "1") {
      if (
        // data["on_off"] == "1" &&
        sign_beep_level < 2
      ) {
        sign_beep_level = 1;
      }
      $("#" + engine + "en_warning").attr(
        "src",
        "/img/device_engine_warning.svg"
      );
    } else {
      $("#" + engine + "en_warning").attr(
        "src",
        "/img/device_engine_warning_grey.svg"
      );
    }

    $("#" + engine + "en_hour_meter").html(
      leadingZero(parseInt(data["hour_meter"]), 6)
    );
    $("#" + engine + "en_temp").html(data["temp"]);

    if (data["load_status_warning"] == "1") {
      $("#" + engine + "en_load_status_normal").attr(
        "src",
        "/img/device_engine_sign_normal_grey.svg"
      );
      $("#" + engine + "en_load_status_overload").attr(
        "src",
        "/img/device_engine_sign_overload.svg"
      );
    } else {
      $("#" + engine + "en_load_status_normal").attr(
        "src",
        "/img/device_engine_sign_normal.svg"
      );
      $("#" + engine + "en_load_status_overload").attr(
        "src",
        "/img/device_engine_sign_overload_grey.svg"
      );
    }
    if (data["phase_status_failure"] == "1") {
      $("#" + engine + "en_phase_status_normal").attr(
        "src",
        "/img/device_engine_sign_normal_grey.svg"
      );
      $("#" + engine + "en_phase_status_failure").attr(
        "src",
        "/img/device_engine_sign_failure.svg"
      );
    } else {
      $("#" + engine + "en_phase_status_normal").attr(
        "src",
        "/img/device_engine_sign_normal.svg"
      );
      $("#" + engine + "en_phase_status_failure").attr(
        "src",
        "/img/device_engine_sign_failure_grey.svg"
      );
    }
  }

  function setStatusOnline() {
    if (online_engine_1 && online_engine_2) {
      $("#statusOnline").attr("title", "Online");
      $("#statusOnline").html(
        `<i class="fa-solid fa-globe" style="color: #05FB00;"></i>`
      );
    } else {
      $("#statusOnline").attr("title", "Offline");
      $("#statusOnline").html(
        `<i class="fa-solid fa-globe" style="color: #FF0000;"></i>`
      );
    }
  }

  initEngines();
  setInterval(initEngines, 2000);
});
