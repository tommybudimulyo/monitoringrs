$(function () {
  var device_id = getParamValue("id");
  var interval_engine = null;
  var online_engine_1 = 0;
  var online_engine_2 = 0;
  var sign_beep_level = 0;
  var data_select_device = {};
  var selected_rs = null;
  var selected_device = null;

  /* Chart */
  var d_chart = null;
  var intv_chart = null;
  /* Chart */

  if (device_id != null) {
    console.log(device_id);
    clearInterval(interval_engine);
    interval_engine = setInterval(initEngines, 2000);
    $("#content_device").css("display", "block");
    get_nama_ruang();
    initEngines();
  }

  function process_select_device() {
    $("#select_devices").empty();
    $("#select_devices").append(
      selectOptionBuilder(-1, "Pilih Serial Number", true)
    );

    $.each(data_select_device[selected_rs]["devices"], function (i, v) {
      $("#select_devices").append(
        selectOptionBuilder(v["id"], v["serial_number"], false)
      );
    });
  }

  function process_select_rs() {
    if (data_select_device == {}) {
      console.log("no need to parse, data is empty");
      return;
    }

    $("#select_rumah_sakit").empty();
    $("#select_rumah_sakit").append(
      selectOptionBuilder(-1, "Pilih Rumah Sakit", true)
    );

    if (selected_rs == null) {
      // Iterate rumah sakit
      $.each(data_select_device, function (i, v) {
        $("#select_rumah_sakit").append(
          selectOptionBuilder(i, v["nama"], false)
        );
      });
    }
  }
  $("#select_rumah_sakit").on("change", function () {
    $("#select_devices").empty();
    selected_rs = $(this).val();
    if (selected_rs == -1) {
      return;
    }
    process_select_device();
  });
  $("#select_devices").on("change", function () {
    selected_device = $(this).val();
    if (selected_device == -1) {
      return;
    }
    device_id = selected_device;
    // $("#content_device").css("display", "block");
    $("#formInputNama input").prop("disabled", false);
    $("#formInputNama button").prop("disabled", false);
    initEngines();
    get_nama_ruang();
    clearInterval(interval_engine);
    interval_engine = setInterval(initEngines, 2000);
    $("#container_hide_device").css("display", "block");
  });

  function initSelectDevice() {
    $.post("/api/web/", { action: "device.get_list_medical_gas_compressor" })
      .done(function (data) {
        if (data["msg"] == "success") {
          if (data["data"].length <= 0) {
            console.error("data device kosong");
            return;
          }
          data_select_device = data["data"];
          process_select_rs();
        }
      })
      .fail(failReqHandler);
  }
  initSelectDevice();

  function initEngines() {
    setStatusOnline();
    $.post("/api/web/", {
      action: "device.get_status_engine",
      jenis: "compressed_air",
      id: device_id,
    })
      .done(function (d) {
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
          $("#btnMaintenance").attr("href", "maintenance?id=" + device_id);
          $("#btnReplacement").attr("href", "replacement?id=" + device_id);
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
      leadingZero(parseFloat(data["hour_meter"]).toFixed(2), 7)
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

    /*
     * Penambahan gauge 2024-05-17
     * Data phase dan gas_value hanya digunakan pada engine 1 saja, karena
     * chart dan phase status hanya ada 1
     */
    if (engine == "2") {
      return;
    }
    d_chart = data["gas_value"];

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

  // initEngines();
  // setInterval(initEngines, 2000);

  function get_nama_ruang() {
    $.post("/api/web/", {
      action: "device.get_nama_ruang_device",
      devices_id: device_id,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          $("#inputNamaRuangData").val(d["data"]);
        }
      })
      .fail(failReqHandler);
  }

  $("#formInputNama").on("submit", function (event) {
    event.preventDefault();

    var data = getDataForm(this);
    $.post("/api/web/", {
      action: "device.set_nama_ruang_device",
      devices_id: device_id,
      nama_ruang: data.nama_ruang,
    })
      .done(function (d) {
        if (d["msg"] == "success") {
          fireToast("Berhasil di simpan");
        }
      })
      .fail(failReqHandler);
  });

  /* Chart */
  var gaugeMedAir = $("#gaugeMedAir").highcharts(
    {
      chart: {
        type: "solidgauge",
        backgroundColor: null,
      },
      title: null,
      pane: {
        center: ["50%", "50%"],
        size: "68%",
        startAngle: -115,
        endAngle: 115,
        background: {
          backgroundColor: "black",
          innerRadius: "100%",
          outerRadius: "105%",
          shape: "arc",
        },
      },
      tooltip: {
        enabled: false,
      },
      yAxis: {
        min: 0,
        max: 8,
        title: null,
        endOnTick: false,
        lineWidth: 0,
        stops: [
          [0.1, "#00FA00"],
          [0.5, "#00FA00"],
          [0.9, "#00FA00"],
        ],
        tickInterval: 1,
        minorTickInterval: 0,
        tickPosition: "outside",
        tickColor: "#000000",
        tickWidth: 3,
        labels: {
          distance: 23,
          style: {
            color: "black",
            fontWeight: "bold",
          },
        },
      },
      credits: {
        enabled: false,
      },
      exporting: {
        enabled: false,
      },
      plotOptions: {
        solidgauge: {
          dataLabels: {
            enabled: false,
          },
          linecap: "round",
          stickyTracking: false,
          rounded: true,
        },
      },
      series: [
        {
          data: [null],
          threshold: undefined,
          tooltip: {
            valueSuffix: " Bar",
          },
          innerRadius: "70%",
          dataLabels: {
            enabled: true,
            useHTML: true,
            align: "center",
            verticalAlign: "middle",
            borderWidth: 0,
            formatter: function () {
              return '<div style="text-align:center">' + this.y + "</div>";
            },
            style: {
              fontFamily: "Roboto",
              fontWeight: "bold",
              fontSize: "50px",
              textShadow: "0",
              color: "#000",
            },
          },
        },
      ],
    },
    function (chart) {
      chart.renderer
        .html(
          `<img src="/img/gauge_trail.svg" class="gauge-backtrail" /><div style="width: 300px;"><div class="text-center mx-auto py-1" style="font-weight: bold;width: 240px; border-radius: 5px; border: 0px solid #000; background: transparent; color: #000;">PRESSURE</div><div id="gaugeVac_container_warn"></div></div>`,
          0,
          235
        )
        .css({
          fontSize: "25px",
          fontFamily: "Roboto",
          fontStyle: "normal",
          fontWeight: 400,
        })
        .add();

      chart.renderer
        .text("Bar", 220, 205)
        .css({
          fontWeight: "bold",
          fontSize: "14px",
        })
        .add();

      clearInterval(intv_chart);

      intv_chart = setInterval(function () {
        chart.update({
          series: [{ data: [d_chart] }],
        });
      }, 1000);
    }
  );
  /* end of Chart */
});
