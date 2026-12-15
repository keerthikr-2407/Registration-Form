$(document).ready(function () {
  $("#registrationForm").on("submit", function (event) {
    let fullname = $("#fullname").val().trim();
    let phone = $("#phone").val().trim();
    let dob = $("#dob").val();

    let namePattern = /^[A-Za-z]+(?:[ '-][A-Za-z]+)*$/;
    let phonePattern = /^[0-9]{10}$/;

    if (!namePattern.test(fullname)) {
      alert(
        "Please enter a valid name containing only letters, spaces, hyphens or apostrophes.",
      );
      event.preventDefault();
      return;
    }

    if (!phonePattern.test(phone)) {
      alert("Please enter a valid 10-digit phone number.");
      event.preventDefault();
      return;
    }

    if (!dob || new Date(dob) >= new Date(new Date().toDateString())) {
      alert("Date of birth must be in the past.");
      event.preventDefault();
      return;
    }

    alert("Your application is being submitted!");
  });
});
