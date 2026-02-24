// LOGIN FORM VALIDATION
document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  let valid = true;

  const email = document.getElementById("loginEmail").value.trim();
  const password = document.getElementById("loginPassword").value.trim();

  // Email check
  if (!email.match(/^[^ ]+@[^ ]+\.[a-z]{2,3}$/)) {
    document.getElementById("loginEmailError").innerText = "Enter a valid email";
    valid = false;
  } else {
    document.getElementById("loginEmailError").innerText = "";
  }

  // Password check
  if (password.length < 6) {
    document.getElementById("loginPasswordError").innerText = "Password must be at least 6 characters";
    valid = false;
  } else {
    document.getElementById("loginPasswordError").innerText = "";
  }

  if (valid) {
    alert("Login successful!");
  }
});

// REGISTER FORM VALIDATION
document.getElementById("registerForm").addEventListener("submit", function (e) {
  e.preventDefault();

  let valid = true;

  const firstName = document.getElementById("firstName").value.trim();
  const lastName = document.getElementById("lastName").value.trim();
  const mobile = document.getElementById("mobile").value.trim();
  const email = document.getElementById("registerEmail").value.trim();
  const password = document.getElementById("registerPassword").value.trim();

  // Name check
  if (firstName === "" || lastName === "") {
    document.getElementById("nameError").innerText = "First and last name required";
    valid = false;
  } else {
    document.getElementById("nameError").innerText = "";
  }

  // Validate mobile number
  if (mobile === "") {
    document.getElementById("mobileError").innerText = "Mobile number is required";
    valid = false;
  } else if (!/^[0-9]{10}$/.test(mobile)) {
    document.getElementById("mobileError").innerText = "Enter a valid 10-digit mobile number";
    valid = false;
  } else {
    document.getElementById("mobileError").innerText = "";
  }
  // Email check
  if (!email.match(/^[^ ]+@[^ ]+\.[a-z]{2,3}$/)) {
    document.getElementById("registerEmailError").innerText = "Enter a valid email";
    valid = false;
  } else {
    document.getElementById("registerEmailError").innerText = "";
  }

  // Password check
  if (password.length < 6) {
    document.getElementById("registerPasswordError").innerText = "Password must be at least 6 characters";
    valid = false;
  } else {
    document.getElementById("registerPasswordError").innerText = "";
  }

  if (valid) {
    alert("Registration successful!");
  }
});
