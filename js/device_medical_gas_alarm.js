var gaugeOxy;
var gaugeNitOxy;
var gaugeMedAir;
var gaugeVac;
var gaugeInsAir;
var gaugeCarDxy;

function update_val_gauge(gauge_obj, new_val) {
  //   let point, newVal, inc;

  //   if (gauge_obj) {
  //     point = gauge_obj.series[0].points[0];
  //     inc = new_val;
  //     newVal = point.y + inc;

  //     if (newVal < 0 || newVal > 200) {
  //       newVal = point.y - inc;
  //     }

  //     point.update(newVal);
  //   }
  //   gauge_obj.series[0]
  console.log(gauge_obj.series);
}

$(function () {
  var d_chart = [null, null, null, null, null, null];
  var enable_chart = [true, true, true, true, true, true];
  var bb_chart2 = [3.5, 3.5, 3.5, -30, 3.5, 3.5];
  var bb_chart1 = [2, 2, 2, null, 2, 2];
  var ba_chart = [6, 6, 6, null, 6, 6];
  var id_chart = [
    "gaugeOxy",
    "gaugeNitOxy",
    "gaugeMedAir",
    "gaugeVac",
    "gaugeInsAir",
    "gaugeCarDxy",
  ];
  var intv_chart = [null, null, null, null, null, null];
  var is_playing_audio = false;

  // level 0 is mute, 1 is warning, 2 is emergency
  // var beep_sound_level = 0;
  var selectedDeviceId = null;
  function buildGauge(
    target,
    data_target,
    title,
    unit = "Bar",
    bg_title,
    color_title = "#fff",
    min_val = 0,
    max_val = 8,
    reverse = false,
    bg_img_title = null,
    layer_2_color = null
  ) {
    $(target + "_cont_gauge").css("display", "block");
    return $(target).highcharts(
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
          min: min_val,
          max: max_val,
          title: null,
          endOnTick: false,
          lineWidth: 0,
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
            data: [0],
            threshold: reverse ? 0 : undefined,
            tooltip: {
              valueSuffix: " inHg",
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
        var class_bg_chart = "";
        if (class_bg_chart != "") {
          console.log(
            target,
            class_bg_chart,
            d_chart[data_target],
            bb_chart2[data_target],
            ba_chart[data_target]
          );
        }
        chart.renderer
          .html(
            `<img src="/img/gauge_trail.svg" class="gauge-backtrail" /><div style="width: 300px;"><div class="text-center mx-auto py-1" style="width: 240px; border-radius: 5px; border: 3px solid #000; background: ${bg_title}; color: ${color_title};${
              bg_img_title != null
                ? `background-image: url(${bg_img_title});background-repeat: repeat;`
                : ""
            }">${
              layer_2_color != null
                ? "<div class='layer2-title-gauge' style='background-color:" +
                  layer_2_color +
                  ";'>" +
                  title +
                  "</div>"
                : title
            }</div><div id="${target}_container_warn" class="${class_bg_chart}"></div></div>`,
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
          .text(unit, 220, 205)
          .css({
            fontWeight: "bold",
            fontSize: "14px",
          })
          .add();

        clearInterval(intv_chart[data_target]);

        intv_chart[data_target] = setInterval(function () {
          chart.update({
            series: [{ data: [d_chart[data_target]] }],
            yAxis: {
              stops: parse_stops(data_target),
              tickInterval: data_target != 3 ? 1 : 5,
            },
          });
        }, 1000);
      }
    );
  }

  function init_chart() {
    gaugeOxy = buildGauge(
      "#gaugeOxy",
      0,
      "OXYGEN",
      "Bar",
      "#090",
      "#fff",
      0,
      8,
      false
    );
    enable_chart[0] = true;

    gaugeNitOxy = buildGauge(
      "#gaugeNitOxy",
      1,
      "NITROUS OXIDE",
      "Bar",
      "#0000A0",
      "#fff",
      0,
      8,
      false
    );
    enable_chart[1] = true;

    gaugeMedAir = buildGauge(
      "#gaugeMedAir",
      2,
      "MEDICAL AIR",
      "Bar",
      "#FF0",
      "#000",
      0,
      8,
      false
    );
    enable_chart[2] = true;

    gaugeVac = buildGauge(
      "#gaugeVac",
      3,
      "VACUUM",
      "inHg",
      "#000",
      "#fff",
      -30,
      0,
      true
    );
    enable_chart[3] = true;

    gaugeInsAir = buildGauge(
      "#gaugeInsAir",
      4,
      "INSTRUMENT AIR",
      "Bar",
      "#ced4da",
      "#000",
      0,
      8,
      false,
      "/img/blackwhite.png",
      "white"
    );
    enable_chart[4] = true;

    gaugeCarDxy = buildGauge(
      "#gaugeCarDxy",
      5,
      "CARBON DIOXIDE",
      "Bar",
      "#FF4B00",
      "#fff",
      0,
      8,
      false
    );
    enable_chart[5] = true;
  }
  init_chart();

  function render_background_chart(i) {
    var cont_warn = "#" + id_chart[i] + "_container_warn";
    $(cont_warn).removeClass();
    if (!enable_chart[i]) return;
    $(cont_warn).addClass("gauge-container");

    if (i != 3) {
      if (d_chart[i] <= bb_chart2[i]) {
        $(cont_warn).addClass("circle-yellow");
      } else if (d_chart[i] >= ba_chart[i]) {
        $(cont_warn).addClass("circle-red");
      }
    } else {
      if (d_chart[i] >= bb_chart2[i]) {
        $(cont_warn).addClass("circle-yellow");
      }
    }

    // console.log(cont_warn, d_chart[i], bb_chart2[i], ba_chart[i]);
  }

  function parse_stops(i) {
    if (i != 3) {
      if (d_chart[i] <= bb_chart1[i]) {
        // < bb, yellow
        return [
          [0.1, "#FF0"],
          [0.5, "#FF0"],
          [0.9, "#FF0"],
        ];
      }
      if (d_chart[i] >= ba_chart[i]) {
        // > ba, red
        return [
          [0.1, "#dc3545"],
          [0.5, "#dc3545"],
          [0.9, "#dc3545"],
        ];
      }
      // normal, ijo
      return [
        [0.1, "#22F300"],
        [0.5, "#22F300"],
        [0.9, "#22F300"],
      ];
    }
    // if vacuum
    if (d_chart[i] <= bb_chart2[i]) {
      // < bb, ijo
      // return [
      //   [0.1, "#FF0"],
      //   [0.5, "#FF0"],
      //   [0.9, "#FF0"],
      // ];
      return [
        [0.1, "#22F300"],
        [0.5, "#22F300"],
        [0.9, "#22F300"],
      ];
    }
    // if (Math.floor(d_chart[i]) == 0) {
    //   return [
    //     [0.1, "#FF0"],
    //     [0.5, "#FF0"],
    //     [0.9, "#FF0"],
    //   ];
    // }
    return [
      [0.1, "#FF0"],
      [0.5, "#FF0"],
      [0.9, "#FF0"],
    ];
    // return [
    //   [0.1, "#22F300"],
    //   [0.5, "#22F300"],
    //   [0.9, "#22F300"],
    // ];
  }

  initSelectDevice();

  var data_select_device = {};
  var selected_rs = null;
  var selected_device = null;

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

  function get_jenis_from_selected(id_device) {
    for (let i = 0; i < data_select_device[selected_rs].devices.length; i++) {
      if (data_select_device[selected_rs].devices[i].id == id_device) {
        return data_select_device[selected_rs].devices[i].jenis;
      }
    }
    return null;
  }

  $("#select_rumah_sakit").on("change", function () {
    $("#select_devices").empty();
    selected_rs = $(this).val();
    if (selected_rs == -1) {
      return;
    }
    process_select_device();
  });
  var reinit_chart = true;
  $("#select_devices").on("change", function () {
    selected_device = $(this).val();
    if (selected_device == -1) {
      return;
    }
    $("#btnShowModalGrafik").prop("disabled", false);
    reinit_chart = true;

    $("#printChartLog").attr(
      "href",
      "/api/web/excel.php?id=" + selected_device
    );
    if (get_jenis_from_selected(selected_device) == "master_alarm") {
      $("#footerMasterAlarm").css("display", "flex");
      console.log("master_alarm");
    } else {
      $("#footerMasterAlarm").css("display", "none");
    }
    setGaugeValueFromSelectedDevice();
    $("#container_hide_device").css("display", "block");
  });

  function initSelectDevice() {
    $.post("/api/web/", { action: "device.get_list_master_alarm_v2" })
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

  var selected_device_web = getParamValue("id");
  if (selected_device_web != null) {
    selected_device = selected_device_web;
    setGaugeValueFromSelectedDevice();
    $("#container_hide_device").css("display", "block");
    $("#printChartLog").attr(
      "href",
      "/api/web/excel.php?id=" + selected_device
    );
  }

  setInterval(() => {
    if (selected_device == null) {
      return;
    }
    setGaugeValueFromSelectedDevice();
  }, 2000);

  function setGaugeValueFromSelectedDevice() {
    // gaugeOxy = null;
    // gaugeNitOxy = null;
    // gaugeMedAir = null;
    // gaugeVac = null;
    // gaugeInsAir = null;
    // gaugeCarDxy = null;

    // // Clear interval
    // for (let index = 0; index < 6; index++) {
    //   clearInterval(intv_chart[index]);
    // }

    $.post("/api/web/", {
      action: "device.get_status_master_alarm",
      devices_id: selected_device,
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          d_chart[0] = data["data"]["value"]["oxy"];
          d_chart[1] = data["data"]["value"]["nit_oxi"];
          d_chart[2] = data["data"]["value"]["med_air"];
          d_chart[3] = data["data"]["value"]["vac"];
          d_chart[4] = data["data"]["value"]["ins_air"];
          d_chart[5] = data["data"]["value"]["cb_dio"];
          if (reinit_chart) {
            reinit_chart = false;
            console.log("set visible gauge");

            // gaugeOxy = null;
            // gaugeNitOxy = null;
            // gaugeMedAir = null;
            // gaugeVac = null;
            // gaugeInsAir = null;
            // gaugeCarDxy = null;

            // Clear interval
            // for (let index = 0; index < 6; index++) {
            //   clearInterval(intv_chart[index]);
            // }

            // Set visible gauge
            if (data["data"]["limit"]["enable_oxy"]) {
              d_chart[0] = data["data"]["value"]["oxy"];
              //   update_val_gauge(gaugeOxy, d_chart[0]);
              //   gaugeOxy = buildGauge(
              //     "#gaugeOxy",
              //     0,
              //     "OXYGEN",
              //     "Bar",
              //     "#090",
              //     "#fff",
              //     0,
              //     8,
              //     false
              //   );
              //   gaugeOxy.series[0].points[0].update(d_chart[0]);
              enable_chart[0] = true;
              chartMix.data.datasets[0].hidden = false;
            } else {
              enable_chart[0] = false;
              //   chartMix.data.datasets[0].hidden = true;
              //   $("#gaugeOxy_cont_gauge").css("display", "none");
              d_chart[0] = null;
            }
            if (data["data"]["limit"]["enable_nit_oxi"]) {
              d_chart[1] = data["data"]["value"]["nit_oxi"];
              //   update_val_gauge(gaugeNitOxy, d_chart[1]);
              //   gaugeNitOxy = buildGauge(
              //     "#gaugeNitOxy",
              //     1,
              //     "NITROUS OXIDE",
              //     "Bar",
              //     "#0000A0",
              //     "#fff",
              //     0,
              //     8,
              //     false
              //   );
              //   gaugeNitOxy.series[0].points[0].update(d_chart[1]);
              enable_chart[1] = true;
              chartMix.data.datasets[1].hidden = false;
            } else {
              enable_chart[1] = false;
              //   chartMix.data.datasets[1].hidden = true;
              //   $("#gaugeNitOxy_cont_gauge").css("display", "none");

              d_chart[1] = null;
            }
            if (data["data"]["limit"]["enable_med_air"]) {
              d_chart[2] = data["data"]["value"]["med_air"];
              //   update_val_gauge(gaugeMedAir, d_chart[2]);
              //   gaugeMedAir = buildGauge(
              //     "#gaugeMedAir",
              //     2,
              //     "MEDICAL AIR",
              //     "Bar",
              //     "#FF0",
              //     "#000",
              //     0,
              //     8,
              //     false
              //   );
              //   gaugeMedAir.series[0].points[0].update(d_chart[2]);
              enable_chart[2] = true;
              chartMix.data.datasets[2].hidden = false;
            } else {
              enable_chart[2] = false;
              //   chartMix.data.datasets[2].hidden = true;
              //   $("#gaugeMedAir_cont_gauge").css("display", "none");
              d_chart[2] = null;
            }
            if (data["data"]["limit"]["enable_vac"]) {
              d_chart[3] = data["data"]["value"]["vac"];
              //   update_val_gauge(gaugeVac, d_chart[3]);
              //   gaugeVac = buildGauge(
              //     "#gaugeVac",
              //     3,
              //     "VACUUM",
              //     "inHg",
              //     "#000",
              //     "#fff",
              //     -30,
              //     0,
              //     true
              //   );
              //   gaugeVac.series[0].points[0].update(d_chart[3]);
              enable_chart[3] = true;
              chartVac.data.datasets[0].hidden = false;
            } else {
              enable_chart[3] = false;
              //   chartVac.data.datasets[0].hidden = true;
              //   $("#gaugeVac_cont_gauge").css("display", "none");
              d_chart[3] = null;
            }
            if (data["data"]["limit"]["enable_ins_air"]) {
              d_chart[4] = data["data"]["value"]["ins_air"];
              //   update_val_gauge(gaugeInsAir, d_chart[4]);
              //   gaugeInsAir = buildGauge(
              //     "#gaugeInsAir",
              //     4,
              //     "INSTRUMENT AIR",
              //     "Bar",
              //     "#ced4da",
              //     "#FFFEFE",
              //     0,
              //     8,
              //     false,
              //     "/img/blackwhite.png",
              //     "black"
              //   );
              //   gaugeInsAir.series[0].points[0].update(d_chart[4]);
              enable_chart[4] = true;
              chartMix.data.datasets[3].hidden = false;
            } else {
              enable_chart[4] = false;
              //   chartMix.data.datasets[3].hidden = true;
              //   $("#gaugeInsAir_cont_gauge").css("display", "none");
              d_chart[4] = null;
            }
            if (data["data"]["limit"]["enable_cb_dio"]) {
              d_chart[5] = data["data"]["value"]["cb_dio"];
              //   update_val_gauge(gaugeCarDxy, d_chart[5]);
              //   gaugeCarDxy = buildGauge(
              //     "#gaugeCarDxy",
              //     5,
              //     "CARBON DIOXIDE",
              //     "Bar",
              //     "#FF4B00",
              //     "#fff",
              //     0,
              //     8,
              //     false
              //   );
              //   gaugeCarDxy.series[0].points[0].update(d_chart[5]);
              enable_chart[5] = true;
              chartMix.data.datasets[4].hidden = false;
            } else {
              enable_chart[5] = false;
              //   chartMix.data.datasets[4].hidden = true;
              //   $("#gaugeCarDxy_cont_gauge").css("display", "none");
              d_chart[5] = null;
            }
          }

          setStatusOnline(data["data"]["value"]["online"]);
          $("#headerTitle").html(`${data["data"]["info"]} Master Alarm`);
          //   d_chart[0] = data["data"]["value"]["oxy"];
          //   d_chart[1] = data["data"]["value"]["nit_oxi"];
          //   d_chart[2] = data["data"]["value"]["med_air"];
          //   d_chart[3] = data["data"]["value"]["vac"];
          //   d_chart[4] = data["data"]["value"]["ins_air"];
          //   d_chart[5] = data["data"]["value"]["cb_dio"];

          bb_chart2[0] = data["data"]["limit"]["oxy_vl_l"];
          bb_chart2[1] = data["data"]["limit"]["nit_oxi_vl_l"];
          bb_chart2[2] = data["data"]["limit"]["med_air_vl_l"];
          bb_chart2[3] = data["data"]["limit"]["vac_vl_n"];
          bb_chart2[4] = data["data"]["limit"]["ins_air_vl_l"];
          bb_chart2[5] = data["data"]["limit"]["cb_dio_vl_l"];

          bb_chart1[0] = data["data"]["limit"]["oxy_l_n"];
          bb_chart1[1] = data["data"]["limit"]["nit_oxi_l_n"];
          bb_chart1[2] = data["data"]["limit"]["med_air_l_n"];
          //   bb_chart1[3] = data["data"]["limit"]["vac_vl_n"];
          bb_chart1[4] = data["data"]["limit"]["ins_air_l_n"];
          bb_chart1[5] = data["data"]["limit"]["cb_dio_l_n"];

          ba_chart[0] = data["data"]["limit"]["oxy_n_h"];
          ba_chart[1] = data["data"]["limit"]["nit_oxi_n_h"];
          ba_chart[2] = data["data"]["limit"]["med_air_n_h"];
          // ba_chart[3] = data["data"]["limit"]["vac_vl_n"];
          ba_chart[4] = data["data"]["limit"]["ins_air_n_h"];
          ba_chart[5] = data["data"]["limit"]["cb_dio_n_h"];

          var beep_sound_level = 0;
          //   console.log(d_chart[1], bb_chart2[1], ba_chart[1]);
          for (let i = 0; i < 6; i++) {
            render_background_chart(i);
            if (!enable_chart[i]) {
              continue;
            }

            if (i != 3) {
              if (d_chart[i] <= bb_chart2[i]) {
                if (beep_sound_level < 2) beep_sound_level = 1;
              } else if (d_chart[i] >= ba_chart[i]) {
                beep_sound_level = 2;
              }
            } else {
              if (d_chart[i] >= bb_chart2[i]) {
                if (beep_sound_level < 2) beep_sound_level = 1;
              }
            }
          }
          if (beep_sound_level > 0) {
            if (audioplayer.paused) {
              if (beep_sound_level == 1) {
                $("#audio_beep").attr("src", "/sound/warning.mp3");
              } else if (beep_sound_level == 2) {
                $("#audio_beep").attr("src", "/sound/emergency.mp3");
              }
              audioplayer.play();
              console.log("play", beep_sound_level);
            }
          } else {
            audioplayer.pause();
          }

          if (data["data"]["value"]["oxy_man_empty"]) {
            $("#btnToggleOxy").attr("src", "/img/device_toggle_empty.svg");
          } else {
            $("#btnToggleOxy").attr("src", "/img/device_toggle_normal.svg");
          }
          if (data["data"]["value"]["nit_oxi_man_empty"]) {
            $("#btnToggleNitOxiM").attr("src", "/img/device_toggle_empty.svg");
          } else {
            $("#btnToggleNitOxiM").attr("src", "/img/device_toggle_normal.svg");
          }
          if (data["data"]["value"]["cb_dio_man_empty"]) {
            $("#btnToggleCbDioM").attr("src", "/img/device_toggle_empty.svg");
          } else {
            $("#btnToggleCbDioM").attr("src", "/img/device_toggle_normal.svg");
          }
        }
      })
      .fail(failReqHandler);
  }

  function setStatusOnline(online) {
    if (online) {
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

  ///////////////////////////////////// Chart

  var chartMix = new Chart(document.getElementById("chartMix"), {
    type: "line",
    data: {
      labels: [],
      datasets: [
        {
          label: "Oxygen",
          data: [],
          hidden: true,
        },
        {
          label: "Nitrous Oxide",
          data: [],
          hidden: true,
        },
        {
          label: "Medical Air",
          data: [],
          hidden: true,
        },
        {
          label: "Instrument Air",
          data: [],
          hidden: true,
        },
        {
          label: "Carbon Dioxide",
          data: [],
          hidden: true,
        },
      ],
    },
    options: {
      scales: {
        y: {
          title: {
            display: true,
            text: "Bar",
          },
        },
      },
    },
  });

  var chartVac = new Chart(document.getElementById("chartVac"), {
    type: "line",
    data: {
      labels: [],
      datasets: [
        {
          label: "Vac",
          data: [],
          hidden: true,
        },
      ],
    },
    options: {
      scales: {
        x: {
          title: {
            display: true,
            text: "Time",
          },
        },
        y: {
          title: {
            display: true,
            text: "inHg",
          },
        },
      },
    },
  });

  function initChart1DayLog() {
    $.post("/api/web/", {
      action: "device.get_last_24_hour_log",
      id: selected_device,
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          $("#showHideChartText").css("display", "none");
          $("#showHideChart").css("display", "block");

          var created = [];
          var oxy = [];
          var nit_oxi = [];
          var med_air = [];
          var ins_air = [];
          var cb_dio = [];
          var vac = [];

          if (Array.isArray(data["data"])) {
            data["data"].forEach((e) => {
              created.push(e["created"]);
              oxy.push(e["oxy"]);
              nit_oxi.push(e["nit_oxi"]);
              med_air.push(e["med_air"]);
              ins_air.push(e["ins_air"]);
              cb_dio.push(e["cb_dio"]);
              vac.push(e["vac"]);
            });
          } else {
            created.push(data["data"]["created"]);
            oxy.push(data["data"]["oxy"]);
            nit_oxi.push(data["data"]["nit_oxi"]);
            med_air.push(data["data"]["med_air"]);
            ins_air.push(data["data"]["ins_air"]);
            cb_dio.push(data["data"]["cb_dio"]);
            vac.push(data["data"]["vac"]);
          }

          chartMix.data.labels = created;
          chartVac.data.labels = created;

          chartMix.data.datasets[0].data = oxy;
          chartMix.data.datasets[1].data = nit_oxi;
          chartMix.data.datasets[2].data = med_air;
          chartMix.data.datasets[3].data = ins_air;
          chartMix.data.datasets[4].data = cb_dio;
          chartVac.data.datasets[0].data = vac;
        } else if (data["msg"] == "empty") {
          $("#showHideChartText").css("display", "block");
          $("#showHideChart").css("display", "none");
        }
      })
      .fail(failReqHandler);
  }

  $("#btnShowModalGrafik").on("click", initChart1DayLog);

  $("#printChartLog").attr("href", "/api/web/excel.php?id=" + selected_device);
  function setStatusOnline(online) {
    if (online) {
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
});
