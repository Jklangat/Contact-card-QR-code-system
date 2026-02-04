document.addEventListener("DOMContentLoaded", function () {

  const input = document.querySelector("#phone");
  const errorMsg = document.querySelector("#phone-error");
  const form = document.querySelector("form");

  if (!input || !form) return;

  const iti = window.intlTelInput(input, {
    initialCountry: "auto",
    separateDialCode: false,   // 🔑 flag inside input
    nationalMode: false,      // always +254 format
    geoIpLookup: function (callback) {
      fetch("https://ipinfo.io/json?token=1014bcc8766d8d")
        .then(res => res.json())
        .then(data => callback(data.country))
        .catch(() => callback("ke"));
    },
    utilsScript:
      "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
  });

  // Hide error while typing
  input.addEventListener("input", () => {
    errorMsg.style.display = "none";
  });

  // Validate on submit
  form.addEventListener("submit", function (e) {
    if (!iti.isValidNumber()) {
      e.preventDefault();
      errorMsg.style.display = "inline";
    } else {
      errorMsg.style.display = "none";
      input.value = iti.getNumber(); // +254712345678
    }
  });

})
