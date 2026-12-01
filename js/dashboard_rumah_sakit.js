// var listerner_request = {};
var warning_level = 0;

function add_id(id, data) {
  //   if (listerner_request[id] == undefined) {
  //     listerner_request[id] = [];
  //   }
  //   for (let i = 0; i < listerner_request[id].length; i++) {
  //     if (listerner_request[id][i] == data) {
  //       return;
  //     }
  //   }
  //   listerner_request[id].push(data);
}

function create_card_oxy(id, value, vl_l, l_n, n_h) {
  add_id(id, "oxy");
  var warning = "";
  if (value != null) {
    if (value >= n_h) {
      warning = "blink-danger";
      warning_level = 2;
    } else if (value <= vl_l) {
      warning = "blink-warning";
      if (warning_level < 1) warning_level = 1;
    }
  } else {
    value = 0;
  }
  return `<div class="col-6 ${warning}"><div class="card-parameter card-oxygen">
    <div class="card-parameter-title mb-2">OXYGEN</div>
    <div class="card-parameter-value mb-1" id="${id}_oxy">${value}</div>
    <div class="card-parameter-satuan">Bar</div>
    </div></div>`;
}

function create_card_nit_oxi(id, value, vl_l, l_n, n_h) {
  add_id(id, "nit_oxi");
  var warning = "";
  if (value != null) {
    if (value >= n_h) {
      warning = "blink-danger";
      warning_level = 2;
    } else if (value <= vl_l) {
      warning = "blink-warning";
      if (warning_level < 1) warning_level = 1;
    }
  } else {
    value = 0;
  }
  return `<div class="col-6 ${warning}"><div class="card-parameter card-nitrous-oxyde">
    <div class="card-parameter-title mb-2">NITROUS OXIDE</div>
    <div class="card-parameter-value mb-1" id="${id}_nit_oxi">${value}</div>
    <div class="card-parameter-satuan">Bar</div>
    </div></div>`;
}

function create_card_med_air(id, value, vl_l, l_n, n_h, no_warning = false) {
  add_id(id, "med_air");
  var warning = "";
  if (!no_warning) {
    if (value != null) {
      if (value >= n_h) {
        warning = "blink-danger";
        warning_level = 2;
      } else if (value <= vl_l) {
        warning = "blink-warning";
        if (warning_level < 1) warning_level = 1;
      }
    } else {
      value = 0;
    }
  }
  return `<div class="col-6 ${warning}"><div class="card-parameter card-medical-air">
    <div class="card-parameter-title mb-2">MEDICAL AIR</div>
    <div class="card-parameter-value mb-1" id="${id}_med_air">${value}</div>
    <div class="card-parameter-satuan">Bar</div>
    </div></div>`;
}

function create_card_med_air_engine(
  id,
  value,
  vl_l,
  l_n,
  n_h,
  no_warning = false
) {
  add_id(id, "med_air");
  var warning = "";
  if (!no_warning) {
    if (value != null) {
      if (value >= n_h) {
        warning = "blink-danger";
        warning_level = 2;
      } else if (value <= vl_l) {
        warning = "blink-warning";
        if (warning_level < 1) warning_level = 1;
      }
    } else {
      value = 0;
    }
  }
  return `<div class="col-6 ${warning}"><div class="card-parameter">
    <div class="card-parameter-title mb-2">PRESSURE</div>
    <div class="card-parameter-value mb-1" id="${id}_med_air">${value}</div>
    <div class="card-parameter-satuan">Bar</div>
    </div></div>`;
}

