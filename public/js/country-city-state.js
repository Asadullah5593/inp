"use strict";
$(function () {
  $("#countryId").on("change", function () {
    var country = $(this).val();
    getStates(country);
    $("#cityId").empty();
  });

  $("#stateId").on("change", function () {
    var state = $(this).val();
    var country = $("#countryId").val();
    if (state) {
      getCities(country, state);
    }
  });

  // Trigger fetching prayer times when a city is selected
  $("#cityId").on("change", function () {
    var city = $(this).val();
    var country = $("#countryId").val();
    if (city) {
      getPrayerTimes(country, city);
    }
  });

  var defaultCountry = "Pakistan";
  var defaultState = "Islamabad Capital Territory";
  var defaultCity = "Islamabad";

  $("#countryId").val(defaultCountry).trigger("change");

  setDefaultStateAndCity();
});

function getStates(country) {
  $.ajax({
    method: "POST",
    url: "https://countriesnow.space/api/v0.1/countries/states",
    data: { country: country },
  }).done(function (data) {
    $("#stateId").empty();
    if (data.error == false) {
      var html = ``;
      $.each(data.data.states, function (index, value) {
        html += `<option value="${value.name}">${value.name}</option>`;
      });
      $("#stateId").append(html);

      if (country === "Pakistan") {
        setDefaultStateAndCity();
      } else {
        var firstState = data.data.states[0].name;
        $("#stateId").val(firstState).trigger("change");
      }
    } else {
      alert(data.msg);
    }
  });
}

function getCities(country, state) {
  $.ajax({
    method: "POST",
    url: "https://countriesnow.space/api/v0.1/countries/state/cities",
    data: { country: country, state: state },
  }).done(function (data) {
    $("#cityId").empty();
    if (data.error == false) {
      var html = ``;
      $.each(data.data, function (index, value) {
        html += `<option value="${value}">${value}</option>`;
      });
      $("#cityId").append(html);

      if (country === "Pakistan" && state === "Islamabad Capital Territory") {
        $("#cityId").val("Islamabad").trigger("change");
      } else {
        $("#cityId").val(data.data[0]).trigger("change");
      }
    } else {
      alert(data.msg);
    }
  });
}

function setDefaultStateAndCity() {
  $("#stateId").val("Islamabad Capital Territory").trigger("change");
  getCities("Pakistan", "Islamabad Capital Territory");
}

function formatTimeToAMPM(time) {
  if (!time) return 'N/A';
  const [hours, minutes] = time.split(":");
  let formattedTime = "";
  const ampm = hours >= 12 ? "PM" : "AM";
  const formattedHours = hours % 12 || 12; // Convert 0 to 12 for AM/PM format
  formattedTime = `${formattedHours}:${minutes} ${ampm}`;
  return formattedTime;
}

function getPrayerTimes(country, city) {
  $.ajax({
    method: "POST",
    url: "/get-prayer-times",
    data: {
      country: country,
      city: city,
      _token: $('meta[name="csrf-token"]').attr("content"),
    },
    success: function (response) {
      if (response.success) {
        let prayerTimes = response.prayerTimes;
        
        let html = `
          <h3>Prayer Times for <span id="selected-city">${city}</span></h3>
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Prayer</th>`;

        $.each(prayerTimes, function (date, timings) {
          html += `<th>${date}</th>`;
        });

        html += `</tr></thead><tbody>`;

        const prayers = [
          'Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Sunset',
          'Maghrib', 'Isha', 'Imsak'
        ];

        prayers.forEach(function (prayer) {
          html += `<tr><td>${prayer}</td>`;
          $.each(prayerTimes, function (date, timings) {
            // Format each prayer time to AM/PM
            html += `<td>${formatTimeToAMPM(timings[prayer])}</td>`;
          });
          html += `</tr>`;
        });

        html += "</tbody></table></div>";

        $("#prayer-times").html(html);
      } else {
        alert("Error fetching prayer times.");
      }
    },
error: function (xhr, status, error) {
    console.error("AJAX Error:", status, error);
    alert("Failed to fetch prayer times. Please check console for details.");
}
  });
}


$(document).ready(function () {
  $(".city-btn").on("click", function () {
    var city = $(this).data("city");
    var country = $(this).data("country");

    $.ajax({
      method: "POST",
      url: `/get-prayer-times`,
      data: {
        city: city,
        country: country,
        _token: $('meta[name="csrf-token"]').attr("content"),
      },
      success: function (response) {
        if (response.success) {
          const prayers = [
            "Fajr",
            "Sunrise",
            "Dhuhr",
            "Asr",
            "Sunset",
            "Maghrib",
            "Isha",
            "Imsak",
            // "Midnight",
            // "Firstthird",
            // "Lastthird",
          ];

          let prayerTimes = response.prayerTimes;

          let html = `
            <h3>Prayer Times for <span id="selected-city">${city}</span></h3>
            <div class="table-responsive">
        
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Prayer</th>`;

          $.each(prayerTimes, function (date, timings) {
            html += `<th>${date}</th>`;
          });

          html += `</tr></thead><tbody>`;

          prayers.forEach(function (prayer) {
            html += `<tr><td>${prayer}</td>`;
            $.each(prayerTimes, function (date, timings) {
              // Format each prayer time to AM/PM
              html += `<td>${formatTimeToAMPM(timings[prayer])}</td>`;
            });
            html += `</tr>`;
          });

          html += "</tbody></table></div>";

          $("#prayer-times").html(html);
        } else {
          alert("Error fetching prayer times");
        }
      },
      error: function () {
        alert("Failed to fetch prayer times. Please try again.");
      },
    });
  });
});

