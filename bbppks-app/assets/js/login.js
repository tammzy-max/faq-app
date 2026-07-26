function switchTab(type) {
  const card = document.getElementById("main-card");
  const loginForm = document.getElementById("login-form");
  const regForm = document.getElementById("register-form");
  const loginBtn = document.getElementById("tab-login-btn");
  const regBtn = document.getElementById("tab-reg-btn");

  if (type === "login") {
    regForm.classList.remove("active");
    loginForm.classList.add("active");

    regBtn.classList.remove("active");
    loginBtn.classList.add("active");

    card.classList.remove("register-mode");
  } else {
    loginForm.classList.remove("active");
    regForm.classList.add("active");

    loginBtn.classList.remove("active");
    regBtn.classList.add("active");

    card.classList.add("register-mode");
  }
}