function create_card_vac(id, value, vl_n, no_warning = false) {
  add_id(id, "vac");
  var warning = "";
  //   if (value != null) {
  if (!no_warning) {
    if (value >= vl_n) {
      warning = "blink-warning";
      // if (warning_level < 1) warning_level = 1;
      warning_level = 2;
    }
  }
  //   } else {
  //     value = 0;
  //   }
  return `<div class="col-6 ${warning}"><div class="card-parameter card-vacuum">
    <div class="card-parameter-title mb-2">VACUUM</div>
    <div class="card-parameter-value mb-1" id="${id}_vac">${value}</div>
    <div class="card-parameter-satuan">inHg</div>
    </div></div>`;
}
function create_card_vac_engine(id, value, vl_n, no_warning = false) {
  add_id(id, "vac");
  var warning = "";
  //   if (value != null) {
  if (!no_warning) {
    if (value >= vl_n) {
      warning = "blink-warning";
      // if (warning_level < 1) warning_level = 1;
      warning_level = 2;
    }
  }
  //   } else {
  //     value = 0;
  //   }
  return `<div class="col-6 ${warning}"><div class="card-parameter">
    <div class="card-parameter-title mb-2">VACUUM</div>
    <div class="card-parameter-value mb-1" id="${id}_vac">${value}</div>
    <div class="card-parameter-satuan">inHg</div>
    </div></div>`;
}

function create_card_cb_dio(id, value, vl_l, l_n, n_h) {
  add_id(id, "cb_dio");
  var warning = "";
  if (value != null) {
    if (value >= n_h) {
      warning = "blink-danger";
      warning_level = 2;
    } else if (value <= vl_l) {
      warning = "blink-warning";
      if (warning_level < 1) warning_level = 1;
    }
  } else {
    value = 0;
  }
  return `<div class="col-6 ${warning}"><div class="card-parameter card-carbon-dioxide">
    <div class="card-parameter-title mb-2">CARBON DIOXIDE</div>
    <div class="card-parameter-value mb-1" id="${id}_cb_dio">${value}</div>
    <div class="card-parameter-satuan">Bar</div>
    </div></div>`;
}

function create_card_ins_air(id, value, vl_l, l_n, n_h) {
  add_id(id, "ins_air");
  var warning = "";
  if (value != null) {
    if (value >= n_h) {
      warning = "blink-danger";
      warning_level = 2;
    } else if (value <= vl_l) {
      warning = "blink-warning";
      if (warning_level < 1) warning_level = 1;
    }
  } else {
    value = 0;
  }
  return `<div class="col-6 ${warning}"><div class="card-parameter card-instrument-air">
    <div class="card-parameter-title mb-2"><div class="layer2-title-instrument-air">INSTRUMENT AIR</div></div>
    <div class="card-parameter-value card-instrument-air-value mb-1" id="${id}_ins_air">${value}</div>
    <div class="card-parameter-satuan card-instrument-air-value">Bar</div>
    </div></div>`;
}

function create_card_ruangan_master_alarm(id, jenis, nama_ruang, data) {
  var body = `<div class="col-auto">
  <div class="card-grouping-parameter px-0 pt-2">
  <div class="card-grouping-title mb-2">${nama_ruang ?? "Ruang Gas Medis"}</div>
  <div class="card-container-parameter mb-2 px-3">
  <div class="row">`;

  if (data.oxy != undefined)
    body += create_card_oxy(
      id,
      data.oxy,
      data.oxy_vl_l,
      data.oxy_l_n,
      data.oxy_n_h
    );
  if (data.nit_oxi != undefined)
    body += create_card_nit_oxi(
      id,
      data.nit_oxi,
      data.nit_oxi_vl_l,
      data.nit_oxi_l_n,
      data.nit_oxi_n_h
    );
  if (data.med_air != undefined)
    body += create_card_med_air(
      id,
      data.med_air,
      data.med_air_vl_l,
      data.med_air_l_n,
      data.med_air_n_h
    );
  if (data.vac != undefined)
    body += create_card_vac(id, data.vac, data.vac_vl_n);
  if (data.cb_dio != undefined)
    body += create_card_cb_dio(
      id,
      data.cb_dio,
      data.cb_dio_vl_l,
      data.cb_dio_l_n,
      data.cb_dio_n_h
    );
  if (data.ins_air != undefined)
    body += create_card_ins_air(
      id,
      data.ins_air,
      data.ins_air_vl_l,
      data.ins_air_l_n,
      data.ins_air_n_h
    );

  body += `</div></div>
  <div class="card-grouping-footer">
  <div class="card-grouping-footer-text">${
    jenis == "master_alarm" ? "Master Alarm" : "Area Alarm"
  }</div>
  </div>
  </div>
  </div>`;
  return body;
}

