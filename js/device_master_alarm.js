$(function() {
  function calibrateHeight() {
    $("#txtOxMan").height($("#txtCaDioMan").height());
    $("#txtNitOxMan").height($("#txtCaDioMan").height());
  }
  calibrateHeight();
  $(window).on("resize", calibrateHeight);
  var selectedDeviceId = getParamValue("id");
  const autocolors = window["chartjs-plugin-autocolors"];
  Chart.register(autocolors);
  var d_chart = [0, 0, 0, 0, 0, 0];
  var bb_chart = [3.5, 3.5, 3.5, -30, 3.5, 3.5];
  var ba_chart = [6, 6, 6, 0, 6, 6];
  // var stops1_chart = [0.1, 0.1, 0.1, 0.1, 0.1, 0.1];
  // var stops2_chart = [0.5, 0.5, 0.5, 0.5, 0.5, 0.5];
  // var stops3_chart = [0.9, 0.9, 0.9, 0.9, 0.9, 0.9];
  var is_playing_audio = false;
  // level 0 is mute, 1 is warning, 2 is emergency
  // var beep_sound_level = 0;

  var chartMix = new Chart(document.getElementById("chartMix"), {
    type: "line",
    data: {
      labels: [],
      datasets: [
        {
          label: "Oxygen",
          data: []
        },
        {
          label: "Nitrous Oxide",
          data: []
        },
        {
          label: "Medical Air",
          data: []
        },
        {
          label: "Instrument Air",
          data: []
        },
        {
          label: "Carbon Dioxide",
          data: []
        }
      ]
    },
    options: {
      scales: {
        // x: {
        //   type: "time",
        //   title: {
        //     display: true,
        //     text: "Time"
        //   }
        //   //   time: {
        //   //     unit: "hour"
        //   //   }
        // },
        y: {
          title: {
            display: true,
            text: "Bar"
          }
        }
      }
    }
  });

  var chartVac = new Chart(document.getElementById("chartVac"), {
    type: "line",
    data: {
      labels: [],
      datasets: [
        {
          label: "Vac",
          data: []
        }
      ]
    },
    options: {
      scales: {
        x: {
          // type: "time",
          title: {
            display: true,
            text: "Time"
          }
          //   time: {
          //     unit: "hour"
          //   }
        },
        y: {
          title: {
            display: true,
            text: "inHg"
          }
        }
      }
    }
  });

  // var gaugeOxygen = new RadialGauge({
  //   renderTo: "gaugeOxy",
  //   title: "Oxygen",
  //   colorTitle: "#009900",
  //   width: 250,
  //   height: 250,
  //   units: "Bar",
  //   minValue: 0,
  //   maxValue: 8,
  //   majorTicks: ["0", "1", "2", "3", "4", "5", "6", "7", "8"],
  //   minorTicks: 2,
  //   strokeTicks: true,
  //   highlights: [
  //     {
  //       from: 6,
  //       to: 8,
  //       color: "rgba(200, 50, 50, .75)"
  //     }
  //   ],
  //   colorPlate: "#fff",
  //   borderShadowWidth: 0,
  //   borders: false,
  //   needleType: "arrow",
  //   needleWidth: 2,
  //   needleCircleSize: 7,
  //   needleCircleOuter: true,
  //   needleCircleInner: false,
  //   animationDuration: 1500,
  //   animationRule: "linear"
  // }).draw();

  // var gaugeNitOxy = new RadialGauge({
  //   renderTo: "gaugeNitOxy",
  //   title: "Nitrous Oxide",
  //   colorTitle: "#0000A0",
  //   width: 250,
  //   height: 250,
  //   units: "Bar",
  //   minValue: 0,
  //   maxValue: 8,
  //   majorTicks: ["0", "1", "2", "3", "4", "5", "6", "7", "8"],
  //   minorTicks: 2,
  //   strokeTicks: true,
  //   highlights: [
  //     {
  //       from: 6,
  //       to: 8,
  //       color: "rgba(200, 50, 50, .75)"
  //     }
  //   ],
  //   colorPlate: "#fff",
  //   borderShadowWidth: 0,
  //   borders: false,
  //   needleType: "arrow",
  //   needleWidth: 2,
  //   needleCircleSize: 7,
  //   needleCircleOuter: true,
  //   needleCircleInner: false,
  //   animationDuration: 1500,
  //   animationRule: "linear"
  // }).draw();

  // var gaugeMedAir = new RadialGauge({
  //   renderTo: "gaugeMedAir",
  //   title: "Medical Air",
  //   colorTitle: "#ffc107",
  //   width: 250,
  //   height: 250,
  //   units: "Bar",
  //   minValue: 0,
  //   maxValue: 8,
  //   majorTicks: ["0", "1", "2", "3", "4", "5", "6", "7", "8"],
  //   minorTicks: 2,
  //   strokeTicks: true,
  //   highlights: [
  //     {
  //       from: 6,
  //       to: 8,
  //       color: "rgba(200, 50, 50, .75)"
  //     }
  //   ],
  //   colorPlate: "#fff",
  //   borderShadowWidth: 0,
  //   borders: false,
  //   needleType: "arrow",
  //   needleWidth: 2,
  //   needleCircleSize: 7,
  //   needleCircleOuter: true,
  //   needleCircleInner: false,
  //   animationDuration: 1500,
  //   animationRule: "linear"
  // }).draw();

  // var gaugeVac = new RadialGauge({
  //   renderTo: "gaugeVac",
  //   title: "Vacuum",
  //   colorTitle: "#000",
  //   width: 250,
  //   height: 250,
  //   units: "Bar",
  //   minValue: -35,
  //   maxValue: 0,
  //   majorTicks: ["-35", "-25", "-20", "-15", "-10", "-5", "0"],
  //   minorTicks: 2,
  //   strokeTicks: true,
  //   highlights: [
  //     {
  //       from: -5,
  //       to: 0,
  //       color: "rgba(200, 50, 50, .75)"
  //     }
  //   ],
  //   colorPlate: "#fff",
  //   borderShadowWidth: 0,
  //   borders: false,
  //   needleType: "arrow",
  //   needleWidth: 2,
  //   needleCircleSize: 7,
  //   needleCircleOuter: true,
  //   needleCircleInner: false,
  //   animationDuration: 1500,
  //   animationRule: "linear"
  // }).draw();

  // var gaugeInsAir = new RadialGauge({
  //   renderTo: "gaugeInsAir",
  //   title: "Instrument Air",
  //   colorTitle: "#adb5bd",
  //   width: 250,
  //   height: 250,
  //   units: "Bar",
  //   minValue: 0,
  //   maxValue: 8,
  //   majorTicks: ["0", "1", "2", "3", "4", "5", "6", "7", "8"],
  //   minorTicks: 2,
  //   strokeTicks: true,
  //   highlights: [
  //     {
  //       from: 6,
  //       to: 8,
  //       color: "rgba(200, 50, 50, .75)"
  //     }
  //   ],
  //   colorPlate: "#fff",
  //   borderShadowWidth: 0,
  //   borders: false,
  //   needleType: "arrow",
  //   needleWidth: 2,
  //   needleCircleSize: 7,
  //   needleCircleOuter: true,
  //   needleCircleInner: false,
  //   animationDuration: 1500,
  //   animationRule: "linear"
  // }).draw();

  // var gaugeCarDxy = new RadialGauge({
  //   renderTo: "gaugeCarDxy",
  //   title: "Carbon Dioxide",
  //   colorTitle: "#FF4B00",
  //   width: 250,
  //   height: 250,
  //   units: "Bar",
  //   minValue: 0,
  //   maxValue: 8,
  //   majorTicks: ["0", "1", "2", "3", "4", "5", "6", "7", "8"],
  //   minorTicks: 2,
  //   strokeTicks: true,
  //   highlights: [
  //     {
  //       from: 6,
  //       to: 8,
  //       color: "rgba(200, 50, 50, .75)"
  //     }
  //   ],
  //   colorPlate: "#fff",
  //   borderShadowWidth: 0,
  //   borders: false,
  //   needleType: "arrow",
  //   needleWidth: 2,
  //   needleCircleSize: 7,
  //   needleCircleOuter: true,
  //   needleCircleInner: false,
  //   animationDuration: 1500,
  //   animationRule: "linear"
  // }).draw();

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
    title_stroke = null
  ) {
    return $(target).highcharts(
      {
        chart: {
          type: "solidgauge",
          backgroundColor: null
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
            shape: "arc"
          }
        },
        tooltip: {
          enabled: false
        },
        yAxis: {
          min: min_val,
          max: max_val,
          title: null,
          endOnTick: false,
          // reverse: reverse,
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
              fontWeight: "bold"
            }
          }
        },
        credits: {
          enabled: false
        },
        exporting: {
          enabled: false
        },
        plotOptions: {
          solidgauge: {
            dataLabels: {
              enabled: false
            },
            linecap: "round",
            stickyTracking: false,
            rounded: true
          }
        },
        series: [
          {
            // name: "Nitrous",
            data: [0],
            threshold: reverse ? 0 : undefined,
            tooltip: {
              valueSuffix: " Bar"
            },
            innerRadius: "70%",
            dataLabels: {
              enabled: true,
              useHTML: true,
              align: "center",
              verticalAlign: "middle",
              borderWidth: 0,
              formatter: function() {
                return '<div style="text-align:center">' + this.y + "</div>";
              },
              style: {
                fontFamily: "Roboto",
                fontWeight: "bold",
                fontSize: "50px",
                textShadow: "0",
                color: "#000"
              }
            }
          }
        ]
      },
      function(chart) {
        chart.renderer
          .html(
            `<div style="width: 300px;"><div class="text-center mx-auto py-1" style="width: 240px; border-radius: 5px; border: 3px solid #000; background: ${bg_title}; color: ${color_title};${bg_img_title !=
            null
              ? `background-image: url(${bg_img_title});background-repeat: repeat;`
              : ""}${title_stroke != null
              ? `-webkit-text-stroke-width: 1px;-webkit-text-stroke-color: ${title_stroke};`
              : ""}">${title}</div></div>`,
            0,
            235
          )
          .css({
            fontSize: "25px",
            fontFamily: "Roboto",
            fontStyle: "normal",
            fontWeight: 400
          })
          .add();
        chart.renderer
          .text(unit, 220, 205)
          .css({
            fontWeight: "bold",
            fontSize: "14px"
          })
          .add();
        setInterval(function() {
          chart.update({
            series: [{ data: [d_chart[data_target]] }],
            yAxis: {
              stops: parse_stops(data_target),
              tickInterval: data_target != 3 ? 1 : 5
            }
          });
        }, 1000);
      }
    );
  }

  function parse_stops(data_target) {
    if (data_target != 3) {
      if (d_chart[data_target] <= bb_chart[data_target]) {
        return [[0.1, "#FF0"], [0.5, "#FF0"], [0.9, "#FF0"]];
      }
      if (d_chart[data_target] >= ba_chart[data_target]) {
        return [[0.1, "#dc3545"], [0.5, "#dc3545"], [0.9, "#dc3545"]];
      }
      return [[0.1, "#22F300"], [0.5, "#22F300"], [0.9, "#22F300"]];
    }
    if (d_chart[data_target] <= bb_chart[data_target]) {
      return [[0.1, "#22F300"], [0.5, "#22F300"], [0.9, "#22F300"]];
    }
    if (Math.floor(d_chart[data_target]) == 0) {
      return [[0.1, "#FF0"], [0.5, "#FF0"], [0.9, "#FF0"]];
    }
    return [[0.1, "#22F300"], [0.5, "#22F300"], [0.9, "#22F300"]];
  }

  var gaugeOxy = buildGauge(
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
  var gaugeNitOxy = buildGauge(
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
  var gaugeMedAir = buildGauge(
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
  var gaugeVac = buildGauge(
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

  var gaugeInsAir = buildGauge(
    "#gaugeInsAir",
    4,
    "INSTRUMENT AIR",
    "Bar",
    "#ced4da",
    "#FFFEFE",
    0,
    8,
    false,
    "/img/blackwhite.png",
    "black"
  );
  var gaugeCarDxy = buildGauge(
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

  function initSelectDevice() {
    $.post("/api/web/", { action: "device.get_list_master_alarm" })
      .done(function(data) {
        if (data["msg"] == "success") {
          $("#selectDevice").empty();
          if (Array.isArray(data["data"])) {
            var first = true;
            $.each(data["data"], function(i, v) {
              if (first && selectedDeviceId == null) {
                selectedDeviceId = v["id"];
              }
              $("#selectDevice").append(
                selectOptionBuilder(
                  v["id"],
                  `${v["serial_number"]} ${v["nama_rs"]}`,
                  selectedDeviceId == null ? first : v["id"] == selectedDeviceId
                )
              );
              first = false;
            });
          } else {
            selectedDeviceId = data["data"]["id"];
            $("#selectDevice").append(
              selectOptionBuilder(
                data["data"]["id"],
                `${data["data"]["serial_number"]} ${data["data"]["nama_rs"]}`,
                true
              )
            );
          }
          setGaugeValueFromSelectedDevice();
          initChart1DayLog();
        }
      })
      .fail(failReqHandler);
  }

  $("#selectDevice").on("change", function() {
    var value = $(this).val();
    window.location.href = "/device/master_alarm.php?id=" + value;
  });

  function setGaugeValueFromSelectedDevice() {
    $.post("/api/web/", {
      action: "device.get_status_master_alarm",
      devices_id: selectedDeviceId
    })
      .done(function(data) {
        if (data["msg"] == "success") {
          setStatusOnline(data["data"]["value"]["online"]);
          $("#headerTitle").html(`${data["data"]["info"]} Master Alarm`);
          d_chart[0] = data["data"]["value"]["oxy"];
          d_chart[1] = data["data"]["value"]["nit_oxi"];
          d_chart[2] = data["data"]["value"]["med_air"];
          d_chart[3] = data["data"]["value"]["vac"];
          d_chart[4] = data["data"]["value"]["ins_air"];
          d_chart[5] = data["data"]["value"]["cb_dio"];
          bb_chart[0] = data["data"]["limit"]["oxy_vl_l"];
          bb_chart[1] = data["data"]["limit"]["nit_oxi_vl_l"];
          bb_chart[2] = data["data"]["limit"]["med_air_vl_l"];
          bb_chart[3] = data["data"]["limit"]["vac_vl_n"];
          bb_chart[4] = data["data"]["limit"]["ins_air_vl_l"];
          bb_chart[5] = data["data"]["limit"]["cb_dio_vl_l"];

          ba_chart[0] = data["data"]["limit"]["oxy_n_h"];
          ba_chart[1] = data["data"]["limit"]["nit_oxi_n_h"];
          ba_chart[2] = data["data"]["limit"]["med_air_n_h"];
          // ba_chart[3] = data["data"]["limit"]["vac_vl_n"];
          ba_chart[4] = data["data"]["limit"]["ins_air_n_h"];
          ba_chart[5] = data["data"]["limit"]["cb_dio_n_h"];

          var beep_sound_level = 0;
          for (let i = 0; i < 6; i++) {
            if (i != 3) {
              // stops1_chart[i] = Math.abs(bb_chart[i] / 8);
              // stops3_chart[i] = Math.abs(ba_chart[i] / 8);
              if (d_chart[i] <= bb_chart[i]) {
                if (beep_sound_level < 2) beep_sound_level = 1;
              } else if (d_chart[i] >= ba_chart[i]) {
                beep_sound_level = 2;
              }
            } else {
              // stops1_chart[i] = 1 - Math.abs(bb_chart[i] / 30);
              if (d_chart[i] < bb_chart[i]) {
                if (beep_sound_level < 2) beep_sound_level = 1;
              }
            }
          }
          console.log("beep_sound_level", beep_sound_level);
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

          // console.log(stops1_chart);
          // console.log(stops3_chart);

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

  function initChart1DayLog() {
    $.post("/api/web/", {
      action: "device.get_last_24_hour_log",
      id: selectedDeviceId
    })
      .done(function(data) {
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
            data["data"].forEach(e => {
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
          // chartMix.data.labels = [];
          // chartVac.data.labels = [];
          // chartMix.data.datasets[0].data = [];
          // chartMix.data.datasets[1].data = [];
          // chartMix.data.datasets[2].data = [];
          // chartMix.data.datasets[3].data = [];
          // chartMix.data.datasets[4].data = [];
          // chartVac.data.datasets[0].data = [];
        }
      })
      .fail(failReqHandler);
  }

  $("#btnShowModalGrafik").on("click", initChart1DayLog);

  // setInterval(() => {
  //   gaugeOxygen.value = getRandomValue(0, 8);
  //   gaugeNitOxy.value = getRandomValue(0, 8);
  //   gaugeMedAir.value = getRandomValue(0, 8);
  //   gaugeVac.value = getRandomValue(-35, 0);
  //   gaugeInsAir.value = getRandomValue(0, 8);
  //   gaugeCarDxy.value = getRandomValue(0, 8);
  // }, 3000);z

  // setGaugeValueFromSelectedDevice();
  initSelectDevice();
  // initChart1DayLog();

  setInterval(setGaugeValueFromSelectedDevice, 5000);

  // $("#printChartLog").on("click", function() {
  //   $("#chartContainer").printThis({
  //     importCSS: true,
  //     importStyle: true,
  //     canvas: true,
  //     removeScripts: false
  //   });
  // });
  selectedDeviceId;
  $("#printChartLog").attr("href", "/api/web/excel.php?id=" + selectedDeviceId);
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
