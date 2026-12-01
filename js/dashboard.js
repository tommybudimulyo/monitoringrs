$(function () {
  var map = L.map("mapIndonesia").setView([-2.2573558, 115.2134173], 5);
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution:
      '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(map);

  function buildPopMarkDom(data_rs) {
    console.log(data_rs);
    var device_is_not_exist = data_rs["device"] == null;
    var ret = `<div class="overlay-status">`;
    ret += `<div class="fw-medium">${data_rs["nama_rs"]}</div>`;
    ret += `<div class="fw-normal">${data_rs["alamat_rs"]}</div>`;
    ret += `<table class="table table-bordered mb-1" ${
      device_is_not_exist ? "hidden" : ""
    }>`;
    ret += `<thead>`;
    ret += `<tr>`;
    ret += `<th>SN</th>`;
    ret += `<th>Jenis</th>`;
    ret += `<th>Updated</th>`;
    ret += `</tr>`;
    ret += `</thead>`;
    ret += `<tbody>`;
    $.each(data_rs["device"], function (i, e) {
      ret += `<tr>`;
      ret += `<td>${e["serial_number"]}</td>`;
      ret += `<td>${jenis_device_to_full_name_device(e["jenis"])}</td>`;
      ret += `<td>${e["updated"]}</td>`;
      ret += `</tr>`;
    });
    ret += `</tbody>`;
    ret += `</table>`;
    $.each(data_rs["device"], function (i, e) {
      if (e["jenis"] == "master_alarm" || e["jenis"] == "area_alarm") {
        var m_updated,
          m_oxy,
          m_nit_oxi,
          m_med_air,
          m_vac,
          m_ins_air,
          m_cb_dio,
          m_sn;

        m_sn = e["serial_number"];
        m_updated = e["data"]["updated"] || "Belum pernah update";
        m_oxy = e["data"]["oxy"] || "Kosong";
        m_nit_oxi = e["data"]["nit_oxi"] || "Kosong";
        m_med_air = e["data"]["med_air"] || "Kosong";
        m_vac = e["data"]["vac"] || "Kosong";
        m_ins_air = e["data"]["ins_air"] || "Kosong";
        m_cb_dio = e["data"]["cb_dio"] || "Kosong";

        ret += `<table class="table table-bordered mb-1">`;
        ret += `<tbody>`;
        ret += `<tr>`;
        ret += `<th colspan="2">${jenis_device_to_full_name_device(
          e["jenis"]
        )} ${m_sn}</th>`;
        ret += `</tr>`;
        ret += `<tr>`;
        ret += `<td>Updated</td>`;
        ret += `<td>${m_updated}</td>`;
        ret += `</tr>`;
        if (e["data"]["enable_oxy"] == 1) {
          ret += `<tr>`;
          ret += `<td>Oxygen</td>`;
          ret += `<td>${m_oxy}</td>`;
          ret += `</tr>`;
        }
        if (e["data"]["enable_nit_oxi"] == 1) {
          ret += `<tr>`;
          ret += `<td>Nitrous Oxide</td>`;
          ret += `<td>${m_nit_oxi}</td>`;
          ret += `</tr>`;
        }
        if (e["data"]["enable_med_air"] == 1) {
          ret += `<tr>`;
          ret += `<td>Medical Air</td>`;
          ret += `<td>${m_med_air}</td>`;
          ret += `</tr>`;
        }
        if (e["data"]["enable_vac"] == 1) {
          ret += `<tr>`;
          ret += `<td>Vacuum</td>`;
          ret += `<td>${m_vac}</td>`;
          ret += `</tr>`;
        }
        if (e["data"]["enable_ins_air"] == 1) {
          ret += `<tr>`;
          ret += `<td>Instrument AIr</td>`;
          ret += `<td>${m_ins_air}</td>`;
          ret += `</tr>`;
        }
        if (e["data"]["enable_cb_dio"] == 1) {
          ret += `<tr>`;
          ret += `<td>Carbon Dioxide</td>`;
          ret += `<td>${m_cb_dio}</td>`;
          ret += `</tr>`;
        }
        ret += `</tbody>`;
        ret += `</table>`;
      }
    });
    ret += `</div>`;
    return ret;
  }

  function refreshStatusCard() {
    $.post("/api/web/", {
      action: "dashboard.get_status_card",
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          $("#val_total_rs").html(data["data"]["total_rs"]);
          $("#val_online_device").html(data["data"]["online_device"]);
          $("#val_offline_device").html(data["data"]["offline_device"]);
          $("#val_total_device").html(data["data"]["total_device"]);
        }
      })
      .fail(failReqHandler);
  }

  function refreshMapPoint() {
    $.post("/api/web/", {
      action: "dashboard.get_list_device",
    })
      .done(function (data) {
        if (data["msg"] == "success") {
          console.log(data);
          $.each(data["data"], function (i, v) {
            L.marker([v["latitude"], v["longitude"]])
              .bindPopup(buildPopMarkDom(v))
              .addTo(map);
          });
        }
      })
      .fail(failReqHandler);
  }

  refreshStatusCard();
  refreshMapPoint();
});
