// Mama Njeri's Kitchen - script.js
// Handles: reservation form validation, success/error messages,
// gallery pop-up, back to top button and the footer year.

document.addEventListener("DOMContentLoaded", function () {

  /* ---------------------------------------------
     1. RESERVATION FORM VALIDATION
  --------------------------------------------- */
  var form = document.getElementById("reservationForm");
  var dateInput = document.getElementById("date");

  // Do not allow dates in the past to be picked
  var today = new Date();
  var todayText = today.getFullYear() + "-" +
    String(today.getMonth() + 1).padStart(2, "0") + "-" +
    String(today.getDate()).padStart(2, "0");
  dateInput.setAttribute("min", todayText);

  // Show an error under a field
  function showError(field, message) {
    var input = document.getElementById(field);
    document.getElementById(field + "Error").textContent = message;
    input.classList.add("invalid");
  }

  // Remove the error from a field
  function clearError(field) {
    var input = document.getElementById(field);
    document.getElementById(field + "Error").textContent = "";
    input.classList.remove("invalid");
  }

  // Check one field and return true if it is okay
  function checkField(field) {
    var value = document.getElementById(field).value.trim();
    clearError(field);

    if (field === "name") {
      if (value === "") {
        showError("name", "Please enter your full name.");
        return false;
      }
      if (!/^[A-Za-z' -]{3,60}$/.test(value)) {
        showError("name", "Name should have letters only (at least 3).");
        return false;
      }
    }

    if (field === "email") {
      if (value === "") {
        showError("email", "Please enter your email address.");
        return false;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
        showError("email", "Enter a valid email, e.g. name@example.com.");
        return false;
      }
    }

    if (field === "phone") {
      var digits = value.replace(/[\s-]/g, ""); // allow spaces like 0712 345 678
      if (digits === "") {
        showError("phone", "Please enter your phone number.");
        return false;
      }
      if (!/^(07|01)\d{8}$/.test(digits) && !/^\+254(7|1)\d{8}$/.test(digits)) {
        showError("phone", "Use a Kenyan number e.g. 0712 345 678 or +254712345678.");
        return false;
      }
    }

    if (field === "date") {
      if (value === "") {
        showError("date", "Please choose a reservation date.");
        return false;
      }
      if (value < todayText) {
        showError("date", "The date cannot be in the past.");
        return false;
      }
    }

    if (field === "guests") {
      var guests = Number(value);
      if (value === "" || !Number.isInteger(guests) || guests < 1 || guests > 30) {
        showError("guests", "Guests must be a whole number from 1 to 30.");
        return false;
      }
    }

    if (field === "requests") {
      if (value.length > 500) {
        showError("requests", "Please keep special requests under 500 characters.");
        return false;
      }
    }

    return true;
  }

  var fields = ["name", "email", "phone", "date", "guests", "requests"];

  // Check each field when the user leaves it, and clear errors while typing
  fields.forEach(function (field) {
    var input = document.getElementById(field);
    input.addEventListener("blur", function () { checkField(field); });
    input.addEventListener("input", function () {
      if (input.classList.contains("invalid")) { checkField(field); }
    });
  });

  // Check everything before sending the form to PHP
  form.addEventListener("submit", function (event) {
    var allGood = true;
    var firstBad = null;

    fields.forEach(function (field) {
      if (!checkField(field)) {
        allGood = false;
        if (firstBad === null) { firstBad = field; }
      }
    });

    if (!allGood) {
      event.preventDefault(); // stop the form from being sent
      document.getElementById(firstBad).focus();
    }
  });

  /* ---------------------------------------------
     2. MESSAGE AFTER PHP SAVES THE RESERVATION
     reserve.php sends the user back with e.g.
     index.html?status=success&ref=MNK-0005&name=Jane#reservation
  --------------------------------------------- */
  var params = new URLSearchParams(window.location.search);
  var status = params.get("status");
  var box = document.getElementById("formMessage");

  if (status === "success") {
    box.className = "form-message success";
    box.textContent = "Thank you " + (params.get("name") || "") +
      "! Your reservation has been saved. Your reservation number is " +
      (params.get("ref") || "") + ".";
  } else if (status === "error") {
    box.className = "form-message error";
    box.textContent = params.get("msg") || "Sorry, your reservation could not be saved. Please try again.";
  }

  if (status) {
    document.getElementById("reservation").scrollIntoView();
    // Remove the details from the address bar so a refresh does not show the message again
    history.replaceState(null, "", window.location.pathname + "#reservation");
  }

  /* ---------------------------------------------
     3. GALLERY POP-UP
  --------------------------------------------- */
  var lightbox = document.getElementById("lightbox");
  var lightboxImage = document.getElementById("lightboxImage");

  document.querySelectorAll(".gallery-grid img").forEach(function (img) {
    img.addEventListener("click", function () {
      lightboxImage.src = img.src;
      lightboxImage.alt = img.alt;
      lightbox.classList.add("open");
      lightbox.setAttribute("aria-hidden", "false");
    });
  });

  function closeLightbox() {
    lightbox.classList.remove("open");
    lightbox.setAttribute("aria-hidden", "true");
  }

  document.getElementById("lightboxClose").addEventListener("click", closeLightbox);
  lightbox.addEventListener("click", function (event) {
    if (event.target === lightbox) { closeLightbox(); }
  });
  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") { closeLightbox(); }
  });

  /* ---------------------------------------------
     4. BACK TO TOP BUTTON
  --------------------------------------------- */
  var backToTop = document.getElementById("backToTop");
  window.addEventListener("scroll", function () {
    if (window.scrollY > 500) {
      backToTop.classList.add("show");
    } else {
      backToTop.classList.remove("show");
    }
  });
  backToTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  /* ---------------------------------------------
     5. FOOTER YEAR
  --------------------------------------------- */
  document.getElementById("year").textContent = new Date().getFullYear();
});
