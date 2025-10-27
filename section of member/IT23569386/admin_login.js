function validateLogin() {
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  const adminEmail = "admin@gmail.com";
  const adminPassword = "12345";

  const errorMessage = document.getElementById("error-message");

  if (email === adminEmail && password === adminPassword) {
    window.location.href = "admin.php";
    return false;
  } else {
    errorMessage.textContent = "Invalid email or password. Please try again.";
    return false;
  }
}