function pad_leading(num, totalLength = 6) {
  return String(num).padStart(totalLength, "0");
}

function create_card_ruangan_vacuum_or_compressed(id, nama_ruang, jenis, data) {
  var warn_en1 = "";
  var warn_en2 = "";
  //   var warn_phase = "";
  if (data.engine_1.load_normal == 0) {
    warning_level = 2;
    warn_en1 = "blink-danger";
  }
  if (data.engine_2.load_normal == 0) {
    warning_level = 2;
    warn_en2 = "blink-danger";
  }
  //   if (data.engine_1.phase_normal == 0) {
  //     warning_level = 2;
  //     warn_phase = "blink-danger";
  //   }

  var card_gas = "";
  if (jenis == "medical_vacuum") {
    card_gas = create_card_vac_engine(id, data.engine_1.gas_value, -1, true);
  } else {
    card_gas = create_card_med_air_engine(
      id,
      data.engine_1.gas_value,
      -1,
      -1,
      -1,
      true
    );
  }

  add_id(id, jenis);
  return `<div class="col-auto">
    <div class="card-grouping-parameter px-0 pt-2">
    <div class="card-grouping-title mb-2">${nama_ruang}</div>
    <div class="row mb-2 px-3 card-container-parameter align-items-start">
    <div class="col-6">
    <div class="card-parameter">
    <div class="card-parameter-title mb-3">Engine 1</div>
    <div class="row px-3">
    <div class="col-6">
    <div id="${id}_en1_on" class="${
    data.engine_1.on == 0 ? "card-engine-on-disabled" : "card-engine-on-enabled"
  }">ON</div>
    </div>
    <div class="col-6">
    <div id="${id}_en1_off" class="${
    data.engine_1.on == 1
      ? "card-engine-off-disabled"
      : "card-engine-off-enabled"
  }">OFF</div>
    </div>
    </div>
    </div>
    </div>
    <div class="col-6">
    <div class="card-parameter">
    <div class="card-parameter-title mb-3">Engine 2</div>
    <div class="row px-3">
    <div class="col-6">
    <div id="${id}_en2_on" class="${
    data.engine_2.on == 0 ? "card-engine-on-disabled" : "card-engine-on-enabled"
  }">ON</div>
    </div>
    <div class="col-6">
    <div id="${id}_en2_off" class="${
    data.engine_2.on == 1
      ? "card-engine-off-disabled"
      : "card-engine-off-enabled"
  }">OFF</div>
    </div>
    </div>
    </div>
    </div>
    <div class="col-6">
    <div class="card-parameter">
    <div class="card-parameter-title mb-3">Hour Meter 1</div>
    <div id="${id}_en1_hour" class="card-parameter-value-hour-meter mb-2">${pad_leading(
    data.engine_1.hours
  )}</div>
    <div class="card-parameter-satuan">Hours</div>
    </div>
    </div>
    <div class="col-6">
    <div class="card-parameter">
    <div class="card-parameter-title mb-3">Hour Meter 2</div>
    <div id="${id}_en2_hour" class="card-parameter-value-hour-meter mb-2">${pad_leading(
    data.engine_2.hours
  )}</div>
    <div class="card-parameter-satuan">Hours</div>
    </div>
    </div>
    <div class="col-6 ${warn_en1}">
    <div class="card-parameter">
    <div class="card-parameter-title mb-2">Load Status 1</div>
    <div id="${id}_en1_load_n" class="${
    data.engine_1.load_normal == 0
      ? "load-status-normal-disabled"
      : "load-status-normal-enabled"
  } mb-1">NORMAL</div>
    <div id="${id}_en1_load_o" class="${
    data.engine_1.load_normal == 1
      ? "load-status-overload-disabled"
      : "load-status-overload-enabled"
  } mb-1">OVERLOAD</div>
    </div>
    </div>
    <div class="col-6 ${warn_en2}">
    <div class="card-parameter">
    <div class="card-parameter-title mb-2">Load Status 2</div>
    <div id="${id}_en2_load_n" class="${
    data.engine_2.load_normal == 0
      ? "load-status-normal-disabled"
      : "load-status-normal-enabled"
  } mb-1">NORMAL</div>
    <div id="${id}_en1_load_o" class="${
    data.engine_2.load_normal == 1
      ? "load-status-overload-disabled"
      : "load-status-overload-enabled"
  } mb-1">OVERLOAD</div>
    </div>
    </div>
    <div class="col-6">
    <div class="card-parameter">
    <div class="card-parameter-title mb-2">Phase Status</div>
    <div id="${id}_en1_phase_status_n" class="${
    data.engine_1.phase_normal == 0
      ? "load-status-normal-disabled"
      : "load-status-normal-enabled"
  } mb-1">NORMAL</div>
    <div id="${id}_en1_phase_status_f" class="${
    data.engine_1.phase_normal == 1
      ? "load-status-overload-disabled"
      : "load-status-overload-enabled"
  } mb-1">FAILURE</div>
    </div>
    </div>${card_gas}
    </div>
    <div class="card-grouping-footer">
    <div class="card-grouping-footer-text">${
      jenis == "compressed_air"
        ? "Medical Compressed Air"
        : "Medical Gas Vacuum"
    }</div>
    </div>
    </div>
    </div>`;
}

