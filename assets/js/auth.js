document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.getElementById("togglePassword");
  const password = document.getElementById("password");
  const eye = document.getElementById("eyeIcon");

  if (toggle && password) {
    toggle.addEventListener("click", () => {
      const isHidden = password.getAttribute("type") === "password";
      password.setAttribute("type", isHidden ? "text" : "password");
      if (eye) {
        eye.classList.toggle("fa-eye");
        eye.classList.toggle("fa-eye-slash");
      }
    });
  }
});
