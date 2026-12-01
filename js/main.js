var audioplayer = document.getElementById("audio_beep");

function audio_warning_player(warning_level) {
  if (warning_level > 0) {
    if (audioplayer.paused) {
      if (warning_level == 1) {
        $("#audio_beep").attr("src", "/sound/warning.mp3");
      } else if (warning_level == 2) {
        $("#audio_beep").attr("src", "/sound/emergency.mp3");
      }
      audioplayer.play();
      //   console.log("play", warning_level);
    }
  } else {
    audioplayer.pause();
  }
}

function getParamValue(param) {
  // Get the current URL
  const currentUrl = window.location.href;
  var url = new URL(currentUrl);
  return url.searchParams.get(param);
}

function jenis_device_to_full_name_device(jenis) {
  switch (jenis) {
    case "master_alarm":
      return "Master Alarm";
    case "area_alarm":
      return "Area Alarm";
    case "medical_vacuum":
      return "Medical Gas Vacuum Suction";
    case "compressed_air":
      return "Medical Gas Compressed Air";
    case "automatic_manifold":
      return "Automatic Manifold";
    case "modular_operating_theater":
      return "Modular Operating Theater";
    case "nurse_call_system":
      return "Nurse Call System";
    default:
      return "Jenis alat tidak ditemukan";
  }
}

function leadingZero(num, size) {
  num = num.toString();
  while (num.length < size) num = "0" + num;
  return num;
}

function getDataForm(form) {
  var data = {};
  $.each($(form).serializeArray(), function (_, kv) {
    if (data.hasOwnProperty(kv.name)) {
      data[kv.name] = $.makeArray(data[kv.name]);
      data[kv.name].push(kv.value);
    } else {
      data[kv.name] = kv.value;
    }
  });
  return data;
}

function failReqHandler(e) {
  console.log(e);
  switch (e.status) {
    case 400:
      fireToast("Invalid request", "danger");
      break;
    case 401:
      window.location.replace("/login.php");
      break;
    case 500:
      fireToast("Server error", "danger");
      break;

    default:
      break;
  }
}

function selectOptionBuilder(value, text, selected = false) {
  return `<option value="${value}" ${
    selected ? "selected" : ""
  }>${text}</option>`;
}

function tbRowBuilder(array_value, data_full = "") {
  var body = `<tr data-data='${data_full}'>`;
  array_value.forEach((e) => {
    body += `<td>${e}</td>`;
  });
  body += `</tr>`;
  return body;
}

function tbRowLoading(size_column) {
  return `<tr><td class="text-center" colspan="${size_column}"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>`;
}

function textLoading() {
  return `<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>`;
}

function optionBuilder(val, title, selected) {
  return `<option value="${val}" ${
    selected ? "selected" : ""
  }>${title}</option>`;
}

function rndVal(max) {
  return Math.floor(Math.random() * (max + 1));
}

function getRandomValue(min, max) {
  // Calculate the range of values
  var range = max - min;

  // Generate a random value within the range
  var randomValue = Math.random() * range;

  // Shift the random value to the appropriate range
  randomValue += min;

  // Return the final random value
  return randomValue;
}

// function chkBoxBuilder(rank, title) {
//   var id =
//     rank.toLowerCase().replace(" ", "_") +
//     title.toLowerCase().replace(" ", "_");
//   var body = `<div class="form-check">`;
//   body += `<input class="form-check-input" type="checkbox" value="1" id="${id}">`;
//   body += `<label class="form-check-label" for="${id}">${title}</label>`;
//   body += `</div>`;
//   return body;
// }

// function formMaintenanceBuilder(num, head_name, arr_field) {
//   var body = `<tr class="text-center">`;
//   body += `<td rowspan="2">${num}</td>`;
//   body += `<td>${head_name}</td>`;
//   body += `</tr>`;
//   body += `<tr>`;
//   arr_field.forEach((e) => {
//     var rank = e["name"];

//   });
//   body += `</tr>`;
// }

function fireToast(body, color = "success") {
  $("#toastNotifBody").html(body);
  $("#toastNotif").removeClass(function (index, className) {
    return (className.match(/\btext-bg-\S+/g) || []).join(" ");
  });
  $("#toastNotif").addClass("text-bg-" + color);
  mainToast.show();
}

const mainToast = bootstrap.Toast.getOrCreateInstance(
  document.getElementById("toastNotif")
);

// $("#btnProfile").on("click", logout_confirm);

function escapeOutput(toOutput) {
  return toOutput
    .replaceAll(/\&/g, "&amp;")
    .replaceAll(/\</g, "&lt;")
    .replaceAll(/\>/g, "&gt;")
    .replaceAll(/\"/g, "&quot;")
    .replaceAll(/\'/g, "&#x27;")
    .replaceAll(/\//g, "&#x2F;");
}