// const contoh_data = [
//   {
//     id: 12,
//     nama_ruang: "Ruang Gas Medis",
//     jenis: "master_alarm",
//     data: {
//       oxy: 6.55,
//       nit_oxi: 6.55,
//       med_air: 6.55,
//       vac: -25,
//       cb_dio: 6.55,
//       ins_air: 6.55,
//     },
//   },
//   {
//     id: 233,
//     nama_ruang: "Nurse Station Lantai 1",
//     jenis: "area_alarm",
//     data: {
//       vac: -25,
//       cb_dio: 6.55,
//       ins_air: 6.55,
//     },
//   },
//   {
//     id: 3,
//     nama_ruang: "Ruang Gas Medis",
//     jenis: "compressed_air",
//     data: {
//       engine_1: { on: 0, hours: 0, load_normal: 1 },
//       engine_2: { on: 1, hours: 456, load_normal: 0 },
//     },
//   },
//   {
//     id: 4,
//     nama_ruang: "Ruang Gas Medis",
//     jenis: "medical_vacuum",
//     data: {
//       engine_1: { on: 1, hours: 745484, load_normal: 1 },
//       engine_2: { on: 0, hours: 418122, load_normal: 1 },
//     },
//   },
// ];

$(function () {
  var int_data = null;
  function parse_data_init(data) {
    $("#container_card_devices").empty();
    warning_level = 0;
    data.forEach((e) => {
      if (e.jenis == "master_alarm" || e.jenis == "area_alarm") {
        $("#container_card_devices").append(
          create_card_ruangan_master_alarm(e.id, e.jenis, e.nama_ruang, e.data)
        );
      } else {
        $("#container_card_devices").append(
          create_card_ruangan_vacuum_or_compressed(
            e.id,
            e.nama_ruang,
            e.jenis,
            e.data
          )
        );
      }
    });
    audio_warning_player(warning_level);
  }

  var on_request = false;

  function get_data_dashboard_rs() {
    if (on_request) {
      return;
    }
    on_request = true;
    $.post("/api/web/", {
      action: "dashboard.get_devices_rs",
    })
      .done(function (res) {
        if (res.msg == "success") {
          parse_data_init(res.data);
        } else if (res.msg == "empty") {
          fireToast("Anda tidak memiliki device", "danger");
          //   clearInterval(int_data);
        }
      })
      .always(function () {
        on_request = false;
      });
  }

  //   int_data = setInterval(get_data_dashboard_rs, 5000);
  get_data_dashboard_rs();
});
